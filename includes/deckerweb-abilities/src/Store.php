<?php
/** Durable proposal compare-and-swap. Copyright 2026 David Decker – DECKERWEB. SPDX-License-Identifier: GPL-2.0-or-later */
namespace Deckerweb\Abilities\V0_1_0;
defined( 'ABSPATH' ) || exit;

/** Owns only non-autoloaded proposal options in the current website. No jobs or secret store. */
final class Store {
	public const PREFIX = '_ddwa_p1_';
	/**
	 * Insert a random proposal once, without overwriting another proposal.
	 * @param string $id Random 256-bit hexadecimal proposal ID.
	 * @param array $record Bounded JSON record.
	 * @return bool Whether the row was inserted.
	 */
	public function create( string $id, array $record ): bool {
		return self::id( $id ) && add_option( self::PREFIX . $id, Data::json( $record ), '', false );
	}
	/**
	 * Read authoritative state, bypassing request and persistent object caches.
	 * @param string $id Proposal ID.
	 * @return array|null Record or null; invalid records never authorize an operation.
	 */
	public function get( string $id ): ?array {
		if ( ! self::id( $id ) ) { return null; }
		global $wpdb;
		$value = $wpdb->get_var( $wpdb->prepare( 'SELECT option_value FROM %i WHERE option_name = %s', $wpdb->options, self::PREFIX . $id ) );
		if ( ! is_string( $value ) || strlen( $value ) > 32768 ) { return null; }
		$data = json_decode( $value, true, 16 );
		return is_array( $data ) ? $data : null;
	}
	/**
	 * Atomically replace an exact binary record; no expiring lease can be stolen.
	 * @param string $id Proposal ID.
	 * @param array $before Previously read full record.
	 * @param array $after Replacement record.
	 * @return bool True only for the single winning database update.
	 */
	public function replace( string $id, array $before, array $after ): bool {
		if ( ! self::id( $id ) ) { return false; }
		global $wpdb;
		$ok = $wpdb->query( $wpdb->prepare( 'UPDATE %i SET option_value = %s WHERE option_name = %s AND HEX(option_value) = HEX(%s)', $wpdb->options, Data::json( $after ), self::PREFIX . $id, Data::json( $before ) ) );
		wp_cache_delete( self::PREFIX . $id, 'options' );
		return 1 === $ok;
	}
	/**
	 * Reserve one proposal budget unit with an atomic row comparison.
	 * @param string $host Stable host ID.
	 * @param int $user Authenticated principal ID.
	 * @return bool At most twenty proposals per minute, host, user and website.
	 */
	public function reserve( string $host, int $user ): bool {
		global $wpdb;
		$name = '_ddwa_q1_' . hash( 'sha256', $host . ':' . $user );
		for ( $attempt = 0; $attempt < 4; ++$attempt ) {
			$raw = $wpdb->get_var( $wpdb->prepare( 'SELECT option_value FROM %i WHERE option_name = %s', $wpdb->options, $name ) );
			$now = time(); $value = is_string( $raw ) ? json_decode( $raw, true ) : null;
			$count = is_array( $value ) && ( $value['until'] ?? 0 ) > $now ? (int) ( $value['count'] ?? 20 ) : 0;
			if ( $count >= 20 ) { return false; }
			$next = Data::json( array( 'count' => $count + 1, 'until' => $count ? $value['until'] : $now + 60, 'host' => $host ) );
			if ( null === $raw ) { if ( add_option( $name, $next, '', false ) ) { return true; } continue; }
			$changed = $wpdb->query( $wpdb->prepare( 'UPDATE %i SET option_value = %s WHERE option_name = %s AND HEX(option_value) = HEX(%s)', $wpdb->options, $next, $name, $raw ) );
			wp_cache_delete( $name, 'options' );
			if ( 1 === $changed ) { return true; }
		}
		return false;
	}

	/**
	 * Explicitly prune expired records for one host, retaining uncertain execution records.
	 * @param string $host Exact host ID.
	 * @param int $limit Maximum candidates per call, 1–100.
	 * @param int $after Last scanned option_id; zero starts a new pass.
	 * @return array Deleted count and next cursor. No settings or other host records are removed.
	 */
	public function prune( string $host, int $limit = 25, int $after = 0 ): array {
		global $wpdb;
		$rows = $wpdb->get_results( $wpdb->prepare( 'SELECT option_id, option_name FROM %i WHERE (option_name LIKE %s OR option_name LIKE %s) AND option_id > %d ORDER BY option_id LIMIT %d', $wpdb->options, $wpdb->esc_like( self::PREFIX ) . '%', $wpdb->esc_like( '_ddwa_q1_' ) . '%', max( 0, $after ), max( 1, min( 100, $limit ) ) ), ARRAY_A );
		$count = 0;
		foreach ( $rows as $row ) {
			$name = $row['option_name']; $after = (int) $row['option_id'];
			if ( str_starts_with( $name, '_ddwa_q1_' ) ) {
				$raw = $wpdb->get_var( $wpdb->prepare( 'SELECT option_value FROM %i WHERE option_name = %s', $wpdb->options, $name ) );
				$quota = is_string( $raw ) ? json_decode( $raw, true ) : null;
				if ( is_array( $quota ) && ( $quota['host'] ?? '' ) === $host && ( $quota['until'] ?? PHP_INT_MAX ) < time() ) {
					$deleted = $wpdb->query( $wpdb->prepare( 'DELETE FROM %i WHERE option_name = %s AND HEX(option_value) = HEX(%s)', $wpdb->options, $name, $raw ) );
					if ( 1 === $deleted ) { ++$count; wp_cache_delete( $name, 'options' ); }
				}
				continue;
			}
			$id = substr( $name, strlen( self::PREFIX ) ); $r = $this->get( $id );
			if ( ! $r || ( $r['binding']['host'] ?? '' ) !== $host || ( $r['retain_until'] ?? PHP_INT_MAX ) > time() || in_array( $r['state'] ?? '', array( 'executing', 'indeterminate' ), true ) ) { continue; }
			$deleted = $wpdb->query( $wpdb->prepare( 'DELETE FROM %i WHERE option_name = %s AND HEX(option_value) = HEX(%s)', $wpdb->options, $name, Data::json( $r ) ) );
			if ( 1 === $deleted ) { ++$count; wp_cache_delete( $name, 'options' ); }
		}
		return array( 'deleted' => $count, 'cursor' => $rows ? $after : 0 );
	}
	/** @param string $id Candidate ID. @return bool Whether the ID has the exact format. */
	public static function id( string $id ): bool { return 1 === preg_match( '/^[a-f0-9]{64}$/D', $id ); }
}

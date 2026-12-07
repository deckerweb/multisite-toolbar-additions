<?php
/** Compare-and-swap helper. Copyright 2026 David Decker – DECKERWEB. SPDX-License-Identifier: GPL-2.0-or-later */
namespace Deckerweb\Abilities\V0_1_0;
defined( 'ABSPATH' ) || exit;

/** Supports a host-owned single-option mutation with binary stale-state protection. */
final class AtomicOption {
	/**
	 * Read one existing host option directly, including its exact stored revision.
	 * @param string $name Host-selected constant option name, never arbitrary tool input.
	 * @return array|null Raw revision and decoded value, or null when missing.
	 */
	public static function snapshot( string $name ): ?array {
		global $wpdb;
		$raw = $wpdb->get_var( $wpdb->prepare( 'SELECT option_value FROM %i WHERE option_name = %s', $wpdb->options, $name ) );
		return is_string( $raw ) ? array( 'revision' => hash( 'sha256', $raw ), 'value' => maybe_unserialize( $raw ) ) : null;
	}
	/**
	 * Conditionally update one existing option; the host must validate and authorize first.
	 * @param string $name Fixed host-owned option name.
	 * @param string $revision SHA-256 revision returned by snapshot.
	 * @param mixed $value New host-validated JSON-compatible value.
	 * @return bool True only when the old row still matched and the new value was stored.
	 */
	public static function compare( string $name, string $revision, mixed $value ): bool {
		global $wpdb;
		Data::json( $value );
		$raw = $wpdb->get_var( $wpdb->prepare( 'SELECT option_value FROM %i WHERE option_name = %s', $wpdb->options, $name ) );
		if ( ! is_string( $raw ) || ! hash_equals( hash( 'sha256', $raw ), $revision ) ) { return false; }
		$next = (string) maybe_serialize( $value );
		if ( $raw === $next ) { return true; }
		$ok = $wpdb->query( $wpdb->prepare( 'UPDATE %i SET option_value = %s WHERE option_name = %s AND HEX(option_value) = HEX(%s)', $wpdb->options, $next, $name, $raw ) );
		wp_cache_delete( $name, 'options' ); wp_cache_delete( 'alloptions', 'options' ); wp_cache_delete( 'notoptions', 'options' );
		return 1 === $ok;
	}
}

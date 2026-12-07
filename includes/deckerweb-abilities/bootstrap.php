<?php
/**
 * Embedded deckerweb Abilities bootstrap, protocol 1.
 * Copyright 2026 David Decker – DECKERWEB. SPDX-License-Identifier: GPL-2.0-or-later
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! function_exists( 'deckerweb_abilities_register_v1' ) ) {
	/**
	 * Collect one local candidate and host contract before plugins_loaded.
	 * @param string $file Absolute host main file.
	 * @param array $host Host contract, including id and lazy definitions callback.
	 * @param string|null $directory Embedded component directory.
	 * @return bool Whether collection succeeded; no storage or external requests.
	 */
	function deckerweb_abilities_register_v1( string $file, array $host, ?string $directory = null ): bool {
		if ( did_action( 'plugins_loaded' ) || isset( $GLOBALS['ddwa_runtime_v1'] ) ) { return false; }
		if ( ! is_file( $file ) || ! is_string( $host['id'] ?? null ) || ! preg_match( '/^[a-z0-9-]{1,80}$/D', $host['id'] ?? '' ) || ( $host['contract'] ?? null ) !== 1 || ! is_callable( $host['definitions'] ?? null ) ) { return false; }
		$GLOBALS['ddwa_candidates_v1'][] = array( 'file' => $file, 'host' => $host, 'dir' => $directory ?? __DIR__ );
		return true;
	}
}
if ( ! function_exists( 'deckerweb_abilities_runtime_v1' ) ) {
	/** @return object|null Elected runtime, or null when unavailable. */
	function deckerweb_abilities_runtime_v1(): ?object { return $GLOBALS['ddwa_runtime_v1'] ?? null; }
}
if ( ! function_exists( 'deckerweb_abilities_elect_v1' ) ) {
	/**
	 * Elect a complete compatible implementation once all normal plugin files loaded.
	 * @return void Sets request-local status only; does not execute host definitions yet.
	 */
	function deckerweb_abilities_elect_v1(): void {
		if ( isset( $GLOBALS['ddwa_elected_v1'] ) ) { return; }
		$GLOBALS['ddwa_elected_v1'] = true;
		$GLOBALS['ddwa_status_v1'] = 'unavailable';
		if ( did_action( 'wp_abilities_api_categories_init' ) || did_action( 'wp_abilities_api_init' ) || ! function_exists( 'wp_register_ability' ) ) { return; }
		$candidates = array();
		foreach ( $GLOBALS['ddwa_candidates_v1'] ?? array() as $candidate ) {
			$path = $candidate['dir'] . '/compatibility.json';
			if ( ! is_readable( $path ) || filesize( $path ) > 32768 ) { continue; }
			$m = json_decode( file_get_contents( $path ), true );
			if ( ! is_array( $m ) || ( $m['protocol'] ?? null ) !== 1 || ! preg_match( '/^\d+\.\d+\.\d+$/D', $m['version'] ?? '' ) || ! is_array( $m['hashes'] ?? null ) || empty( $m['hashes']['runtime.php'] ) ) { continue; }
			if ( ! preg_match( '/^\d+\.\d+(?:\.\d+)?$/D', $m['requires_php'] ?? '' ) || ! preg_match( '/^\d+\.\d+(?:\.\d+)?$/D', $m['requires_wp'] ?? '' ) || version_compare( PHP_VERSION, $m['requires_php'], '<' ) || version_compare( $GLOBALS['wp_version'], $m['requires_wp'], '<' ) ) { continue; }
			$valid = true;
			foreach ( $m['hashes'] as $relative => $digest ) {
				$local = realpath( $candidate['dir'] . '/' . $relative );
				$base = realpath( $candidate['dir'] );
				if ( ! is_string( $relative ) || ! preg_match( '~^[a-zA-Z0-9_/.-]+$~D', $relative ) || str_contains( $relative, '..' ) || ! $local || ! $base || ! str_starts_with( $local, $base . DIRECTORY_SEPARATOR ) || ! is_file( $local ) || ! is_string( $digest ) || ! preg_match( '/^[a-f0-9]{64}$/D', $digest ) || ! hash_equals( $digest, hash_file( 'sha256', $local ) ) ) { $valid = false; break; }
			}
			if ( $valid ) { $candidate['manifest'] = $m; $candidates[] = $candidate; }
		}
		usort( $candidates, static function ( array $a, array $b ): int {
			return version_compare( $b['manifest']['version'], $a['manifest']['version'] ) ?: strcmp( $a['file'], $b['file'] );
		} );
		if ( ! $candidates ) { return; }
		$chosen = $candidates[0];
		foreach ( $candidates as $candidate ) {
			if ( $candidate['manifest']['version'] === $chosen['manifest']['version'] && $candidate['manifest']['hashes'] !== $chosen['manifest']['hashes'] ) { $GLOBALS['ddwa_status_v1'] = 'version_conflict'; return; }
		}
		try {
			$factory = require $chosen['dir'] . '/runtime.php';
			if ( ! is_callable( $factory ) ) { return; }
			$runtime = $factory();
			if ( ! is_object( $runtime ) || ! defined( get_class( $runtime ) . '::VERSION' ) || constant( get_class( $runtime ) . '::VERSION' ) !== $chosen['manifest']['version'] || ! method_exists( $runtime, 'add_host' ) || ! method_exists( $runtime, 'hooks' ) ) { $GLOBALS['ddwa_status_v1'] = 'load_failed'; return; }
			foreach ( $GLOBALS['ddwa_candidates_v1'] ?? array() as $candidate ) { $runtime->add_host( $candidate['host'] ); }
			$runtime->hooks();
			$GLOBALS['ddwa_runtime_v1'] = $runtime;
			$GLOBALS['ddwa_status_v1'] = 'ready';
		} catch ( \Throwable $error ) {
			if ( isset( $runtime ) && is_object( $runtime ) && method_exists( $runtime, 'detach' ) ) { $runtime->detach(); }
			$GLOBALS['ddwa_status_v1'] = 'load_failed';
		}
	}
}
add_action( 'plugins_loaded', 'deckerweb_abilities_elect_v1', -10000 );

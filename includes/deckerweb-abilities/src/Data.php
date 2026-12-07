<?php
/** Bounded deterministic JSON values. Copyright 2026 David Decker – DECKERWEB. SPDX-License-Identifier: GPL-2.0-or-later */
namespace Deckerweb\Abilities\V0_1_0;
defined( 'ABSPATH' ) || exit;

/** Validates schemas independently of transport filters and direct callback invocation. */
final class Data {
	/**
	 * Encode a JSON-only value deterministically, rejecting objects, resources and excess size.
	 * @param mixed $value JSON-compatible value; object maps use associative arrays.
	 * @param int $depth Current recursion depth.
	 * @return string Canonical JSON, at most 32 KiB.
	 * @throws \InvalidArgumentException For unsupported values or limits.
	 */
	public static function json( mixed $value, int $depth = 0 ): string {
		if ( $depth > 12 || is_object( $value ) || is_resource( $value ) || is_float( $value ) && ! is_finite( $value ) ) { throw new \InvalidArgumentException( 'invalid_data' ); }
		if ( is_array( $value ) ) {
			if ( count( $value ) > 200 ) { throw new \InvalidArgumentException( 'invalid_data' ); }
			if ( ! array_is_list( $value ) ) { ksort( $value, SORT_STRING ); }
			foreach ( $value as $key => $item ) { $value[$key] = json_decode( self::json( $item, $depth + 1 ), true, 16, JSON_THROW_ON_ERROR ); }
		}
		$json = json_encode( $value, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION );
		if ( strlen( $json ) > 32768 ) { throw new \InvalidArgumentException( 'invalid_data' ); }
		return $json;
	}
	/**
	 * Validate one bounded value using the native WordPress JSON Schema validator.
	 * @param mixed $value Untrusted input or callback output.
	 * @param array $schema Declared JSON Schema.
	 * @return bool Whether structural validation succeeded, regardless of ability filters.
	 */
	public static function valid( mixed $value, array $schema ): bool {
		try { self::json( $value ); } catch ( \Throwable $error ) { return false; }
		return self::strict( $value, $schema ) && true === rest_validate_value_from_schema( $value, $schema, 'value' );
	}
	/**
	 * Reject PHP type coercion that native REST validation deliberately permits.
	 * @param mixed $value Bounded JSON-compatible value.
	 * @param array $schema Native schema or one nested schema.
	 * @return bool Whether exact types and all nested declared types match.
	 */
	private static function strict( mixed $value, array $schema ): bool {
		$types = (array) ( $schema['type'] ?? array() );
		$matches = array( 'object' => is_array( $value ) && ( ! $value || ! array_is_list( $value ) ), 'array' => is_array( $value ) && array_is_list( $value ), 'integer' => is_int( $value ), 'number' => is_int( $value ) || is_float( $value ), 'string' => is_string( $value ), 'boolean' => is_bool( $value ), 'null' => null === $value );
		if ( $types && ! array_filter( $types, static fn( string $type ): bool => $matches[$type] ?? false ) ) { return false; }
		if ( is_array( $value ) ) {
			foreach ( $value as $key => $item ) {
				$child = in_array( 'array', $types, true ) && array_is_list( $value ) ? ( $schema['items'] ?? array() ) : ( $schema['properties'][$key] ?? ( is_array( $schema['additionalProperties'] ?? null ) ? $schema['additionalProperties'] : array() ) );
				if ( ! self::strict( $item, $child ) ) { return false; }
			}
		}
		return true;
	}

	/**
	 * Hash a canonical value; no input is retained by this method.
	 * @param mixed $value Bounded JSON value.
	 * @return string SHA-256 digest.
	 */
	public static function hash( mixed $value ): string { return hash( 'sha256', self::json( $value ) ); }
}

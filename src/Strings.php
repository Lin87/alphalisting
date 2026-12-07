<?php
/**
 * String functions
 *
 * @package alphalisting
 */

declare(strict_types=1);

namespace eslin87\AlphaListing;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * String functions
 */
class Strings {
	/**
	 * Split a multibyte string into an array. (see https://php.net/manual/en/function.mb-split.php#121330)
	 *
	 * @since 1.0.0
	 * @since 2.0.0 moved from Query class to standalone function
	 * @param string $string multi-byte string.
	 * @return array<int,string> individual multi-byte characters from the string
	 */
	public static function mb_string_to_array( string $string ): array {
		// Guard the empty string: range( 0, -1 ) counts *downwards* and yields
		// array( 0, -1 ), so without this the function returns two empty strings.
		if ( '' === $string ) {
			return array();
		}

		// mb_substr() rescans from the start of the string for every character, which
		// is quadratic: a long `alphabet` attribute or title could tie up a worker
		// for minutes. mb_str_split() makes one pass with the same internal encoding.
		// It keeps invalid byte sequences where mb_substr() substitutes them, so an
		// invalid string is first scrubbed with the same substitution (native mbstring
		// only -- the polyfill has no matching mb_scrub()), else takes the original path.
		if ( function_exists( 'mb_str_split' ) && function_exists( 'mb_check_encoding' ) ) {
			$characters = null;
			if ( mb_check_encoding( $string ) ) {
				$characters = mb_str_split( $string );
			} elseif ( extension_loaded( 'mbstring' ) && function_exists( 'mb_scrub' ) ) {
				$characters = mb_str_split( mb_scrub( $string ) );
			}
			if ( is_array( $characters ) ) {
				return $characters;
			}
		}

		if ( extension_loaded( 'mbstring' ) || class_exists( '\\Symfony\\Polyfill\\Mbstring\\Mbstring' ) ) {
			return array_map(
				/**
				 * Closure to extract a multibyte character from a string
				 *
				 * @return false|string
				 */
				function ( int $i ) use ( $string ) {
					return mb_substr( $string, $i, 1 );
				},
				range( 0, mb_strlen( $string ) - 1 )
			);
		} else {
			return str_split( $string );
		}
	}

	/**
	 * Perform a multibyte substring operation if mbstring is loaded, else use substr.
	 *
	 * @since 2.1.0
	 * @param string $string The string to extract the substring from.
	 * @param int    $start Start the substring at this character number (starts at zero).
	 * @param int    $length Number of characters to include in the substring.
	 * @return string Substring of $string starting at $start with length $length characters.
	 */
	public static function maybe_mb_substr( string $string, int $start, int $length ): string {
		if ( extension_loaded( 'mbstring' ) || class_exists( '\\Symfony\\Polyfill\\Mbstring\\Mbstring' ) ) {
			return mb_substr( $string, $start, $length, 'UTF-8' );
		} else {
			return substr( $string, $start, $length );
		}
	}

	/**
	 * Split a string into trimmed, non-empty fields.
	 *
	 * @since 4.6.3 No longer uses mb_split(), which PHP 8.6 deprecates.
	 * @param string            $separator The character to mark each field.
	 * @param string|array|null $value     The multibyte string to explode, or an array to pass through.
	 * @return array<string> The fields extracted from $value by exploding.
	 */
	public static function maybe_mb_split( string $separator, $value = null ): array {
		$result = array();
		if ( is_string( $value ) ) {
			// No mb_split(): it is deprecated in PHP 8.6, missing from the Symfony polyfill
			// and from mbstring builds without regex support, and returns false on invalid
			// UTF-8. A literal separator such as ',' -- every caller in this plugin -- can
			// never match inside a multibyte UTF-8 character, so explode() gives the same
			// fields. A regex separator from third-party code uses PCRE in UTF-8 mode.
			if ( '' !== $separator && strlen( $separator ) === strcspn( $separator, '\\^$.[]|()?*+{}' ) ) {
				$result = explode( $separator, $value );
			} else {
				$result = preg_split( '/' . str_replace( '/', '\\/', $separator ) . '/u', $value );
				if ( ! is_array( $result ) ) {
					$result = '' === $separator ? array( $value ) : explode( $separator, $value );
				}
			}
		} elseif ( is_array( $value ) ) {
			$result = $value;
		}
		$result = array_map( 'trim', $result );
		$result = array_filter( $result );
		return $result;
	}
}

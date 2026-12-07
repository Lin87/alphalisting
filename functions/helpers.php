<?php
/**
 * Support functions for the A-Z Index page
 *
 * @package  alphalisting
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'alphalisting_log', 'alphalisting_log' );

/**
 * AlphaListing Logging wrapper function.
 *
 * @since 4.0.0
 * @return void
 */
function alphalisting_log() {
	do_action_ref_array( 'log', func_get_args() ); //phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
}

/**
 * Retrieve whether the query has any letters left
 *
 * @since 0.7
 * @param  array|string|WP_Query|\eslin87\AlphaListing\Query $query a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @return bool whether there are letters still to be iterated-over
 */
function have_a_z_letters( $query = null ): bool {
	return alphalisting_cache( $query )->have_letters();
}

/**
 * Whether the query has any posts left for the current letter
 *
 * @since 0.7
 * @since 0.8.0 deprecated
 * @see have_a_z_items()
 * @deprecated use have_a_z_items()
 */
function have_a_z_posts(): bool {
	_deprecated_function( __FUNCTION__, '0.8.0', 'have_a_z_items' );
	return have_a_z_items();
}

/**
 * Whether the query has any posts left for the current letter
 *
 * @since 0.8.0
 * @param  array|string|WP_Query|\eslin87\AlphaListing\Query $query a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @return bool whether there are still posts available
 */
function have_a_z_items( $query = null ): bool {
	return alphalisting_cache( $query )->have_items();
}

/**
 * Proceed to the next letter
 *
 * @since 0.7
 * @param array|string|WP_Query|\eslin87\AlphaListing\Query $query a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @return void
 */
function the_a_z_letter( $query = null ) {
	alphalisting_cache( $query )->the_letter();
}

/**
 * Proceed to the next letter
 *
 * @since 0.7
 * @since 0.8.0 deprecated
 * @see the_a_z_item()
 * @deprecated use the_a_z_item()
 * @return void
 */
function the_a_z_post() {
	_deprecated_function( __FUNCTION__, '0.8.0', 'the_a_z_item' );
	the_a_z_item();
}

/**
 * Proceed to the next post
 *
 * @since 0.8.0
 * @param array|string|WP_Query|\eslin87\AlphaListing\Query $query a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @return void
 */
function the_a_z_item( $query = null ) {
	alphalisting_cache( $query )->the_item();
}

/**
 * Retrieve the number of posts for the letter
 *
 * @since 0.7
 * @since 1.0.0 deprecated
 * @see get_the_a_z_letter_count()
 * @deprecated use get_the_a_z_letter_count()
 */
function num_a_z_letters(): int {
	_deprecated_function( __FUNCTION__, '1.0.0', 'get_the_a_z_letter_count' );
	return get_the_a_z_letter_count();
}

/**
 * Retrieve the number of posts for the letter
 *
 * @since 0.7
 * @since 1.0.0 deprecated
 * @see get_the_a_z_letter_count()
 * @deprecated use get_the_a_z_letter_count()
 */
function num_a_z_posts(): int {
	_deprecated_function( __FUNCTION__, '1.0.0', 'get_the_a_z_letter_count' );
	return get_the_a_z_letter_count();
}

/**
 * Retrieve the number of posts for the letter
 *
 * @since 0.7
 * @since 1.0.0 deprecated
 * @see get_the_a_z_letter_count()
 * @deprecated use get_the_a_z_letter_count()
 */
function num_a_z_items(): int {
	_deprecated_function( __FUNCTION__, '1.0.0', 'get_the_a_z_letter_count' );
	return get_the_a_z_letter_count();
}

/**
 * Print the number of letters for the query
 *
 * @since 1.0.0
 * @param array|string|WP_Query|\eslin87\AlphaListing\Query $query a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 */
function the_a_z_letter_count( $query = null ) {
	echo esc_html( alphalisting_cache( $query )->num_letters() );
}

/**
 * Retrieve the number of items for the current letter
 *
 * @since 1.0.0
 * @param  array|string|WP_Query|\eslin87\AlphaListing\Query $query a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @return int the number of letters
 */
function get_the_a_z_letter_count( $query = null ): int {
	return alphalisting_cache( $query )->num_letters();
}

/**
 * Print the current letter ID
 *
 * @since 0.7
 * @param array|string|WP_Query|\eslin87\AlphaListing\Query $query either a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @return void
 */
function the_a_z_letter_id( $query = null ) {
	alphalisting_cache( $query )->the_letter_id();
}

/**
 * Retrieve the current letter ID
 *
 * @since 0.7
 * @param  array|string|WP_Query|\eslin87\AlphaListing\Query $query either a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @return string the current letter ID
 */
function get_the_a_z_letter_id( $query = null ): string {
	return alphalisting_cache( $query )->get_the_letter_id();
}

/**
 * Print the current letter title
 *
 * @since 0.7
 * @param array|string|WP_Query|\eslin87\AlphaListing\Query $query either a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @return void
 */
function the_a_z_letter_title( $query = null ) {
	alphalisting_cache( $query )->the_letter_title();
}

/**
 * Retrieve the current letter title
 *
 * @since 0.7
 * @param  array|string|WP_Query|\eslin87\AlphaListing\Query $query either a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @return string the letter title
 */
function get_the_a_z_letter_title( $query = null ): string {
	return alphalisting_cache( $query )->get_the_letter_title();
}

/**
 * Print the current item title
 *
 * @since 0.8.0
 * @param array|string|WP_Query|\eslin87\AlphaListing\Query $query either a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @return void
 */
function the_a_z_item_title( $query = null ) {
	alphalisting_cache( $query )->the_title();
}

/**
 * Retrieve the current item title
 *
 * @since 0.8.0
 * @param  array|string|WP_Query|\eslin87\AlphaListing\Query $query either a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @return string the post or taxonomy-term title
 */
function get_the_a_z_item_title( $query = null ): string {
	return alphalisting_cache( $query )->get_the_title();
}

/**
 * Print the current item permalink
 *
 * @since 0.8.0
 * @param array|string|WP_Query|\eslin87\AlphaListing\Query $query either a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @return void
 */
function the_a_z_item_permalink( $query = null ) {
	alphalisting_cache( $query )->the_permalink();
}

/**
 * Retrieve the current item permalink
 *
 * @since 0.8.0
 * @param  array|string|WP_Query|\eslin87\AlphaListing\Query $query either a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @return string the permalink
 */
function get_the_a_z_item_permalink( $query = null ): string {
	return alphalisting_cache( $query )->get_the_permalink();
}

/**
 * Print the A-Z Index page content
 *
 * @since 0.1
 * @since 0.8.0 deprecated
 * @see the_alphalisting()
 * @deprecated use the_alphalisting()
 * @param array|string|WP_Query|\eslin87\AlphaListing\Query $query either a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @return void
 */
function the_az_listing( $query = null ) {
	_deprecated_function( __FUNCTION__, '0.8.0', 'the_alphalisting' );
	the_alphalisting( $query );
}

/**
 * Print the A-Z Index page content
 *
 * @since 0.8.0
 * @param array|string|WP_Query|\eslin87\AlphaListing\Query $query     a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @param bool                                     $use_cache use the plugin's in-built query cache.
 * @return void
 */
function the_alphalisting( $query = null, $use_cache = true ) {
	alphalisting_cache( $query, '', $use_cache )->the_listing();
}

/**
 * Retrieve the A-Z Index page content
 *
 * @since 0.1
 * @since 0.8.0 deprecated
 * @see get_the_alphalisting()
 * @deprecated use get_the_alphalisting()
 * @param array|string|WP_Query|\eslin87\AlphaListing\Query $query either a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @return string The listing html content ready for echoing to the page.
 */
function get_the_az_listing( $query = null ): string {
	_deprecated_function( __FUNCTION__, '0.8.0', 'get_the_alphalisting' );
	return get_the_alphalisting( $query );
}

/**
 * Retrieve the index of posts ordered and segmented alphabetically
 *
 * @since 0.8.0
 * @param  array|string|WP_Query|\eslin87\AlphaListing\Query $query     a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @param  bool                                     $use_cache use the plugin's in-built query cache.
 * @return string The listing html content ready for echoing to the page.
 */
function get_the_alphalisting( $query = null, $use_cache = true ): string {
	return alphalisting_cache( $query, '', $use_cache )->get_the_listing();
}

/**
 * Print the A-Z Letter list
 *
 * @since 0.7
 * @since 0.8.0 deprecated
 * @see the_a_z_letters()
 * @deprecated use the_a_z_letters()
 * @param array|string|WP_Query|\eslin87\AlphaListing\Query $query either a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @param bool|string                              $target URL of the page to send the browser when a letter is clicked.
 * @param string                                   $styling unused.
 * @return void
 */
function the_az_letters( $query = null, $target = false, string $styling = '' ) {
	_deprecated_function( __FUNCTION__, '0.8.0', 'the_a_z_letters' );
	the_a_z_letters( $query, $target, $styling );
}

/**
 * Print the A-Z Letter list
 *
 * @since 0.8.0
 * @param array|string|WP_Query|\eslin87\AlphaListing\Query $query a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @param bool|string                              $target URL of the page to send the browser when a letter is clicked.
 * @param string                                   $styling unused.
 * @param bool                                     $use_cache use the plugin's in-built query cache.
 * @return void
 */
function the_a_z_letters( $query = null, string $target = '', string $styling = '', bool $use_cache = true ) {
	echo get_the_a_z_letters( $query, $target, $styling, $use_cache ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Retrieve the A-Z Letter list
 *
 * @since 0.7
 * @since 0.8.0 deprecated
 * @see get_the_a_z_letters()
 * @deprecated use get_the_a_z_letters()
 * @param array|string|WP_Query|\eslin87\AlphaListing\Query $query a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @param bool|string                              $target URL of the page to send the browser when a letter is clicked.
 * @param string                                   $styling unused.
 * @return string HTML ready for echoing containing the list of A-Z letters with anchor links to the A-Z Index page.
 */
function get_the_az_letters( $query = null, string $target = '', string $styling = '' ): string {
	_deprecated_function( __FUNCTION__, '0.8.0', 'get_the_a_z_letters' );
	return get_the_a_z_letters( $query, $target, $styling );
}

/**
 * Retrieve the A-Z Letter list
 *
 * @since 0.8.0
 * @param array|string|WP_Query|\eslin87\AlphaListing\Query $query a valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @param bool|string                              $target URL of the page to send the browser when a letter is clicked.
 * @param string                                   $styling unused.
 * @param bool                                     $use_cache use the plugin's in-built query cache.
 * @return string HTML ready for echoing containing the list of A-Z letters with anchor links to the A-Z Index page.
 */
function get_the_a_z_letters( $query = null, string $target = '', string $styling = '', bool $use_cache = true ): string {
	return alphalisting_cache( $query, '', $use_cache )->get_the_letters( $target, $styling );
}

/**
 * The per-request store of AlphaListing instances backing alphalisting_cache().
 *
 * Returned by reference so alphalisting_cache() and alphalisting_cache_flush()
 * share one static array.
 *
 * @since 4.5.0
 * @access private
 * @return array<string,\eslin87\AlphaListing\Query> The stored instances, keyed by query.
 */
function &alphalisting_cache_store(): array {
	static $instances = array();
	return $instances;
}

/**
 * Build the store key for a query.
 *
 * @since 4.5.0
 * @access private
 * @param array|string|WP_Query|\eslin87\AlphaListing\Query|null $query The query.
 * @param string                                                $type  The listing type.
 * @return string The store key.
 */
function alphalisting_cache_key( $query, string $type ): string {
	if ( is_object( $query ) ) {
		// Objects (\WP_Query, Query) are identified by instance rather than serialized:
		// they can hold the full post set, which would make hashing them expensive.
		// spl_object_id(), not spl_object_hash(): the latter is deprecated in PHP 8.6.
		// The key is private to this request's store, so its format does not matter.
		return $type . ':obj' . spl_object_id( $query );
	}

	return $type . ':' . md5( (string) wp_json_encode( $query ) );
}

/**
 * Discard the stored instances.
 *
 * Hooked to `alphalisting_shortcode_end` so consecutive listings on one page each
 * start from a clean loop state.
 *
 * @since 4.5.0
 * @return void
 */
function alphalisting_cache_flush() {
	$instances = &alphalisting_cache_store();
	$instances = array();
}
add_action( 'alphalisting_shortcode_end', 'alphalisting_cache_flush' );

/**
 * Get a saved copy of the AlphaListing instance if we have one, or make a new one and save it for later
 *
 * Every procedural template tag routes through here, so the instance *must* be
 * reused between calls: returning a fresh Query each time resets the letter and
 * item offsets, which makes `while ( have_a_z_letters() )` loop forever and re-runs
 * the whole query on every iteration.
 *
 * `$use_cache` is deliberately not part of the key -- it controls the separate
 * transient cache inside Query, not this per-request instance store.
 *
 * @since 4.5.0 Actually reuse the instance, as the name and description always implied.
 * @param array|string|WP_Query|\eslin87\AlphaListing\Query $query     A valid WordPress query or an \eslin87\AlphaListing\Query instance.
 * @param string                                   $type      The type of items displayed in the listing: 'terms' or 'posts'.
 * @param bool                                     $use_cache Try to use a caching plugin. See https://alphalisting.com/ for the caching plugin we created to work with this feature.
 * @return \eslin87\AlphaListing\Query A new or previously-saved instance of \eslin87\AlphaListing\Query using the provided construct_query
 */
function alphalisting_cache( $query = null, string $type = '', bool $use_cache = true ) {
	$instances = &alphalisting_cache_store();
	$key       = alphalisting_cache_key( $query, $type );

	if ( ! isset( $instances[ $key ] ) ) {
		$instances[ $key ] = new \eslin87\AlphaListing\Query( $query, $type, $use_cache );
	}

	return $instances[ $key ];
}

/**
 * Check value for truthiness
 *
 * @since 2.1.0
 * @param string|int|bool $value The value to check for truthiness.
 * @return bool The truthiness of the value.
 */
function alphalisting_is_truthy( $value ): bool {
	if ( '1' === $value ||
		'on' === $value ||
		'yes' === $value ||
		'true' === $value ||
		1 === $value ||
		true === $value
	) {
		return true;
	} else {
		return false;
	}
}

/**
 * Drop registered post types that should not be listed from a shortcode or block attribute.
 *
 * Unregistered names are kept: they already match nothing, so passing them through keeps the
 * listing exactly as it was before this check existed.
 *
 * @since 4.6.2
 * @param array<string> $post_types The requested post type names.
 * @return array<string> The post types that may be listed.
 */
function alphalisting_filter_listable_post_types( array $post_types ): array {
	return array_values(
		array_filter(
			$post_types,
			function ( $post_type ): bool {
				$object = get_post_type_object( (string) $post_type );
				if ( ! $object instanceof \WP_Post_Type ) {
					return true;
				}

				/**
				 * Whether a post type may be listed by the shortcode, block, or widget.
				 *
				 * Defaults to true for public or publicly viewable post types only, so
				 * internal types such as `wp_block` and `wp_navigation` are not exposed.
				 *
				 * @since 4.6.2
				 * @param bool          $listable  Whether the post type may be listed.
				 * @param string        $post_type The post type name.
				 * @param \WP_Post_Type $object    The post type object.
				 */
				return (bool) apply_filters(
					'alphalisting_post_type_is_listable',
					is_post_type_viewable( $object ) || $object->public,
					(string) $post_type,
					$object
				);
			}
		)
	);
}

/**
 * Drop registered taxonomies that should not be listed from a shortcode or block attribute.
 *
 * Unregistered names are kept: they already match nothing, so passing them through keeps the
 * listing exactly as it was before this check existed.
 *
 * @since 4.6.2
 * @param array<string> $taxonomies The requested taxonomy names.
 * @return array<string> The taxonomies that may be listed.
 */
function alphalisting_filter_listable_taxonomies( array $taxonomies ): array {
	return array_values(
		array_filter(
			$taxonomies,
			function ( $taxonomy ): bool {
				$object = get_taxonomy( (string) $taxonomy );
				if ( ! $object instanceof \WP_Taxonomy ) {
					return true;
				}

				/**
				 * Whether a taxonomy may be listed by the shortcode, block, or widget.
				 *
				 * Defaults to true for public or publicly viewable taxonomies only, so
				 * internal taxonomies such as `nav_menu` are not exposed.
				 *
				 * @since 4.6.2
				 * @param bool         $listable Whether the taxonomy may be listed.
				 * @param string       $taxonomy The taxonomy name.
				 * @param \WP_Taxonomy $object   The taxonomy object.
				 */
				return (bool) apply_filters(
					'alphalisting_taxonomy_is_listable',
					is_taxonomy_viewable( $object ) || $object->public,
					(string) $taxonomy,
					$object
				);
			}
		)
	);
}

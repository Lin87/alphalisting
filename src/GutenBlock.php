<?php
/**
 * Server-side rendering of the `alphalisting` block.
 *
 * @package alphalisting
 */

declare(strict_types=1);

namespace eslin87\AlphaListing;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Server-side rendering of the `alphalisting` block implementation class.
 *
 * @package alphalisting
 */
class GutenBlock extends Singleton {
	/**
	 * Render the block.
	 *
	 * @since 4.0.0
	 * @param array $attributes The block configured attributes.
	 * @return string The block content.
	 */
	public function render( $attributes ) {
		global $shortcode_tags;
		if ( empty( $shortcode_tags ) || ! is_array( $shortcode_tags ) || ! array_key_exists( 'alphalisting', $shortcode_tags ) ) {
			return esc_html__( 'The AlphaListing plugin has been disabled.', 'alphalisting' );
		}

		return call_user_func( $shortcode_tags['alphalisting'], $attributes );
	}

	/**
	 * Register and initialize the block.
	 *
	 * @since 4.0.0
	 * @return void
	 * @throws \Error When the plugin has not been correctly built.
	 */
	final public function initialize() {
		$script_asset_path = dirname( ALPHALISTING_PLUGIN_FILE ) . '/build/index.asset.php';
		if ( ! file_exists( $script_asset_path ) ) {
			throw new \Error(
				'You need to run `npm start` or `npm run build` for the "alphalisting/block" block first.'
			);
		}
		$index_js     = 'build/index.js';
		$script_asset = require $script_asset_path;
		wp_register_script(
			'alphalisting-block-editor',
			plugins_url( $index_js, ALPHALISTING_PLUGIN_FILE ),
			$script_asset['dependencies'],
			ALPHALISTING_VERSION,
			true
		);

		$editor_css = 'css/editor.css';
		wp_register_style(
			'alphalisting-block-editor',
			plugins_url( $editor_css, ALPHALISTING_PLUGIN_FILE ),
			array(),
			ALPHALISTING_VERSION
		);

		$style_css = 'css/alphalisting-default.css';
		wp_register_style(
			'alphalisting-block',
			plugins_url( $style_css, ALPHALISTING_PLUGIN_FILE ),
			array(),
			ALPHALISTING_VERSION
		);

		/*
		 * `scripts/` is build source, but this one file is read at runtime and
		 * must be present in the distributed package. Degrade rather than
		 * fatal if it is missing: an unguarded json_decode( false ) throws a
		 * TypeError on PHP 8 and takes the whole site down on every request.
		 */
		$attributes_path = dirname( ALPHALISTING_PLUGIN_FILE ) . '/scripts/blocks/attributes.json';
		$attributes      = array();
		if ( file_exists( $attributes_path ) ) {
			$attributes_json = file_get_contents( $attributes_path );  //phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			if ( is_string( $attributes_json ) ) {
				$attributes = json_decode( $attributes_json, true );
			}
		}
		if ( ! is_array( $attributes ) ) {
			if ( defined( 'ALPHALISTING_LOG' ) && ALPHALISTING_LOG ) {
				do_action( 'alphalisting_log', 'AlphaListing: could not read block attributes', $attributes_path );
			}
			$attributes = array();
		}

		$attributes = apply_filters( 'alphalisting_get_gutenberg_attributes', $attributes );

		register_block_type(
			'alphalisting/block',
			array(
				// Kept in step with registerBlockType() in scripts/blocks/index.js. Without
				// `supports` here the server never registers the `align` attribute, so the
				// editor preview (/wp/v2/block-renderer) rejected an aligned block.
				'api_version'     => 3,
				'supports'        => array(
					'align' => true,
					'html'  => false,
				),
				'editor_script'   => 'alphalisting-block-editor',
				'editor_style'    => 'alphalisting-block-editor',
				'style'           => 'alphalisting-block',
				'render_callback' => array( $this, 'render' ),
				'attributes'      => $attributes,
			)
		);
	}
}

<?php
/**
 * Learn WordPress Theme functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Learn_WordPress_Theme
 * @since 1.0.0
 */

if ( ! function_exists( 'learn_wordpress_theme_enqueue_styles' ) ) :
	/**
	 * Enqueues the child stylesheet after the parent theme's stylesheet.
	 *
	 * Runs at priority 20 so Ipsum has registered its own stylesheet first,
	 * which lets the child style declare it as a dependency.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	function learn_wordpress_theme_enqueue_styles() {
		wp_register_style(
			'learn-wordpress-theme-style',
			get_stylesheet_directory_uri() . '/style.css',
			array( 'ipsum-style' ),
			wp_get_theme()->get( 'Version' )
		);

		// Let WordPress inline the stylesheet, as the parent theme does.
		wp_style_add_data( 'learn-wordpress-theme-style', 'path', get_stylesheet_directory() . '/style.css' );

		wp_enqueue_style( 'learn-wordpress-theme-style' );
	}
endif;
add_action( 'wp_enqueue_scripts', 'learn_wordpress_theme_enqueue_styles', 20 );

<?php
/**
 * FSE Portfolio functions and definitions
 *
 * @package FSE Portfolio
 * @since 1.0
 */

if ( ! function_exists( 'fse_portfolio_support' ) ) :
	function fse_portfolio_support() {
		
		load_theme_textdomain( 'fse-portfolio', get_template_directory() . '/languages' );

		add_theme_support( 'html5', array(
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		) );

		add_theme_support( 'custom-background', apply_filters( 'fse_portfolio_custom_background', array(
            'default-color' => 'ffffff',
            'default-image' => '',
        )));
		
		add_theme_support( 'wp-block-styles' );

		add_editor_style( 'style.css' );

		define('FSE_PORTFOLIO_BUY_NOW',__('https://www.themescarts.com/products/cv-portfolio-wordpress-theme/','fse-portfolio'));
		define('FSE_PORTFOLIO_FOOTER_BUY_NOW',__('https://www.themescarts.com/products/portfolio/','fse-portfolio'));

	}
endif;
add_action( 'after_setup_theme', 'fse_portfolio_support' );

/*-------------------------------------------------------------
 Enqueue Styles
--------------------------------------------------------------*/

if ( ! function_exists( 'fse_portfolio_styles' ) ) :
	function fse_portfolio_styles() {
		// Register theme stylesheet.
		wp_enqueue_style('fse-portfolio-style', get_stylesheet_uri(), array(), wp_get_theme()->get('version') );
		wp_enqueue_style('fse-portfolio-style-blocks', get_template_directory_uri(). '/assets/css/blocks.css');
		wp_enqueue_style('fse-portfolio-style-responsive', get_template_directory_uri(). '/assets/css/responsive.css');
		wp_style_add_data( 'fse-portfolio-basic-style', 'rtl', 'replace' );

		wp_enqueue_script( 'wow-js', get_theme_file_uri( '/assets/js/wow.js' ), array( 'jquery' ), true );
		wp_enqueue_script( 'fse-portfolio-custom-js', get_theme_file_uri( '/assets/js/custom.js' ), array( 'jquery' ), true );
		
		wp_enqueue_style( 'animate-css', get_template_directory_uri().'/assets/css/animate.css' );
	}
endif;
add_action( 'wp_enqueue_scripts', 'fse_portfolio_styles' );

// Add block patterns
require get_template_directory() . '/inc/block-patterns.php';

require_once get_theme_file_path( 'inc/fse-portfolio-theme-info-page/templates/class-theme-notice.php' );
require_once get_theme_file_path( 'inc/fse-portfolio-theme-info-page/class-theme-info.php' );

require_once get_theme_file_path( '/inc/customizer.php' );	

?>
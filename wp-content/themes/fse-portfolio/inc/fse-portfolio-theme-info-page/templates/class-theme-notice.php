<?php
/**
 * Theme Info Page
 *
 * @package FSE Portfolio
 */

namespace FSE_Portfolio;

use const DAY_IN_SECONDS;

/**
 * Exit if accessed directly.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

new FSE_Portfolio_Theme_Notice();

class FSE_Portfolio_Theme_Notice {

	/** @var \WP_Theme */
	private $fse_portfolio_theme;

	private $fse_portfolio_url = 'https://www.themescarts.com/';

	/**
	 * Class construct.
	 */
	public function __construct() {
		$this->fse_portfolio_theme = wp_get_theme();

		add_action( 'init', array( $this, 'handle_dismiss_notice' ) );

		if ( ! \get_transient( 'fse_portfolio_notice_dismissed' ) ) {
			add_action( 'admin_notices', array( $this, 'fse_portfolio_render_notice' ) );
		}

		add_action( 'switch_theme', array( $this, 'show_notice' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'fse_portfolio_enqueue_notice_assets' ) );
	}

	/**
	 * Delete notice on theme switch.
	 *
	 * @return void
	 */
	public function show_notice() {
		\delete_transient( 'fse_portfolio_notice_dismissed' );
	}

	/**
	 * Enqueue admin styles and scripts.
	 */
	public function fse_portfolio_enqueue_notice_assets() {
		wp_enqueue_style(
			'fse-portfolio-theme-notice-css',
			get_template_directory_uri() . '/inc/fse-portfolio-theme-info-page/css/theme-details.css',
			array(),
			'1.0.0'
		);

		wp_enqueue_script(
			'fse-portfolio-theme-notice-js',
			get_template_directory_uri() . '/inc/fse-portfolio-theme-info-page/js/theme-details.js',
			array( 'jquery' ),
			'1.0.0',
			true
		);

		// Pass dynamic URL to JS
		wp_localize_script( 'fse-portfolio-theme-notice-js', 'FSEPortfolioTheme', array(
			'admin_url' => esc_url( admin_url( 'admin.php?page=themescarts' ) ),
		));
	}

	/**
	 * Render the admin notice.
	 */
	public function fse_portfolio_render_notice() {
		?>
		<div id="fse-portfolio-theme-notice" class="notice notice-info is-dismissible">
			<div class="fse-portfolio-content-wrap">
				<div class="fse-portfolio-notice-left">
					<?php
					$this->fse_portfolio_render_title();
					$this->fse_portfolio_render_content();
					$this->fse_portfolio_render_actions();
					?>
				</div>
				<div class="fse-portfolio-notice-right">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/screenshot.png' ); ?>" alt="<?php esc_attr_e( 'Theme Notice Image', 'fse-portfolio' ); ?>">
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Render title.
	 */
	protected function fse_portfolio_render_title() {
		?>
		<h2>
			<?php
			printf(
				// translators: %s is the theme name
				esc_html__( 'Thank you for installing %s!', 'fse-portfolio' ),
				'<span>' . esc_html( $this->fse_portfolio_theme->get( 'Name' ) ) . '</span>'
			);
			?>
		</h2>
		<?php
	}

	/**
	 * Render content.
	 */
	protected function fse_portfolio_render_content() {
		$fse_portfolio_link = '<a href="' . esc_url( $this->fse_portfolio_url ) . '" target="_blank">' . esc_html__( 'ThemesCarts', 'fse-portfolio' ) . '</a>';

		$fse_portfolio_text = sprintf(
			/* translators: %1$s: Author Name, %2$s: Link */
			esc_html__( 'Unlock the full potential of your new store with %1$s! Get started today by visiting %2$s to explore a wide range of ready-to-use patterns and demo templates, designed to enhance your online shopping experience.', 'fse-portfolio' ),
			esc_html__( 'ThemesCarts', 'fse-portfolio' ),
			$fse_portfolio_link
		);

		echo wp_kses_post( wpautop( $fse_portfolio_text ) );
	}

	/**
	 * Render action buttons.
	 */
	protected function fse_portfolio_render_actions() {
		$fse_portfolio_more_info_url = admin_url( 'themes.php?page=fse-portfolio-theme-info-page' );
		?>
		<div class="notice-actions">
			<a href="<?php echo esc_url( $fse_portfolio_more_info_url ); ?>" id="btn-install-activate">
				<?php esc_html_e( 'Click Here For Theme Info', 'fse-portfolio' ); ?>
			</a>
			<form class="fse-portfolio-notice-dismiss-form" method="post">
				<button type="submit" name="notice-dismiss" value="true" id="btn-dismiss">
					<?php esc_html_e( 'Dismiss', 'fse-portfolio' ); ?>
				</button>
			</form>
		</div>
		<?php
	}

	/**
	 * Handle dismiss action.
	 */
	public function handle_dismiss_notice() {
		if ( isset( $_POST['notice-dismiss'] ) ) {
			set_transient( 'fse_portfolio_notice_dismissed', true, DAY_IN_SECONDS * 3 );
			wp_safe_redirect( esc_url_raw( $_SERVER['REQUEST_URI'] ) );
			exit;
		}
	}
}
?>
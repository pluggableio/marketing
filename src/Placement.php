<?php
namespace Pluggable\Marketing;

/**
 * if accessed directly, exit.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Suggests WC Affiliate inside the "WooCommerce Status" card of the WP dashboard.
 *
 * Created by bootstrap.php. Nothing in here depends on the host plugin, so it can be created
 * any number of times and the hooks are still added only once.
 *
 * @package Marketing
 *
 * @subpackage Placement
 *
 * @author Pluggable <hi@pluggable.io>
 */
class Placement {

	const PLUGIN_SLUG = 'wc-affiliate';

	const PLUGIN_FILE = 'wc-affiliate/wc-affiliate.php';

	const ACTION = 'pl-wc-affiliate-placement-dismiss';

	const INSTALL_ACTION = 'pl-wc-affiliate-placement-install';

	const META_KEY = 'pl_wc_affiliate_placement_dismissed';

	// the white logo of the popup, inline as a Composer package has no URL of its own
	const LOGO = 'data:image/png;base64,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';

	public function __construct() {
		$this->hooks();
	}

	public function hooks() {
		if ( did_action( 'pl-wc-affiliate-placement' ) ) return;
		do_action( 'pl-wc-affiliate-placement' );

		// fired by WooCommerce only, while it builds the status card
		add_action( 'woocommerce_after_dashboard_status_widget', [ $this, 'render' ] );
		add_action( 'wp_ajax_' . self::ACTION, [ $this, 'dismiss' ] );
		add_action( 'wp_ajax_' . self::INSTALL_ACTION, [ $this, 'install' ] );
	}

	/**
	 * The link that installs or activates WC Affiliate.
	 *
	 * @return string Empty if there is nothing this user can do.
	 */
	public function get_action_url() {
		if ( defined( 'WC_AFFILIATE_VERSION' ) || is_plugin_active( self::PLUGIN_FILE ) ) return '';

		if ( file_exists( WP_PLUGIN_DIR . '/' . self::PLUGIN_FILE ) ) {
			if ( ! current_user_can( 'activate_plugin', self::PLUGIN_FILE ) ) return '';

			return wp_nonce_url(
				admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( self::PLUGIN_FILE ) ),
				'activate-plugin_' . self::PLUGIN_FILE
			);
		}

		if ( ! current_user_can( 'install_plugins' ) ) return '';

		$path = 'update.php?action=install-plugin&plugin=' . self::PLUGIN_SLUG;

		// on multisite, plugins can only be installed from the network admin
		return wp_nonce_url(
			is_multisite() ? network_admin_url( $path ) : admin_url( $path ),
			'install-plugin_' . self::PLUGIN_SLUG
		);
	}

	public function render() {
		/**
		 * Turns the suggestion off for the whole site.
		 *
		 * @param bool $enabled Whether to show it. Default true.
		 */
		if ( ! apply_filters( 'pl_wc_affiliate_placement_enabled', true ) ) return;

		if ( get_user_meta( get_current_user_id(), self::META_KEY, true ) ) return;

		$url = $this->get_action_url();

		if ( '' === $url ) return;

		$cta = file_exists( WP_PLUGIN_DIR . '/' . self::PLUGIN_FILE ) ? __( 'Activate for free', 'pluggable' ) : __( 'Install for free', 'pluggable' );
		?>
		<li class="pl-wc-affiliate">
			<button type="button" class="button button-primary button-small pl-wc-affiliate-open" aria-haspopup="dialog"><?php esc_html_e( 'Increase Revenue', 'pluggable' ); ?></button>
			<button type="button" class="pl-wc-affiliate-dismiss" data-nonce="<?php echo esc_attr( wp_create_nonce( self::ACTION ) ); ?>">
				<span class="dashicons dashicons-no-alt" aria-hidden="true"></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Dismiss this suggestion', 'pluggable' ); ?></span>
			</button>
		</li>
		<?php $this->popup( $url, $cta ); ?>
		<style type="text/css">
			#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate{position:relative;display:flex;align-items:center;min-height:57px;box-sizing:border-box;padding:9px 28px 9px 12px}
			#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate .button{display:inline-block;padding:0 8px;color:#fff;background-color:#8523f5;border-color:#8523f5}
			#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate .button:hover,#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate .button:focus{background-color:#6f17d4;border-color:#6f17d4}
			#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate .pl-wc-affiliate-dismiss{position:absolute;top:4px;right:4px;padding:0;border:0;background:none;cursor:pointer;color:#a7aaad}
			#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate .pl-wc-affiliate-dismiss:hover,#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate .pl-wc-affiliate-dismiss:focus{color:#1e1e1e}
			/* sharing a row with "Net sales"; !important beats WooCommerce's full width rules */
			#woocommerce_dashboard_status .wc_status_list li.pl-half{width:50%!important;clear:none!important}
			#woocommerce_dashboard_status .wc_status_list li.sales-this-month.pl-half{border-right:1px solid #ececec}
			#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate.pl-half{border-top:0}
			#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate.pl-half + li{clear:both}
			/* the sparkline would cover the amount in half a row; keep its size, WooCommerce still draws into it */
			#woocommerce_dashboard_status .wc_status_list li.sales-this-month.pl-half a .wc_sparkline{visibility:hidden}
		</style>
		<script type="text/javascript">
			jQuery(function($){
				var $item  = $('#woocommerce_dashboard_status li.pl-wc-affiliate')
				var $sales = $item.siblings('li.sales-this-month')
				var popup  = document.getElementById('pl-wc-affiliate-popup')

				// out of the list, so WooCommerce's list styles do not reach it
				document.body.appendChild(popup)

				$item.on( 'click', '.pl-wc-affiliate-open', function(){
					popup.showModal()
					popup.focus() // no ring on the cross until the keyboard gets there
				} )

				// the close buttons, or a click on the backdrop
				$(popup).on( 'click', function(e){
					if ( e.target === popup || $(e.target).closest('.pl-wc-affiliate-close').length ) {
						popup.close()
					}
				} )

				// WooCommerce only lets us print at the end of the list
				if ( $sales.length ) {
					$item.insertAfter($sales).add($sales).addClass('pl-half')
				}

				// install and activate without leaving the page; after a failure the link works as usual
				$(popup).on( 'click', '.pl-wc-affiliate-cta', function(e){
					var $cta = $(this)

					if ( $cta.data('failed') ) return

					e.preventDefault()

					if ( 'true' === $cta.attr('aria-disabled') ) return

					var $label = $cta.find('.pl-wca-label')
					var label  = $label.text()
					var $error = $(popup).find('.pl-wca-error').prop('hidden', true)

					$cta.attr('aria-disabled', 'true')
					$label.text( $cta.data('busy') )

					var fail = function( message ){
						$cta.removeAttr('aria-disabled').data('failed', true)
						$label.text(label)
						$error.text( message || '<?php echo esc_js( __( 'Something went wrong. Click again to continue on the WordPress screen.', 'pluggable' ) ); ?>' ).prop('hidden', false)
					}

					$.post( ajaxurl, { action: '<?php echo esc_js( self::INSTALL_ACTION ); ?>', _wpnonce: $cta.data('nonce') } )
						.done( function( response ){
							if ( response && response.success ) {
								window.location.href = response.data.redirect
							} else {
								fail( response && response.data && response.data.message )
							}
						} )
						.fail( function(){
							fail()
						} )
				} )

				$item.on( 'click', '.pl-wc-affiliate-dismiss', function(){
					$.post( ajaxurl, { action: '<?php echo esc_js( self::ACTION ); ?>', _wpnonce: $(this).data('nonce') } )
					$sales.removeClass('pl-half')
					$item.remove()
					$(popup).remove()
				} )
			})
		</script>
		<?php
	}

	/**
	 * Introduces WC Affiliate before the user installs or activates it.
	 *
	 * @param string $url The install or activation link.
	 * @param string $cta Label of that link.
	 */
	public function popup( $url, $cta ) {
		// icon paths, title and text of each step, in order
		$steps = [
			[
				'<circle cx="9" cy="8" r="3.5"/><path d="M3 20c.8-3.6 3.2-5.5 6-5.5s5.2 1.9 6 5.5"/><path d="M19 8v6M16 11h6"/>',
				__( 'Affiliates sign up', 'pluggable' ),
				__( 'They join your program on their own.', 'pluggable' ),
			],
			[
				'<circle cx="18" cy="5.5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="18.5" r="2.5"/><path d="M8.2 10.8l7.6-4.1M8.2 13.2l7.6 4.1"/>',
				__( 'They share your links', 'pluggable' ),
				__( 'On blogs, social media and email.', 'pluggable' ),
			],
			[
				'<path d="M6 7h12l-1.2 11.2a2 2 0 0 1-2 1.8H9.2a2 2 0 0 1-2-1.8L6 7z"/><path d="M9 7V6a3 3 0 0 1 6 0v1"/>',
				__( 'You get more sales', 'pluggable' ),
				__( 'And pay only when a sale happens.', 'pluggable' ),
			],
		];

		$features = [
			__( 'Unlimited affiliates, no caps', 'pluggable' ),
			__( 'Every visit and sale tracked live', 'pluggable' ),
			__( 'Built only for WooCommerce', 'pluggable' ),
		];
		$busy = file_exists( WP_PLUGIN_DIR . '/' . self::PLUGIN_FILE ) ? __( 'Activating…', 'pluggable' ) : __( 'Installing…', 'pluggable' );
		?>
		<dialog id="pl-wc-affiliate-popup" aria-labelledby="pl-wc-affiliate-popup-title" tabindex="-1">
			<div class="pl-wca-card">
				<div class="pl-wca-side">
					<p class="pl-wca-side-title"><?php esc_html_e( 'Your own army', 'pluggable' ); ?><span><?php esc_html_e( 'of marketers', 'pluggable' ); ?></span></p>
					<ol class="pl-wca-steps">
						<?php foreach ( $steps as list( $icon, $title, $text ) ) : ?>
							<li>
								<span class="pl-wca-icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#3B0F8C" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed markup from above ?></svg></span>
								<span><strong><?php echo esc_html( $title ); ?></strong><span><?php echo esc_html( $text ); ?></span></span>
							</li>
						<?php endforeach; ?>
					</ol>
					<img class="pl-wca-logo" src="<?php echo esc_attr( self::LOGO ); ?>" alt="WC Affiliate">
				</div>

				<div class="pl-wca-main">
					<button type="button" class="pl-wc-affiliate-close pl-wca-x">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#5E5178" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
						<span class="screen-reader-text"><?php esc_html_e( 'Close', 'pluggable' ); ?></span>
					</button>
					<span class="pl-wca-badge"><?php esc_html_e( 'FREE PLUGIN', 'pluggable' ); ?></span>
					<h2 id="pl-wc-affiliate-popup-title"><?php esc_html_e( 'Let others sell for you.', 'pluggable' ); ?><span><?php esc_html_e( 'Pay only when they do.', 'pluggable' ); ?></span></h2>
					<p class="pl-wca-intro"><?php esc_html_e( 'Bloggers and happy customers share your products. You pay them only after a real order.', 'pluggable' ); ?></p>
					<ul class="pl-wca-features">
						<?php foreach ( $features as $feature ) : ?>
							<li>
								<span><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#6D28D9" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
								<?php echo esc_html( $feature ); ?>
							</li>
						<?php endforeach; ?>
					</ul>
					<div class="pl-wca-footer">
						<div class="pl-wca-actions">
							<a class="pl-wc-affiliate-cta" href="<?php echo esc_url( $url ); ?>" data-nonce="<?php echo esc_attr( wp_create_nonce( self::INSTALL_ACTION ) ); ?>" data-busy="<?php echo esc_attr( $busy ); ?>">
								<span class="pl-wca-label"><?php echo esc_html( $cta ); ?></span>
								<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#FFD23F" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
							</a>
							<button type="button" class="pl-wc-affiliate-close pl-wc-affiliate-later"><?php esc_html_e( 'Maybe later', 'pluggable' ); ?></button>
						</div>
						<p class="pl-wca-error" role="alert" hidden></p>
						<span class="pl-wca-rating"><span aria-hidden="true">&#9733;</span> <b>4.6</b> <?php esc_html_e( 'on WordPress.org', 'pluggable' ); ?> &middot; <?php esc_html_e( 'No monthly fees', 'pluggable' ); ?></span>
					</div>
				</div>
			</div>
		</dialog>
		<style type="text/css">
			/* the design's fonts are used where installed; nothing is fetched from another server */
			#pl-wc-affiliate-popup{width:760px;max-width:94vw;max-height:94vh;padding:0;border:0;border-radius:20px;overflow:auto;background:#fff;color:#1B0B3A;font-family:Inter,system-ui,sans-serif;box-shadow:0 20px 60px rgba(0,0,0,.3);outline:0}
			#pl-wc-affiliate-popup::backdrop{background:rgba(0,0,0,.55)}
			#pl-wc-affiliate-popup *{box-sizing:border-box}
			#pl-wc-affiliate-popup p,#pl-wc-affiliate-popup h2,#pl-wc-affiliate-popup ol,#pl-wc-affiliate-popup ul,#pl-wc-affiliate-popup li{margin:0;padding:0;list-style:none}
			#pl-wc-affiliate-popup .pl-wca-card{display:flex;min-height:500px}
			#pl-wc-affiliate-popup .pl-wca-side{width:300px;flex-shrink:0;display:flex;flex-direction:column;gap:14px;padding:34px 28px 28px;background:#3B0F8C;color:#fff}
			#pl-wc-affiliate-popup .pl-wca-side-title,#pl-wc-affiliate-popup h2{font-family:'Bricolage Grotesque',Inter,system-ui,sans-serif;font-weight:800}
			#pl-wc-affiliate-popup .pl-wca-side-title{margin-bottom:18px;font-size:22px;line-height:1.15}
			#pl-wc-affiliate-popup .pl-wca-side-title span{display:block;color:#FFD23F}
			#pl-wc-affiliate-popup .pl-wca-steps li{display:flex;align-items:center;gap:14px;position:relative}
			#pl-wc-affiliate-popup .pl-wca-steps li + li{margin-top:26px}
			#pl-wc-affiliate-popup .pl-wca-steps li + li::before{content:"";position:absolute;bottom:100%;inset-inline-start:21px;height:26px;border-inline-start:2px dashed #8E6BDB}
			#pl-wc-affiliate-popup .pl-wca-icon{width:44px;height:44px;flex-shrink:0;display:flex;align-items:center;justify-content:center;border-radius:50%;background:#FFD23F}
			#pl-wc-affiliate-popup .pl-wca-steps strong{display:block;margin-bottom:3px;font-size:15px;font-weight:700}
			#pl-wc-affiliate-popup .pl-wca-steps strong + span{display:block;font-size:12.5px;line-height:1.4;color:#D9C8FF}
			#pl-wc-affiliate-popup .pl-wca-logo{align-self:flex-start;height:34px;width:auto;margin-top:auto}
			#pl-wc-affiliate-popup .pl-wca-main{flex:1;min-width:0;display:flex;flex-direction:column;align-items:flex-start;gap:16px;padding:34px 36px 28px}
			#pl-wc-affiliate-popup .pl-wca-x{position:absolute;top:12px;inset-inline-end:12px;width:44px;height:44px;display:flex;align-items:center;justify-content:center;padding:0;border:0;border-radius:12px;background:transparent;cursor:pointer}
			#pl-wc-affiliate-popup .pl-wca-badge{padding:6px 11px;border-radius:999px;background:#FFD23F;color:#3B0F8C;font-size:12px;font-weight:700}
			#pl-wc-affiliate-popup h2{font-size:31px;line-height:1.08;letter-spacing:-.6px;color:#1B0B3A}
			#pl-wc-affiliate-popup h2 span{display:block;color:#6D28D9}
			#pl-wc-affiliate-popup .pl-wca-intro{font-size:14.5px;line-height:1.55;color:#44395C}
			#pl-wc-affiliate-popup .pl-wca-features{display:flex;flex-direction:column;gap:9px}
			#pl-wc-affiliate-popup .pl-wca-features li{display:flex;align-items:center;gap:10px;font-size:14px;font-weight:600}
			#pl-wc-affiliate-popup .pl-wca-features li span{width:22px;height:22px;flex-shrink:0;display:flex;align-items:center;justify-content:center;border-radius:50%;background:#F1EAFF}
			#pl-wc-affiliate-popup .pl-wca-footer{display:flex;flex-direction:column;gap:12px;margin-top:auto}
			#pl-wc-affiliate-popup .pl-wca-actions{display:flex;flex-wrap:wrap;align-items:center;gap:6px}
			#pl-wc-affiliate-popup .pl-wc-affiliate-cta{height:50px;display:flex;align-items:center;gap:9px;padding:0 22px;border-radius:14px;background:#6D28D9;color:#fff;font-size:15.5px;font-weight:700;text-decoration:none;box-shadow:0 5px 0 #3B0F8C}
			#pl-wc-affiliate-popup .pl-wc-affiliate-cta:hover,#pl-wc-affiliate-popup .pl-wc-affiliate-cta:focus{background:#5B21B6;color:#fff}
			#pl-wc-affiliate-popup .pl-wc-affiliate-cta[aria-disabled="true"]{opacity:.7;cursor:progress}
			#pl-wc-affiliate-popup .pl-wca-error{font-size:13px;line-height:1.4;color:#b32d2e}
			#pl-wc-affiliate-popup .pl-wc-affiliate-later{height:50px;padding:0 14px;border:0;background:transparent;color:#5E5178;font-family:inherit;font-size:14px;font-weight:600;cursor:pointer}
			#pl-wc-affiliate-popup .pl-wca-rating{font-size:12.5px;color:#5E5178}
			#pl-wc-affiliate-popup .pl-wca-rating > span{color:#F5A300}
			#pl-wc-affiliate-popup .pl-wca-rating b{color:#1B0B3A}
			#pl-wc-affiliate-popup a:focus-visible,#pl-wc-affiliate-popup button:focus-visible{outline:2px solid #6D28D9;outline-offset:3px}
			/* no room for two columns: keep the pitch and the buttons */
			@media (max-width:782px){
				#pl-wc-affiliate-popup{width:460px}
				#pl-wc-affiliate-popup .pl-wca-card{min-height:0}
				#pl-wc-affiliate-popup .pl-wca-side{display:none}
				#pl-wc-affiliate-popup .pl-wca-main{padding:28px 22px 24px}
			}
		</style>
		<?php
	}

	/**
	 * Install WC Affiliate from WordPress.org if it is missing, then activate it.
	 */
	public function install() {
		check_ajax_referer( self::INSTALL_ACTION );

		require_once ABSPATH . 'wp-admin/includes/plugin.php';

		$installed = file_exists( WP_PLUGIN_DIR . '/' . self::PLUGIN_FILE );

		if ( ! current_user_can( 'activate_plugin', self::PLUGIN_FILE ) || ( ! $installed && ! current_user_can( 'install_plugins' ) ) ) {
			wp_send_json_error( [ 'message' => __( 'You are not allowed to do this.', 'pluggable' ) ], 403 );
		}

		// anything printed on the way would break the JSON answer
		ob_start();

		$result = $installed ? true : $this->download();

		if ( ! is_wp_error( $result ) ) {
			$result = activate_plugin( self::PLUGIN_FILE );
		}

		ob_end_clean();

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( [ 'message' => wp_strip_all_tags( $result->get_error_message() ) ] );
		}

		wp_send_json_success( [ 'redirect' => admin_url( 'admin.php?page=' . self::PLUGIN_SLUG ) ] );
	}

	/**
	 * Install the plugin files, the way WordPress does it from the "Add Plugins" screen.
	 *
	 * @return true|\WP_Error
	 */
	public function download() {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/misc.php';
		require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';

		$api = plugins_api( 'plugin_information', [ 'slug' => self::PLUGIN_SLUG, 'fields' => [ 'sections' => false ] ] );

		if ( is_wp_error( $api ) ) return $api;

		$skin   = new \WP_Ajax_Upgrader_Skin();
		$result = ( new \Plugin_Upgrader( $skin ) )->install( $api->download_link );

		if ( is_wp_error( $result ) ) return $result;

		if ( is_wp_error( $skin->result ) ) return $skin->result;

		if ( $skin->get_errors()->has_errors() ) return $skin->get_errors();

		// null: WordPress needs FTP details, which only its own screen can ask for
		if ( true !== $result ) {
			return new \WP_Error( 'install_failed', __( 'Could not install automatically. Click again to continue on the WordPress screen.', 'pluggable' ) );
		}

		return true;
	}

	/**
	 * Hide the suggestion for the current user.
	 */
	public function dismiss() {
		check_ajax_referer( self::ACTION );

		if ( ! current_user_can( 'install_plugins' ) && ! current_user_can( 'activate_plugins' ) ) {
			wp_send_json_error( 'Unauthorized', 403 );
		}

		update_user_meta( get_current_user_id(), self::META_KEY, time() );

		wp_send_json_success();
	}
}

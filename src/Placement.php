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
 * Nothing in here depends on the host plugin, so any number of hosts can create it
 * and the hooks are still added only once.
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

	const META_KEY = 'pl_wc_affiliate_placement_dismissed';

	public function __construct() {
		$this->hooks();
	}

	public function hooks() {
		if ( did_action( 'pl-wc-affiliate-placement' ) ) return;
		do_action( 'pl-wc-affiliate-placement' );

		// fired by WooCommerce only, while it builds the status card
		add_action( 'woocommerce_after_dashboard_status_widget', [ $this, 'render' ] );
		add_action( 'wp_ajax_' . self::ACTION, [ $this, 'dismiss' ] );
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

		$cta = file_exists( WP_PLUGIN_DIR . '/' . self::PLUGIN_FILE ) ? __( 'Activate Now', 'pluggable' ) : __( 'Install Now', 'pluggable' );
		?>
		<li class="pl-wc-affiliate">
			<span class="pl-wc-affiliate-label"><?php esc_html_e( 'Start an affiliate program', 'pluggable' ); ?></span>
			<button type="button" class="button button-primary button-small pl-wc-affiliate-open" aria-haspopup="dialog"><?php esc_html_e( 'Increase Revenue', 'pluggable' ); ?></button>
			<button type="button" class="pl-wc-affiliate-dismiss" data-nonce="<?php echo esc_attr( wp_create_nonce( self::ACTION ) ); ?>">
				<span class="dashicons dashicons-no-alt" aria-hidden="true"></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Dismiss this suggestion', 'pluggable' ); ?></span>
			</button>
		</li>
		<?php $this->popup( $url, $cta ); ?>
		<style type="text/css">
			#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate{position:relative;padding:9px 28px 9px 12px}
			#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate .pl-wc-affiliate-label{display:block;font-size:13px;line-height:1.5;margin-bottom:2px;color:#646970}
			#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate .button{display:inline-block;padding:0 8px;color:#fff;background-color:#8523f5;border-color:#8523f5}
			#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate .button:hover,#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate .button:focus{background-color:#6f17d4;border-color:#6f17d4}
			#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate .pl-wc-affiliate-dismiss{position:absolute;top:4px;right:4px;padding:0;border:0;background:none;cursor:pointer;color:#a7aaad}
			#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate .pl-wc-affiliate-dismiss:hover,#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate .pl-wc-affiliate-dismiss:focus{color:#1e1e1e}
			/* sharing a row with "Net sales"; !important beats WooCommerce's full width rules */
			#woocommerce_dashboard_status .wc_status_list li.pl-half{width:50%!important;clear:none!important}
			#woocommerce_dashboard_status .wc_status_list li.sales-this-month.pl-half{border-right:1px solid #ececec}
			#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate.pl-half{border-top:0}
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
		$features = [
			__( 'Unlimited affiliates', 'pluggable' ),
			__( 'Real-time tracking of visits, referrals and earnings', 'pluggable' ),
			__( 'Flexible commission rates and cookie duration', 'pluggable' ),
			__( 'A dedicated dashboard for your affiliates', 'pluggable' ),
		];
		?>
		<dialog id="pl-wc-affiliate-popup" aria-labelledby="pl-wc-affiliate-popup-title">
			<div class="pl-wc-affiliate-popup-body">
				<button type="button" class="pl-wc-affiliate-close pl-wc-affiliate-x">
					<span class="dashicons dashicons-no-alt" aria-hidden="true"></span>
					<span class="screen-reader-text"><?php esc_html_e( 'Close', 'pluggable' ); ?></span>
				</button>
				<h2 id="pl-wc-affiliate-popup-title"><?php esc_html_e( 'Grow your store with WC Affiliate', 'pluggable' ); ?></h2>
				<p><?php esc_html_e( 'Let others sell for you. WC Affiliate adds an affiliate program to your WooCommerce store, and it is free to start.', 'pluggable' ); ?></p>
				<ul>
					<?php foreach ( $features as $feature ) : ?>
						<li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php echo esc_html( $feature ); ?></li>
					<?php endforeach; ?>
				</ul>
				<div class="pl-wc-affiliate-popup-footer">
					<button type="button" class="button pl-wc-affiliate-close pl-wc-affiliate-later"><?php esc_html_e( 'Maybe later', 'pluggable' ); ?></button>
					<a class="button button-primary pl-wc-affiliate-cta" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $cta ); ?></a>
				</div>
			</div>
		</dialog>
		<style type="text/css">
			#pl-wc-affiliate-popup{width:440px;max-width:90vw;padding:0;border:0;border-radius:8px;color:#3c3c42;box-shadow:0 10px 40px rgba(0,0,0,.25)}
			#pl-wc-affiliate-popup::backdrop{background:rgba(0,0,0,.5)}
			#pl-wc-affiliate-popup .pl-wc-affiliate-popup-body{position:relative;padding:24px}
			#pl-wc-affiliate-popup h2{margin:0 0 8px;padding:0 24px 0 0;font-size:18px;line-height:1.4}
			#pl-wc-affiliate-popup li{display:flex;gap:6px;margin-bottom:8px}
			#pl-wc-affiliate-popup li .dashicons{color:#8523f5}
			#pl-wc-affiliate-popup .pl-wc-affiliate-popup-footer{display:flex;justify-content:flex-end;gap:8px;margin-top:20px}
			#pl-wc-affiliate-popup .pl-wc-affiliate-x{position:absolute;top:12px;right:12px;padding:0;border:0;background:none;cursor:pointer;color:#787c82}
			/* a plain text button, in the colour of the paragraph; keyboard users still get a focus outline */
			#pl-wc-affiliate-popup .pl-wc-affiliate-later,#pl-wc-affiliate-popup .pl-wc-affiliate-later:hover,#pl-wc-affiliate-popup .pl-wc-affiliate-later:focus{color:inherit;background:none;border:0;box-shadow:none}
			#pl-wc-affiliate-popup .pl-wc-affiliate-later:focus-visible{outline:2px solid #8523f5}
			#pl-wc-affiliate-popup .pl-wc-affiliate-cta{background-color:#8523f5;border-color:#8523f5}
			#pl-wc-affiliate-popup .pl-wc-affiliate-cta:hover,#pl-wc-affiliate-popup .pl-wc-affiliate-cta:focus{background-color:#6f17d4;border-color:#6f17d4}
		</style>
		<?php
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

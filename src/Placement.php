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
		if ( get_user_meta( get_current_user_id(), self::META_KEY, true ) ) return;

		$url = $this->get_action_url();

		if ( '' === $url ) return;
		?>
		<li class="pl-wc-affiliate">
			<span class="pl-wc-affiliate-label"><?php esc_html_e( 'Start an affiliate program', 'pluggable' ); ?></span>
			<a class="button button-primary button-small" href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'Increase Revenue', 'pluggable' ); ?></a>
			<button type="button" class="pl-wc-affiliate-dismiss" data-nonce="<?php echo esc_attr( wp_create_nonce( self::ACTION ) ); ?>">
				<span class="dashicons dashicons-no-alt" aria-hidden="true"></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Dismiss this suggestion', 'pluggable' ); ?></span>
			</button>
		</li>
		<style type="text/css">
			#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate{position:relative;padding:9px 28px 9px 12px}
			#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate .pl-wc-affiliate-label{display:block;font-size:13px;line-height:1.5;margin-bottom:2px;color:#646970}
			#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate a.button{display:inline-block;padding:0 8px;color:#fff;background-color:#8523f5;border-color:#8523f5}
			#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate a.button:hover,#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate a.button:focus{background-color:#6f17d4;border-color:#6f17d4}
			#woocommerce_dashboard_status .wc_status_list li.pl-wc-affiliate a.button::before{content:none}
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

				// WooCommerce only lets us print at the end of the list
				if ( $sales.length ) {
					$item.insertAfter($sales).add($sales).addClass('pl-half')
				}

				$item.on( 'click', '.pl-wc-affiliate-dismiss', function(){
					$.post( ajaxurl, { action: '<?php echo esc_js( self::ACTION ); ?>', _wpnonce: $(this).data('nonce') } )
					$sales.removeClass('pl-half')
					$item.remove()
				} )
			})
		</script>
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

<?php
/**
 * Plugin integration for Checkout Blocker.
 *
 * @package TalistechCheckoutBlocker
 */

declare(strict_types=1);

namespace Talistech\CheckoutBlocker;

/** Register WooCommerce integration and privacy guidance. */
final class Plugin {

	public static function registerNetworkTranslations( string $pluginFile ): void {
		if ( plugin_basename( $pluginFile ) !== plugin_basename( TCB_PLUGIN_FILE ) ) {
			return;
		}

		// WordPress registers Domain Path for site-active plugins, but not network-active plugins.
		global $wp_textdomain_registry;
		$wp_textdomain_registry->set_custom_path( 'talistech-checkout-blocker-for-woocommerce', dirname( TCB_PLUGIN_FILE ) . '/languages' );
	}

	public static function boot(): void {
		add_action( 'admin_init', array( self::class, 'privacyPolicy' ) );
		if ( ! self::hasSupportedWooCommerce() ) {
			add_action( 'admin_notices', array( self::class, 'dependencyNotice' ) );
			add_action( 'network_admin_notices', array( self::class, 'dependencyNotice' ) );
			return;
		}

		if ( class_exists( 'Talistech_Checkout_Blocker' ) ) {
			add_action( 'admin_notices', array( self::class, 'legacyConflictNotice' ) );
			add_action( 'network_admin_notices', array( self::class, 'legacyConflictNotice' ) );
			return;
		}

		$settings = Settings::get();
		$matcher  = new RuleMatcher( $settings );
		$sessions = new Sessions();
		$admin    = new Admin( $sessions );

		$admin->register();
		( new WooCommerce( $matcher, new Notifications() ) )->register();
		CLI::register();
	}

	public static function privacyPolicy(): void {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
			return;
		}
		wp_add_privacy_policy_content(
			'Talistech Checkout Blocker for WooCommerce',
			wp_kses_post( '<p>' . __( 'This shop uses checkout block rules containing email addresses, names or billing addresses. For signed-in customers, both account and billing email addresses are checked. Rules are kept until an administrator removes them or uninstalls the plugin.', 'talistech-checkout-blocker-for-woocommerce' ) . '</p><p>' . __( 'If administrator notifications are enabled, matching checkout details (including account and billing email addresses, name, address, IP address, user agent, time and checkout URL without query parameters) are sent through this site\'s WordPress mail system. Mail retention is controlled by the shop and its mail provider. The plugin does not transmit data to Talistech or use an external tracking service.', 'talistech-checkout-blocker-for-woocommerce' ) . '</p><p>' . __( 'Notification limits store keyed IP hashes with a ten-minute validity and an hourly counter. Expired hashes are pruned on the next notification attempt, and all limiter data is removed when the plugin is uninstalled. Adapt this text to the shop\'s actual purpose, retention periods and privacy practices.', 'talistech-checkout-blocker-for-woocommerce' ) . '</p>' )
		);
	}

	public static function dependencyNotice(): void {
		if ( ! self::canShowOperationalNotice() || self::hasSupportedWooCommerce() ) {
			return;
		}

		echo '<div class="notice notice-error is-dismissible"><p>' . esc_html__(
			'Talistech Checkout Blocker for WooCommerce is currently inactive. Activate WooCommerce 10.9 or newer to enable checkout blocking.',
			'talistech-checkout-blocker-for-woocommerce'
		) . '</p></div>';
	}

	public static function legacyConflictNotice(): void {
		if ( ! self::canShowOperationalNotice() || ! class_exists( 'Talistech_Checkout_Blocker' ) ) {
			return;
		}

		echo '<div class="notice notice-warning is-dismissible"><p>' . esc_html__(
			'The legacy Talistech BV Checkout Blocker is active. Deactivate it before using this plugin to avoid duplicate checkout validation.',
			'talistech-checkout-blocker-for-woocommerce'
		) . '</p></div>';
	}

	private static function hasSupportedWooCommerce(): bool {
		return defined( 'WC_VERSION' ) && version_compare( (string) WC_VERSION, '10.9', '>=' );
	}

	private static function canShowOperationalNotice(): bool {
		if ( ! current_user_can( 'activate_plugins' ) || ! function_exists( 'get_current_screen' ) ) {
			return false;
		}

		$screen = get_current_screen();
		return $screen !== null && in_array(
			$screen->id,
			array( 'plugins', 'plugins-network', Settings::PAGE_HOOK ),
			true
		);
	}
}

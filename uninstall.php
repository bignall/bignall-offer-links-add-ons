<?php
/**
 * Deletes the settings and remembered product names. Your links belong to Offer Links and stay.
 *
 * @package BignallOLAddOns
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

$bignall_ola_clean = static function () {
	global $wpdb;
	delete_option( 'bignall_ol_add_ons_settings' );
	$wpdb->query( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare(
			"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
			$wpdb->esc_like( '_transient_bignall_ola_name_' ) . '%',
			$wpdb->esc_like( '_transient_timeout_bignall_ola_name_' ) . '%'
		)
	);
};

if ( is_multisite() ) {
	foreach ( get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) as $bignall_ola_site ) {
		switch_to_blog( (int) $bignall_ola_site );
		$bignall_ola_clean();
		restore_current_blog();
	}
} else {
	$bignall_ola_clean();
}

<?php
/**
 * Plugin Name:       Bignall Offer Links Add-ons
 * Plugin URI:        https://bignall.github.io/bignall-offer-links-add-ons/
 * Description:       Optional extras for Bignall Offer Links that save typing when you add links. Each one is off until you turn it on.
 * Version:           0.1.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Requires Plugins:  bignall-offer-links
 * Author:            RB Creative Solutions
 * Author URI:        https://rbcreativesolutions.net/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       bignall-offer-links-add-ons
 * Update URI:        https://github.com/bignall/bignall-offer-links-add-ons
 *
 * @package BignallOLAddOns
 */

defined( 'ABSPATH' ) || exit;

// Keep this file PHP 5.6-compatible so old hosts get a notice instead of a parse error.
if ( version_compare( PHP_VERSION, '8.1', '<' ) ) {
	add_action(
		'admin_notices',
		function () {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'Offer Links Add-ons requires PHP 8.1 or newer.', 'bignall-offer-links-add-ons' ) . '</p></div>';
		}
	);
	return;
}

// Another copy is already loaded from a different folder.
if ( defined( 'BIGNALL_OL_ADD_ONS_FILE' ) ) {
	return;
}
define( 'BIGNALL_OL_ADD_ONS_FILE', __FILE__ );

require_once __DIR__ . '/src/autoload.php';

BignallOLAddOns\App::start();

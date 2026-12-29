<?php
/**
 * Connects the add-ons to Bignall Offer Links.
 *
 * @package BignallOLAddOns
 */

declare(strict_types=1);

namespace BignallOLAddOns;

use BignallOL\Sources\SourceRegistry;
use BignallOLAddOns\Names\JVZooNames;
use BignallOLAddOns\Names\NameLookup;
use BignallOLAddOns\Names\NamedSource;
use BignallOLAddOns\Names\ProductNames;

final class App {

	public const GUIDE    = 'https://bignall.github.io/bignall-offer-links-add-ons/guide.html';
	public const RELEASES = 'https://github.com/bignall/bignall-offer-links-add-ons/releases/latest';

	/**
	 * Runs as soon as the file loads. WordPress loads this plugin before Offer Links, and Offer
	 * Links registers its networks early on plugins_loaded, so waiting any longer would miss it.
	 */
	public static function start(): void {
		add_action( 'bignall_ol_register_sources', array( self::class, 'registerSources' ), 100 );
		add_action( 'plugins_loaded', array( self::class, 'ready' ), 20 );
	}

	/** @return array<string, NameLookup> Networks whose product names can be looked up. Add new ones here. */
	public static function lookups(): array {
		$lookups = array();
		foreach ( array( new JVZooNames() ) as $lookup ) {
			$lookups[ $lookup->slug() ] = $lookup;
		}
		return $lookups;
	}

	/** Put a name lookup around each network it's turned on for. The network's own rules still apply. */
	public static function registerSources( SourceRegistry $sources ): void {
		$names = new ProductNames();
		foreach ( self::lookups() as $slug => $lookup ) {
			$source = $sources->get( $slug );
			if ( null !== $source && Settings::looksUpNames( $slug ) ) {
				$sources->register( new NamedSource( $source, $lookup, $names ) );
			}
		}
	}

	public static function ready(): void {
		// Set once Offer Links has started, not while it waits to take over from its old version.
		if ( ! defined( 'BIGNALL_OL_FILE' ) ) {
			add_action( 'admin_notices', array( self::class, 'missingNotice' ) );
			return;
		}
		if ( is_admin() ) {
			Settings::init();
			Admin\AddOnsPage::init();
		}
	}

	public static function missingNotice(): void {
		if ( current_user_can( 'activate_plugins' ) ) {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'Offer Links Add-ons needs the plugin Bignall Offer Links. Install and activate it first.', 'bignall-offer-links-add-ons' ) . '</p></div>';
		}
	}
}

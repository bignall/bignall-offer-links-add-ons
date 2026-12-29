<?php
/**
 * Which add-ons are on, stored in one option. Everything is off until someone turns it on.
 *
 * @package BignallOLAddOns
 */

declare(strict_types=1);

namespace BignallOLAddOns;

final class Settings {

	public const OPTION = 'bignall_ol_add_ons_settings';
	public const GROUP  = 'bignall-ol-add-ons';

	public static function init(): void {
		add_action( 'admin_init', array( self::class, 'register' ) );
	}

	public static function register(): void {
		register_setting(
			self::GROUP,
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( self::class, 'sanitize' ),
			)
		);
	}

	/** Whether to look up product names for a network. */
	public static function looksUpNames( string $network ): bool {
		$saved = get_option( self::OPTION, array() );
		return is_array( $saved ) && in_array( $network, (array) ( $saved['names'] ?? array() ), true );
	}

	/**
	 * @param mixed $input Raw form values.
	 * @return array{names: list<string>}
	 */
	public static function sanitize( $input ): array {
		$names = is_array( $input ) ? (array) ( $input['names'] ?? array() ) : array();
		return array( 'names' => array_values( array_intersect( array_keys( App::lookups() ), $names ) ) );
	}
}

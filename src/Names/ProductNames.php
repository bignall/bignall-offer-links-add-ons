<?php
/**
 * Looks up product names on a network's site, and remembers them.
 *
 * @package BignallOLAddOns
 */

declare(strict_types=1);

namespace BignallOLAddOns\Names;

final class ProductNames {

	/** Start of the transients' names. uninstall.php deletes them by it. */
	public const CACHE_PREFIX = 'bignall_ola_name_';

	private const MAX_LOOKUPS = 25; // Per request, so a long paste can't stall the page.

	private int $lookups = 0;

	/** The product's name, or "" if it can't be read. */
	public function get( NameLookup $network, string $offerId ): string {
		$url = $network->pageUrl( $offerId );
		if ( '' === $url ) {
			return '';
		}

		$key    = self::CACHE_PREFIX . $network->slug() . '_' . md5( $offerId );
		$cached = get_transient( $key );
		if ( is_string( $cached ) ) {
			return $cached;
		}
		if ( $this->lookups >= self::MAX_LOOKUPS ) {
			return '';
		}
		++$this->lookups;

		// wp_remote_get, not wp_safe_remote_get: the address is always the network's, never user input.
		$response = wp_remote_get(
			$url,
			array(
				'timeout'             => 8,
				'redirection'         => 2,
				'limit_response_size' => 256 * KB_IN_BYTES,
			)
		);
		if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
			return ''; // Network or server trouble: don't cache, so the next paste tries again.
		}

		$name = $network->nameFromPage( (string) wp_remote_retrieve_body( $response ) );
		// A page without a product name (unknown ID) is cached briefly, so it isn't refetched on every paste.
		set_transient( $key, $name, '' !== $name ? WEEK_IN_SECONDS : HOUR_IN_SECONDS );
		return $name;
	}
}

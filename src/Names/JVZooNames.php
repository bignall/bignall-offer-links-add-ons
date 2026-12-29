<?php
/**
 * JVZoo product names, from the title of a product's public Affiliate Information page.
 *
 * JVZoo's terms (section 10) don't allow automated reading of its site without its written
 * consent, so this is off by default and the settings screen says so.
 *
 * @package BignallOLAddOns
 */

declare(strict_types=1);

namespace BignallOLAddOns\Names;

final class JVZooNames implements NameLookup {

	public function slug(): string {
		return 'jvzoo';
	}

	public function label(): string {
		return 'JVZoo';
	}

	public function caution(): string {
		return __( 'Your site loads the product’s public page on JVZoo to read its name. JVZoo’s terms don’t allow automated reading of its site without its written permission, and it could act on your account for it. Turn this on only if you have permission or accept that risk.', 'bignall-offer-links-add-ons' );
	}

	public function pageUrl( string $offerId ): string {
		return 1 === preg_match( '/^[1-9]\d*$/', $offerId ) ? 'https://www.jvzoo.com/affiliate/affiliateinfonew/index/' . $offerId : '';
	}

	/** "<Product> - Affiliate Information - JVZoo" → "<Product>". */
	public function nameFromPage( string $html ): string {
		if ( ! preg_match( '#<title[^>]*>(.*?)</title>#is', $html, $m ) ) {
			return '';
		}
		$title = trim( (string) preg_replace( '/\s+/u', ' ', html_entity_decode( $m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
		// Anything else is a login or "not found" page.
		return preg_match( '/^(.+?)\s+-\s+Affiliate Information\s+-\s+JVZoo$/i', $title, $n ) ? sanitize_text_field( $n[1] ) : '';
	}
}

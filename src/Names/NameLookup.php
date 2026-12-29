<?php
/**
 * How to find a product's name on one network's site.
 *
 * @package BignallOLAddOns
 */

declare(strict_types=1);

namespace BignallOLAddOns\Names;

interface NameLookup {

	/** The network's slug in Offer Links, e.g. "jvzoo". */
	public function slug(): string;

	/** The network's name. */
	public function label(): string;

	/** What someone should know before turning this on, such as the network's rules. Translated. */
	public function caution(): string;

	/** The public page that shows the product's name, or "" if there's none for this ID. Never an affiliate link, which would count as a click. */
	public function pageUrl( string $offerId ): string;

	/** The product's name from that page's HTML, or "" if it isn't a product's page. */
	public function nameFromPage( string $html ): string;
}

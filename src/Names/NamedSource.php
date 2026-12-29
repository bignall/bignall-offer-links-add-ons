<?php
/**
 * One of Offer Links' networks, which also looks up the product's name for a link added without one.
 * Everything else is passed on to the network itself.
 *
 * @package BignallOLAddOns
 */

declare(strict_types=1);

namespace BignallOLAddOns\Names;

use BignallOL\Sources\Offer;
use BignallOL\Sources\Source;

final class NamedSource implements Source {

	public function __construct(
		private readonly Source $source,
		private readonly NameLookup $lookup,
		private readonly ProductNames $names,
	) {}

	public function slug(): string {
		return $this->source->slug();
	}

	public function label(): string {
		return $this->source->label();
	}

	public function hasOfferApi(): bool {
		return $this->source->hasOfferApi();
	}

	public function canListOffers(): bool {
		return $this->source->canListOffers();
	}

	public function listOffers( bool $fresh = false ): array|\WP_Error {
		return $this->source->listOffers( $fresh );
	}

	public function offerFromUrl( string $url, string $name = '' ): Offer|\WP_Error|null {
		$offer = $this->source->offerFromUrl( $url, $name );
		if ( '' !== $name || ! $offer instanceof Offer ) {
			return $offer;
		}
		$found = $this->names->get( $this->lookup, $offer->offerId );
		return '' !== $found ? Offer::fromArray( array( 'name' => $found ) + $offer->toArray() ) : $offer;
	}

	public function applySubId( string $url, string $subid ): string {
		return $this->source->applySubId( $url, $subid );
	}
}

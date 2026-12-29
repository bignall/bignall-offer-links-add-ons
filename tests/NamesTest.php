<?php

declare(strict_types=1);

namespace BignallOLAddOns\Tests;

use BignallOL\Sources\JVZoo\JVZooSource;
use BignallOL\Sources\SourceRegistry;
use BignallOLAddOns\App;
use BignallOLAddOns\Names\JVZooNames;
use BignallOLAddOns\Settings;
use PHPUnit\Framework\TestCase;

final class NamesTest extends TestCase {

	private const LINK = 'https://jvz3.com/c/12/34';

	protected function setUp(): void {
		$GLOBALS['ola_test'] = array(
			'requests' => array(),
			'response' => array( 'code' => 200, 'body' => '<title>Tom &amp; Co - Affiliate Information - JVZoo</title>' ),
		);
	}

	/** Offer Links' own registry and JVZoo network, with the add-on connected to them. */
	private function sources( bool $on ): SourceRegistry {
		if ( ! class_exists( JVZooSource::class ) ) {
			self::markTestSkipped( 'Needs the Offer Links repository (OFFER_LINKS_DIR).' );
		}
		$GLOBALS['ola_test']['options'][ Settings::OPTION ] = array( 'names' => $on ? array( 'jvzoo' ) : array() );
		$sources = new SourceRegistry();
		$sources->register( new JVZooSource() );
		App::registerSources( $sources );
		return $sources;
	}

	public function test_name_from_page(): void {
		$names = new JVZooNames();
		self::assertSame( 'My Product', $names->nameFromPage( "<title>My\n Product - Affiliate Information - JVZoo</title>" ) );
		self::assertSame( '', $names->nameFromPage( '<title>Login - JVZoo</title>' ) );
		self::assertSame( '', $names->nameFromPage( '' ) );
		self::assertSame( '', $names->pageUrl( '../login' ) );
	}

	public function test_off_by_default_and_sanitized(): void {
		self::assertFalse( Settings::looksUpNames( 'jvzoo' ) );
		self::assertSame( array( 'names' => array() ), Settings::sanitize( null ) );
		self::assertSame( array( 'names' => array( 'jvzoo' ) ), Settings::sanitize( array( 'names' => array( 'jvzoo', 'other' ) ) ) );
	}

	public function test_off_never_contacts_the_network(): void {
		self::assertSame( 'JVZoo product 34', $this->sources( false )->offerFromUrl( self::LINK )->name );
		self::assertSame( array(), $GLOBALS['ola_test']['requests'] );
	}

	public function test_on_finds_the_name_once(): void {
		$sources = $this->sources( true );
		$offer   = $sources->offerFromUrl( self::LINK );
		self::assertSame( 'Tom & Co', $offer->name );
		self::assertSame( '34', $offer->offerId );
		self::assertSame( 'jvzoo', $offer->source );
		self::assertSame( self::LINK, $offer->affiliateUrl );
		$sources->offerFromUrl( self::LINK );
		self::assertSame( array( 'https://www.jvzoo.com/affiliate/affiliateinfonew/index/34' ), $GLOBALS['ola_test']['requests'] );
	}

	public function test_typed_names_and_other_links_are_left_alone(): void {
		$sources = $this->sources( true );
		self::assertSame( 'Mine', $sources->offerFromUrl( self::LINK, 'Mine' )->name );
		self::assertInstanceOf( \WP_Error::class, $sources->offerFromUrl( 'https://www.jvzoo.com/products/34' ) );
		self::assertSame( '', $sources->offerFromUrl( 'https://example.com/' )->name );
		self::assertSame( array(), $GLOBALS['ola_test']['requests'] );
	}

	public function test_trouble_keeps_the_stand_in_name(): void {
		$sources = $this->sources( true );
		$GLOBALS['ola_test']['response'] = new \WP_Error( 'timeout' );
		self::assertSame( 'JVZoo product 34', $sources->offerFromUrl( self::LINK )->name );
		self::assertArrayNotHasKey( 'transients', $GLOBALS['ola_test'] );
	}

	public function test_no_more_than_25_lookups_at_a_time(): void {
		$sources = $this->sources( true );
		for ( $i = 1; $i <= 30; $i++ ) {
			$sources->offerFromUrl( 'https://jvz3.com/c/12/' . $i );
		}
		self::assertCount( 25, $GLOBALS['ola_test']['requests'] );
	}
}

<?php
/**
 * Test bootstrap: WordPress isn't loaded, so stand in for the few functions the tested code calls.
 * Tests of the connection to Offer Links need its code: set OFFER_LINKS_DIR to its repository, or
 * keep it at ../aff-link-cloaker/aff-link-cloaker. Without it, those tests are skipped.
 *
 * @package BignallOLAddOns
 */

declare(strict_types=1);

require dirname( __DIR__ ) . '/vendor/autoload.php';
require dirname( __DIR__ ) . '/src/autoload.php';

const WEEK_IN_SECONDS = 604800;
const HOUR_IN_SECONDS = 3600;
const KB_IN_BYTES     = 1024;

$GLOBALS['ola_test'] = array();

$ola_core = getenv( 'OFFER_LINKS_DIR' ) ?: dirname( __DIR__, 2 ) . '/aff-link-cloaker/aff-link-cloaker';
spl_autoload_register(
	static function ( string $name ) use ( $ola_core ): void {
		$file = $ola_core . '/src/' . str_replace( '\\', '/', substr( $name, strlen( 'BignallOL\\' ) ) ) . '.php';
		if ( str_starts_with( $name, 'BignallOL\\' ) && is_file( $file ) ) {
			require $file;
		}
	}
);

class WP_Error {
	public function __construct( public string $code = '', public string $message = '' ) {}
}
function is_wp_error( $thing ): bool { // phpcs:ignore
	return $thing instanceof WP_Error;
}
function __( string $text, string $domain = 'default' ): string { // phpcs:ignore
	return $text;
}
function sanitize_text_field( $text ): string { // phpcs:ignore
	return trim( strip_tags( (string) $text ) );
}
function esc_url_raw( $url ): string { // phpcs:ignore
	return (string) $url;
}
function wp_parse_url( $url, $component = -1 ) { // phpcs:ignore
	return parse_url( $url, $component );
}
function get_option( string $name, $default = false ) { // phpcs:ignore
	return $GLOBALS['ola_test']['options'][ $name ] ?? $default;
}
function get_transient( string $key ) { // phpcs:ignore
	return $GLOBALS['ola_test']['transients'][ $key ] ?? false;
}
function set_transient( string $key, $value, int $ttl = 0 ): bool { // phpcs:ignore
	$GLOBALS['ola_test']['transients'][ $key ] = $value;
	return true;
}
function wp_remote_get( string $url, array $args = array() ) { // phpcs:ignore
	$GLOBALS['ola_test']['requests'][] = $url;
	return $GLOBALS['ola_test']['response'];
}
function wp_remote_retrieve_response_code( $response ) { // phpcs:ignore
	return $response['code'];
}
function wp_remote_retrieve_body( $response ) { // phpcs:ignore
	return $response['body'];
}

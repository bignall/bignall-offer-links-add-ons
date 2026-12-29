/** Runs the extension's own files with a stand-in for the page. No browser needed. */
const test = require( 'node:test' );
const assert = require( 'node:assert' );
const fs = require( 'node:fs' );
const path = require( 'node:path' );
const vm = require( 'node:vm' );

const DIR = path.join( __dirname, '../browser-extension' );
const read = ( f ) => fs.readFileSync( path.join( DIR, f ), 'utf8' );

function load( document ) {
	const context = vm.createContext( { URL, document } );
	for ( const file of [ 'networks/networks.js', 'networks/jvzoo.js' ] ) {
		vm.runInContext( read( file ), context );
	}
	return ( code ) => vm.runInContext( code, context );
}

test( 'recognises a network by its site', () => {
	const run = load( {} );
	assert.equal( run( `olaNetworkFor( 'https://www.jvzoo.com/affiliates' ).id` ), 'jvzoo' );
	assert.equal( run( `olaNetworkFor( 'https://jvzoo.com.example.net/' )` ), undefined );
	assert.equal( run( `olaNetworkFor( 'chrome://extensions' )` ), undefined );
} );

test( 'reads names and links from Get Link boxes', () => {
	const run = load( {
		title: 'Approved Products - JVZoo',
		querySelector: () => null,
		querySelectorAll: ( s ) => s.startsWith( 'input[id^=' ) ? [ { id: 'affiliate_link34', value: 'https://www.jvzoo.com/c/12/34' } ] : [],
		getElementById: ( id ) => id === 'modalTitle34' ? { textContent: ' My  Product ' } : null,
	} );
	const result = JSON.parse( run( `JSON.stringify( OLA_NETWORKS[ 0 ].scrape( '' ) )` ) );
	assert.deepEqual( result.links, [ { url: 'https://www.jvzoo.com/c/12/34', name: 'My Product', product: '34' } ] );
	assert.equal( result.affiliateId, '12' );
} );

test( 'every network file is loaded by the popup, and every site is in the manifest', () => {
	const popup = read( 'popup.html' );
	for ( const file of fs.readdirSync( path.join( DIR, 'networks' ) ) ) {
		assert.ok( popup.includes( `networks/${ file }` ), file );
	}
	const run = load( {} );
	for ( const pattern of JSON.parse( read( 'manifest.json' ) ).host_permissions ) {
		assert.ok( run( `olaNetworkFor( '${ pattern.replace( '*', '' ) }' )` ), pattern );
	}
} );

/**
 * The networks the extension can read. Each has its own file in this folder, which adds:
 *
 *   id      Its slug in Offer Links.
 *   label   Its name.
 *   hosts   Matches the host names of its site. List them in manifest.json's host_permissions too.
 *   page    Where to find the page that lists your products.
 *   scrape  Function run inside the page. Gets your affiliate ID ('' if unknown) and returns
 *           { links: [ { url, name, product } ], affiliateId, productsWithoutLink }.
 *
 * To add one, create its file, load it in popup.html, and add a field for the affiliate ID to
 * options.html if it needs one.
 */
const OLA_NETWORKS = [];

/** The network a tab is on, or undefined. */
function olaNetworkFor( url ) {
	try {
		const { host } = new URL( url );
		return OLA_NETWORKS.find( ( n ) => n.hosts.test( host ) );
	} catch {
		return undefined;
	}
}

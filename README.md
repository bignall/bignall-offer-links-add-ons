# Bignall Offer Links Add-ons

**Website: https://bignall.github.io/bignall-offer-links-add-ons/ · [Guide](https://bignall.github.io/bignall-offer-links-add-ons/guide.html)**

Optional extras for [Bignall Offer Links](https://github.com/bignall/bignall-offer-links): a WordPress plugin, and a browser extension in `browser-extension/`. What each one does, and what to check before using it, is in the [guide](https://bignall.github.io/bignall-offer-links-add-ons/guide.html).

This is released only on GitHub. **Never submit it to WordPress.org or copy its lookups into Offer Links**: WordPress.org doesn't accept plugins that read sites whose terms don't allow it.

## Adding a network

- **Product names:** add a class in `src/Names/` that implements `NameLookup`, and list it in `App::lookups()`. It gets its own checkbox. Offer Links must already know the network (a `Source` with the same slug).
- **Extension:** add a file in `browser-extension/networks/` (see `networks.js` there), load it in `popup.html`, and list its site in `manifest.json`.
- Read the network's terms first, and put what they say in `caution()`, the extension's options page, the guide and `readme.txt`.

## Build from source

```bash
composer install            # PHPUnit, for the tests; the plugin itself has no dependencies
composer test
node --test tests/          # the extension's tests
bin/build-zip.sh            # writes dist/bignall-offer-links-add-ons-<version>.zip
bin/build-extension-zip.sh  # writes dist/bignall-offer-links-add-ons-extension-<version>.zip
```

To release, set `Version:` in `bignall-offer-links-add-ons.php` and `Stable tag:` in `readme.txt` (and `version` in `browser-extension/manifest.json` if it changed), add `release-notes/v<version>.md`, commit, and push the tag `v<version>`. GitHub builds both zips and publishes the release.

GPL-2.0-or-later.

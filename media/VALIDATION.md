# Release 1.2.2 media validation

Admin screenshot updated on 2026-12-03. The artwork and checkout screenshot are unchanged from 2026-10-12.

The banner and both social masters were edited with the built-in imagegen tool to display **Talistech Checkout Blocker for WooCommerce**. Icons and avatar have no product-name lettering and retain their original artwork. No official WooCommerce, Automattic or WordPress logo is used.

The admin screenshot was recaptured in Chromium on the local WordPress 7.1.5 / WooCommerce 11.3.1 Plugin Lab with fictitious, unsaved form values. It shows the top-level menu and unnumbered section titles. The checkout rejection shown in the unchanged second screenshot followed a real Place order request. Both screenshots are unretouched. Capture conditions are in `sources/capture-notes.json`.

The export script validates all nine PNG files, dimensions, integrity, file-size limits and SHA-256 hashes. `manifest.json` records the current results. The preview overview is captured from the current local preview page. Historical generation prompts remain solely for provenance.

The media archive is a handover pack; submit the separate installation ZIP. Directory assets are staged separately under `dist/wordpress-org/assets/`.

# Multisite Toolbar Additions

![Multisite Toolbar Additions](assets-github/banner-en-1280x640.png)

## About

**Many sites. One move.**

**For single WordPress sites and Multisite networks. Both have been supported since 2012.**

Put your WordPress menu in the toolbar, alongside practical administration shortcuts. Part of the QuickNav family.

I created Multisite Toolbar Additions in 2012 for my own needs. Since then, it has been part of every personal and client WordPress installation I manage, and it remains one of my favorite everyday helper plugins.

**Version 4.3.0 · WordPress 6.7+ · PHP 8.2+**

**Release preparation:** Version 4.3.0 is prepared for approval. The latest published release remains [4.2.2](https://github.com/deckerweb/multisite-toolbar-additions/releases/tag/v4.2.2). The 4.3.0 download will follow after release approval. Compatibility checks include WordPress 7.2 RC5; this does not certify the forthcoming final Core release.

[English](README.md) · [Deutsch](README-de.md) · [Website](https://deckerwebplugins.com/en/plugins/multisite-toolbar-additions/) · [Download](https://github.com/deckerweb/multisite-toolbar-additions/releases/latest) · [FAQ by topic](https://github.com/deckerweb/multisite-toolbar-additions/wiki/FAQ-English)

![Settings on a single WordPress site: toolbar menu, visibility, position and depth.](assets/screenshots/settings-en.png)

Settings on a single WordPress site: toolbar menu, visibility, position and depth.

## Contents

[At a glance](#at-a-glance) · [Installation and first steps](#installation-and-first-steps) · [Main features](#main-features) · [FAQ](#faq) · [Screenshots](#screenshots) · [Changelog](#changelog) · [Project](#project) · [Support and security](#support-and-security) · [License and credits](#license-and-credits)

## At a glance

- Select a source site and menu independently of your theme. Keep root entries separate or group them under the menu’s name. A custom label is optional.
- Choose first/last, before/after a reference item or the right side. Show the menu on the frontend, in WP-Admin or both. Choose one to ten child levels, or all. Missing references fall back to the end.
- Plugins and Themes appear consecutively in the website toolbar menu, including Multisite. Additions under New remain last and have independent switches: Plugins on, Themes off. Both ZIP admin submenu links default to on. Upload links use available shared uploader pages or dedicated local pages with drag-and-drop and bounded metadata previews; WordPress performs installation.
- Use one network-wide menu source with optional viewing by website administrators. Shared menus remain editable only by super administrators. Destination permissions still apply; website expansion is bounded.
- Library 1.3.0 offers curated plugins with prerequisite/hash checks and optional online catalog updates. Updater 2.4.0 uses normal WordPress updates. Assets are local; no telemetry is collected.
- Inspect the menu structure with the selected depth and grouping without saving. A compact overview explains visibility, positioning and active uploader providers. Missing sources and page-specific missing toolbar anchors are explained.
- Active DevKit Pro, WP Debug Toolkit and WP Admin Cleaner appear in a compact group below the website toolbar entry. Verified module and settings links are available to administrators and super administrators only. Plugin access restrictions remain respected. Keep the group below the website entry or place it on the right with one of three original icons. Its label is customizable. WP Debug Toolkit opens its installed Debug Viewer first, using the configured slug; plugin settings remain directly available. Site Essentials 1.1.0 or newer adds settings, PHP memory/system information, upload limits and website checks to this group; links are shown only while it is active and the destination is available. Network settings additionally require network activation and matching permissions.
- The deckerweb catalog appears under New → Install Plugin, below Upload plugin ZIP, and under Toolbar Settings when available. Library Settings remain accessible even when the catalog is hidden. Multisite links require an active network host and matching permissions.
- Choose a published block navigation menu even when no template uses it. Links, Home links and submenus become native toolbar entries. Search, logos, page lists and arbitrary blocks are not rendered; diagnostics explain skipped content. Manage navigation with the native Site Editor where available. Create an independent empty menu directly in settings; no header or template assignment is changed. Very large or excessively nested sources are stopped with a diagnostic. In Multisite, an incomplete protection graph temporarily prevents site administrators from editing navigation objects on the shared source website; a super administrator can simplify or correct the source.
- Show or hide individual detected tools while retaining the main switch and WordPress permission checks. Existing support remains available.
- Export portable preferences as JSON, preview an import and choose a destination menu. Website/menu IDs and assistant grants are not transferred. Concurrent changes trigger a comparison that preserves your inputs.
- Optional native command-palette shortcuts open settings, menu editing and authorized upload/system pages. Optional read-only deckerweb Abilities diagnostics require WordPress 6.9 or newer and explicit activation. They expose status and reasons, not menu contents, and cannot install or change anything.
- Choose from eight original local SVG icons. Keep text, combine icon and text, or show an icon with an accessible label. Available for the shared menu parent or a menu with exactly one root entry.

## Installation and first steps

Requires WordPress 6.7+ and PHP 8.2+. Install the released ZIP via Plugins → Add New → Upload Plugin. Open Settings → Toolbar Additions. For Multisite network activation, use Network Admin → Settings → Toolbar Additions. Site-only activation uses the active site’s settings page and still requires a super administrator for network settings. The optional catalog installer needs PHP ZipArchive. Review custom 3.x snippets before a major upgrade.

## Main features

### Your WordPress menu

Select a source site and menu independently of your theme. Keep root entries separate or group them under the menu’s name. A custom label is optional.

### Position, visibility and depth

Choose first/last, before/after a reference item or the right side. Show the menu on the frontend, in WP-Admin or both. Choose one to ten child levels, or all. Missing references fall back to the end.

### Upload shortcuts

Plugins and Themes appear consecutively in the website toolbar menu, including Multisite. Additions under New remain last and have independent switches: Plugins on, Themes off. Both ZIP admin submenu links default to on. Upload links use available shared uploader pages or dedicated local pages with drag-and-drop and bounded metadata previews; WordPress performs installation.

### Multisite administration

Use one network-wide menu source with optional viewing by website administrators. Shared menus remain editable only by super administrators. Destination permissions still apply; website expansion is bounded.

### Shared components

Library 1.3.0 offers curated plugins with prerequisite/hash checks and optional online catalog updates. Updater 2.4.0 uses normal WordPress updates. Assets are local; no telemetry is collected.

### Menu preview and diagnostics

Inspect the menu structure with the selected depth and grouping without saving. A compact overview explains visibility, positioning and active uploader providers. Missing sources and page-specific missing toolbar anchors are explained.

### Admin Tools

Active DevKit Pro, WP Debug Toolkit and WP Admin Cleaner appear in a compact group below the website toolbar entry. Verified module and settings links are available to administrators and super administrators only. Plugin access restrictions remain respected. Keep the group below the website entry or place it on the right with one of three original icons. Its label is customizable. WP Debug Toolkit opens its installed Debug Viewer first, using the configured slug; plugin settings remain directly available. Site Essentials 1.1.0 or newer adds settings, PHP memory/system information, upload limits and website checks to this group; links are shown only while it is active and the destination is available. Network settings additionally require network activation and matching permissions.

### Library shortcuts

The deckerweb catalog appears under New → Install Plugin, below Upload plugin ZIP, and under Toolbar Settings when available. Library Settings remain accessible even when the catalog is hidden. Multisite links require an active network host and matching permissions.

### Saved block navigation

Choose a published block navigation menu even when no template uses it. Links, Home links and submenus become native toolbar entries. Search, logos, page lists and arbitrary blocks are not rendered; diagnostics explain skipped content. Manage navigation with the native Site Editor where available. Create an independent empty menu directly in settings; no header or template assignment is changed. Very large or excessively nested sources are stopped with a diagnostic. In Multisite, an incomplete protection graph temporarily prevents site administrators from editing navigation objects on the shared source website; a super administrator can simplify or correct the source.

### Individual integration controls

Show or hide individual detected tools while retaining the main switch and WordPress permission checks. Existing support remains available.

### Settings transfer and conflict protection

Export portable preferences as JSON, preview an import and choose a destination menu. Website/menu IDs and assistant grants are not transferred. Concurrent changes trigger a comparison that preserves your inputs.

### Command palette and optional assistance

Optional native command-palette shortcuts open settings, menu editing and authorized upload/system pages. Optional read-only deckerweb Abilities diagnostics require WordPress 6.9 or newer and explicit activation. They expose status and reasons, not menu contents, and cannot install or change anything.

### Your toolbar icon

Choose from eight original local SVG icons. Keep text, combine icon and text, or show an icon with an accessible label. Available for the shared menu parent or a menu with exactly one root entry.

## FAQ

### Is Multisite required?

No. Single WordPress sites and Multisite networks have both been supported since the first release in 2012. On a single site, you can use the configurable toolbar menu, plugin/theme ZIP uploaders, menu preview and settings. Multisite adds network administration and shared-menu features.

### How do I select my toolbar menu?

Create a normal navigation menu and select its source site and menu in the settings. Network activation defaults to the main website; site-only activation defaults to the active website. Activate the plugin on the source website or across the network so that shared-menu protection can run. The legacy mstba_menu location remains a fallback.

### Can I change position and visibility?

Yes: first, last, before or after a selected toolbar item, or on the right. Choose frontend, admin or both, and the permitted audience. If an anchor is missing, the menu falls back to the end.

### Can ordinary site admins edit a shared menu?

The toolbar audience and permission to edit its source menu are separate. Shared Multisite source menus are protected against unauthorized admin, REST and Customizer changes.

### Which upload shortcuts are enabled by default?

Both Plugin ZIP and Theme ZIP admin submenu links are enabled. The previous hidden Theme submenu default transitions once; the next save records the transition and later explicit disabled choices remain effective. Under New, Plugins remain enabled and Themes disabled. Each addition has its own switch. Themes follows Plugins directly in the website toolbar menu, including Multisite.

### How do plugin updates work?

The bundled deckerweb Updater 2.4.0 checks this fixed public repository and caches release metadata. WordPress controls individual, bulk and automatic updates. The plugin does not enable automatic updates. Packages must match the offered version, plugin identity and platform requirements before replacing the installed copy.

### What happens when I deactivate or uninstall?

Deactivation keeps all settings and WordPress menus. Uninstall clears this plugin’s update cache. Toolbar settings are retained unless the deletion option is enabled for that site or network. On physical removal every network’s own choice is respected. Shared Library cleanup runs only after its last installed host is removed, including inactive hosts; its own deletion option is separate. Installed plugins, navigation menus and foreign content remain untouched.

[FAQ by topic](https://github.com/deckerweb/multisite-toolbar-additions/wiki/FAQ-English)

## Screenshots

![Toolbar-style menu preview and effective settings on a single WordPress site.](assets/screenshots/preview-en.png)

Toolbar-style menu preview and effective settings on a single WordPress site.

![Select saved block navigation or create an independent menu without changing the website header.](assets/screenshots/navigation-en.png)

Select saved block navigation or create an independent menu without changing the website header.

![Choose one of eight original icons and combine it with the toolbar entry label.](assets/screenshots/icons-en.png)

Choose one of eight original icons and combine it with the toolbar entry label.

![Export preferences or review a JSON import before applying changes.](assets/screenshots/transfer-en.png)

Export preferences or review a JSON import before applying changes.

![Upload a plugin ZIP with clear selection, review and installation steps.](assets/screenshots/uploader-en.png)

Upload a plugin ZIP with clear selection, review and installation steps.

## Changelog


### 4.3.0 · 2026-12-07

- **New:** Site Essentials shortcuts in Admin Tools open settings, PHP memory and system information, upload limits and website checks. Eligible network administrators can also open its network settings.
- **New:** Saved block navigation can be selected as a toolbar source without being placed in a website template.
- **New:** Choose which individual plugin integrations appear in the toolbar.
- **New:** Export portable settings as JSON and review an import before applying it.
- **New:** Optional shortcuts in the native WordPress command palette.
- **New:** Optional read-only assistant diagnostics through deckerweb Abilities, disabled by default.
- **New:** Create independent block navigation directly in toolbar settings without changing a header or template.
- **New:** Eight original SVG icons and text, icon-and-text or icon-only display for a shared toolbar entry or a single menu root.
- **Improved:** Plugin information links lead to the appropriate English or German product website.
- **Improved:** The network New menu uses WordPress 7.2’s native SVG plus icon while retaining its fallback on older WordPress versions.
- **Improved:** Visibility diagnostics explain skipped menu entries and personal toolbar preferences.
- **Improved:** Destination hints distinguish WP-Admin from Network Admin links.
- **Improved:** Clearer menu-source and legacy-assignment labels; consistent WP-Admin terminology.
- **Improved:** The Plugins screen offers native plugin details and localized newsletter links.
- **Improved:** The admin footer links to the repository and localized newsletter.
- **Improved:** Block-navigation parsing reuses request-local results and enforces cumulative byte, reference and traversal limits. Incomplete graphs never expand edit permissions.
- **Fixed:** The deckerweb Plugin Catalog appears beneath Upload plugin ZIP in New → Install Plugin and respects the Plugin addition’s visibility setting.
- **Fixed:** Grouped toolbar menus and Admin Tools can be reached by keyboard and opened with Enter.
- **Fixed:** Concurrent settings changes are detected before saving, including first-time site and network setup. A comparison preserves your inputs.
- **Fixed:** Preserve the previous shared toolbar-menu assignment when a site administrator saves other menu locations.
- **Fixed:** Enforce the portable-field allowlist again when applying an import, separately from complete settings-conflict review.
- **Fixed:** Distinguish database read failures from missing settings and stop before writing.

### 4.2.2 · 2026-11-08

- **Fixed:** Update deckerweb Library to 1.3.0 and Updater to 2.4.0, with catalog-independent updates, bounded downloads and stricter package checks.

### 4.2.1 · 2026-10-22

- **Fixed:** Updater 2.2.1 keeps this plugin’s update handling independent of older updater copies loaded by other plugins and clears its own versioned metadata caches on uninstall.

### 4.2.0 · 2026-10-21

- **New:** A compact Admin Tools group links active DevKit Pro, WP Debug Toolkit and WP Admin Cleaner, with verified module/tab destinations and administrator-only access. Position, label and right-hand icon are configurable.
- **New:** Open the deckerweb plugin catalog from New and from Toolbar Settings; shared Library settings are linked when available. Hidden catalogs and account permissions remain respected.
- **Improved:** Library 1.1.0 and Updater 2.2.0 provide shared catalog controls, verified catalog-based updates and clearer guidance when Git Updater is active. Online catalog access remains optional and initially off.
- **Improved:** Updated local artwork and clearer, localized administration documentation. WordPress 6.7 and PHP 8.2 requirements are unchanged.
- **Fixed:** Documentation and changelog dialogs remain hidden when closed despite conflicting admin styles; closing also works without the document controller.
- **Fixed:** Settings and preview requests validate incoming values at their boundaries; generated preview and document markup is restricted at output. Existing toolbar settings and WordPress menus are retained.

### 4.1.0 · 2026-10-07

- **New:** Dedicated plugin and theme ZIP upload pages include drag-and-drop, package previews and explicit installation confirmation. Available shared uploaders are reused without duplicate pages.
- **New:** Preview menu structure, grouping and child levels without saving; see effective settings, active uploaders and explanations for missing menu sources or toolbar reference items.
- **Improved:** A sticky save bar keeps saving accessible and warns before discarding unsaved changes. The group-label field is larger.
- **Improved:** Both ZIP admin submenu links are enabled by default; the previous hidden Theme submenu default transitions once. Later explicit choices remain respected. The separate Theme addition under New remains off by default.
- **Improved:** Plugins and Themes appear consecutively in the website toolbar menu, including Multisite. Site-only activation is supported with super-administrator-managed network settings.
- **Improved:** Update shared components to Library 0.6.0 and Updater 2.1.0, with informal/formal German host translations and readable local release history.
- **Fixed:** Recognize plugin/theme ZIP type mismatches and link to the correct uploader. New theme packages preview correctly before their first installation.
- **Fixed:** Validate candidate identity, version and requirements in bulk updates; require authenticated POST requests when saving settings.
- **Fixed:** Keep toolbar features available when an embedded component is incomplete; safely ignore malformed integration entries and preserve last-position ordering after late toolbar additions.
- **Fixed:** Refresh local CSS and JavaScript when package contents change, including same-version replacements.
- **Misc:** Deactivation preserves data. Uninstall clears own update caches; deleting toolbar settings remains optional and off by default. WordPress menus and other plugin data are retained.
- **Misc:** Clarify support for single WordPress sites and Multisite networks throughout the documentation.

### 4.0.0 · 2026-10-01

- **New:** Configure the source menu, audience, frontend/admin visibility, position, grouping and child levels.
- **New:** Plugin and Theme shortcuts have separate switches; Plugins are enabled and Themes disabled by default.
- **New:** Upload theme ZIPs through a dedicated page using the WordPress installer, including network installation.
- **New:** The bundled deckerweb Library 0.2.0 offers approved plugins with package and dependency checks.
- **Improved:** Menu data is reused per request; additional website shortcuts are limited for large networks.
- **Improved:** Plugin and Theme entries appear last under New; an empty group label follows the WordPress menu name.
- **Improved:** Local documentation, update artwork and a shared footer are available in English and German.
- **Fixed:** Shared menus are protected from unauthorized classic, REST and Customizer changes; menu output and settings are validated.
- **Fixed:** Cached WordPress update offers retain the plugin’s own icons.
- **Misc:** Requires WordPress 6.7 and PHP 8.2. German informal and formal language resources are included.

### 3.1.0 · 2025-04-03

- **New:** The toolbar remains available in the fullscreen block editor.
- **New:** Git Updater and DevKit Pro shortcuts are supported; Git Updater can install and update this plugin.
- **Improved:** German language resources include native PHP translation catalogs.

[Full history](docs/CHANGELOG.md)

## Project

David Decker has developed and maintained this plugin since 2012. The QuickNav family shortens everyday WordPress administration. Its established name is retained.

## Support and security

[Issues](https://github.com/deckerweb/multisite-toolbar-additions/issues) · [Discussions](https://github.com/deckerweb/multisite-toolbar-additions/discussions) · [Security reporting](SECURITY.md)

[Ko-fi](https://ko-fi.com/deckerweb) · [Buy Me a Coffee](https://buymeacoffee.com/daveshine) · [PayPal](https://paypal.me/deckerweb)

## License and credits

© 2012–2026 David Decker – DECKERWEB. [GPL v2 or later](LICENSE).

Library and Updater: David Decker, GPL-2.0-or-later. Footer and release history are based on public deckerweb reference plugins. Launch Rail artwork: David Decker, GPL-2.0-or-later; Manrope, SIL OFL 1.1. Sources and component versions: [Shared components](docs/LIBRARIES.md).

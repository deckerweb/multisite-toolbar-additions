# Guide

[English](English.md) · [Deutsch](Deutsch.md) · [FAQ by topic](FAQ-English.md) · [Home](Home.md)

**For single WordPress sites and Multisite networks. Both have been supported since 2012.**

Put your WordPress menu in the toolbar, alongside practical administration shortcuts. Part of the QuickNav family.

I created Multisite Toolbar Additions in 2012 for my own needs. Since then, it has been part of every personal and client WordPress installation I manage, and it remains one of my favorite everyday helper plugins.

**Release preparation:** Version 4.3.0 is prepared for approval. The latest published release remains [4.2.2](https://github.com/deckerweb/multisite-toolbar-additions/releases/tag/v4.2.2). The 4.3.0 download will follow after release approval. Compatibility checks include WordPress 7.2 RC5; this does not certify the forthcoming final Core release.

![Settings on a single WordPress site: toolbar menu, visibility, position and depth.](https://github.com/deckerweb/multisite-toolbar-additions/raw/master/assets/screenshots/settings-en.png)

Settings on a single WordPress site: toolbar menu, visibility, position and depth.

## Installation and first steps

Requires WordPress 6.7+ and PHP 8.2+. Install the released ZIP via Plugins → Add New → Upload Plugin. Open Settings → Toolbar Additions. For Multisite network activation, use Network Admin → Settings → Toolbar Additions. Site-only activation uses the active site’s settings page and still requires a super administrator for network settings. The optional catalog installer needs PHP ZipArchive. Review custom 3.x snippets before a major upgrade.

## Your WordPress menu

Select a source site and menu independently of your theme. Keep root entries separate or group them under the menu’s name. A custom label is optional.

## Position, visibility and depth

Choose first/last, before/after a reference item or the right side. Show the menu on the frontend, in WP-Admin or both. Choose one to ten child levels, or all. Missing references fall back to the end.

## Upload shortcuts

Plugins and Themes appear consecutively in the website toolbar menu, including Multisite. Additions under New remain last and have independent switches: Plugins on, Themes off. Both ZIP admin submenu links default to on. Upload links use available shared uploader pages or dedicated local pages with drag-and-drop and bounded metadata previews; WordPress performs installation.

![Upload a plugin ZIP with clear selection, review and installation steps.](https://github.com/deckerweb/multisite-toolbar-additions/raw/master/assets/screenshots/uploader-en.png)

Upload a plugin ZIP with clear selection, review and installation steps.

## Multisite administration

Use one network-wide menu source with optional viewing by website administrators. Shared menus remain editable only by super administrators. Destination permissions still apply; website expansion is bounded.

## Shared components

Library 1.3.0 offers curated plugins with prerequisite/hash checks and optional online catalog updates. Updater 2.4.0 uses normal WordPress updates. Assets are local; no telemetry is collected.

## Menu preview and diagnostics

Inspect the menu structure with the selected depth and grouping without saving. A compact overview explains visibility, positioning and active uploader providers. Missing sources and page-specific missing toolbar anchors are explained.

![Toolbar-style menu preview and effective settings on a single WordPress site.](https://github.com/deckerweb/multisite-toolbar-additions/raw/master/assets/screenshots/preview-en.png)

Toolbar-style menu preview and effective settings on a single WordPress site.

## Admin Tools

Active DevKit Pro, WP Debug Toolkit and WP Admin Cleaner appear in a compact group below the website toolbar entry. Verified module and settings links are available to administrators and super administrators only. Plugin access restrictions remain respected. Keep the group below the website entry or place it on the right with one of three original icons. Its label is customizable. WP Debug Toolkit opens its installed Debug Viewer first, using the configured slug; plugin settings remain directly available. Site Essentials 1.1.0 or newer adds settings, PHP memory/system information, upload limits and website checks to this group; links are shown only while it is active and the destination is available. Network settings additionally require network activation and matching permissions.

## Library shortcuts

The deckerweb catalog appears under New → Install Plugin, below Upload plugin ZIP, and under Toolbar Settings when available. Library Settings remain accessible even when the catalog is hidden. Multisite links require an active network host and matching permissions.

## Saved block navigation

Choose a published block navigation menu even when no template uses it. Links, Home links and submenus become native toolbar entries. Search, logos, page lists and arbitrary blocks are not rendered; diagnostics explain skipped content. Manage navigation with the native Site Editor where available. Create an independent empty menu directly in settings; no header or template assignment is changed. Very large or excessively nested sources are stopped with a diagnostic. In Multisite, an incomplete protection graph temporarily prevents site administrators from editing navigation objects on the shared source website; a super administrator can simplify or correct the source.

![Select saved block navigation or create an independent menu without changing the website header.](https://github.com/deckerweb/multisite-toolbar-additions/raw/master/assets/screenshots/navigation-en.png)

Select saved block navigation or create an independent menu without changing the website header.

## Individual integration controls

Show or hide individual detected tools while retaining the main switch and WordPress permission checks. Existing support remains available.

## Settings transfer and conflict protection

Export portable preferences as JSON, preview an import and choose a destination menu. Website/menu IDs and assistant grants are not transferred. Concurrent changes trigger a comparison that preserves your inputs.

![Export preferences or review a JSON import before applying changes.](https://github.com/deckerweb/multisite-toolbar-additions/raw/master/assets/screenshots/transfer-en.png)

Export preferences or review a JSON import before applying changes.

## Command palette and optional assistance

Optional native command-palette shortcuts open settings, menu editing and authorized upload/system pages. Optional read-only deckerweb Abilities diagnostics require WordPress 6.9 or newer and explicit activation. They expose status and reasons, not menu contents, and cannot install or change anything.

## Your toolbar icon

Choose from eight original local SVG icons. Keep text, combine icon and text, or show an icon with an accessible label. Available for the shared menu parent or a menu with exactly one root entry.

![Choose one of eight original icons and combine it with the toolbar entry label.](https://github.com/deckerweb/multisite-toolbar-additions/raw/master/assets/screenshots/icons-en.png)

Choose one of eight original icons and combine it with the toolbar entry label.

## Data and permissions

Deactivation keeps all settings and WordPress menus. Uninstall clears this plugin’s update cache. Toolbar settings are retained unless the deletion option is enabled for that site or network. On physical removal every network’s own choice is respected. Shared Library cleanup runs only after its last installed host is removed, including inactive hosts; its own deletion option is separate. Installed plugins, navigation menus and foreign content remain untouched.

The toolbar audience and permission to edit its source menu are separate. Shared Multisite source menus are protected against unauthorized admin, REST and Customizer changes.

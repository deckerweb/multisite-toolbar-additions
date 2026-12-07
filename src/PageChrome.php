<?php
/**
 * Multisite Toolbar Additions.
 * Copyright © 2012–2026 David Decker – DECKERWEB.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
namespace Deckerweb\MultisiteToolbar;

defined( 'ABSPATH' ) || exit;

/** Provide localized branding, navigation and local settings documentation. */
final class PageChrome {
	/** Return the newsletter destination for the loaded admin language. @return string */
	public static function newsletter_url(): string {
		$language = 1 === preg_match( '/^de(?:_|$)/i', determine_locale() ) ? 'de' : 'en';
		return add_query_arg( [ 'source' => 'multisite-toolbar-additions', 'platform' => 'website', 'lang' => $language ], 'https://deckerwebplugins.com/' . $language . '/newsletter/' );
	}

	/**
	 * Replace this plugin's website metadata with the native details dialog and newsletter.
	 * @param string[] $links Existing metadata links.
	 * @param string $file Plugin basename.
	 * @return string[] Updated metadata links.
	 */
	public static function plugin_metadata_links( array $links, string $file ): array {
		if ( plugin_basename( MSTBA_PLUGIN_FILE ) !== $file ) { return $links; }
		if ( current_user_can( 'install_plugins' ) ) {
			add_thickbox();
			$url = add_query_arg( [ 'tab' => 'plugin-information', 'plugin' => 'multisite-toolbar-additions', 'TB_iframe' => 'true', 'width' => 600, 'height' => 550 ], network_admin_url( 'plugin-install.php' ) );
			$details = '<a class="thickbox open-plugin-details-modal" data-title="Multisite Toolbar Additions" href="' . esc_url( $url ) . '">' . esc_html__( 'View details', 'multisite-toolbar-additions' ) . '</a>';
			$replaced = false;
			foreach ( $links as $key => $link ) {
				if ( str_contains( $link, 'open-plugin-details-modal' ) || str_contains( $link, 'deckerwebplugins.com/en/plugins/multisite-toolbar-additions/' ) ) {
					if ( ! $replaced ) { $links[ $key ] = $details; $replaced = true; } else { unset( $links[ $key ] ); }
				}
			}
			if ( ! $replaced ) { $links[] = $details; }
		}
		$newsletter = esc_url( self::newsletter_url() );
		foreach ( $links as $link ) { if ( str_contains( $link, $newsletter ) ) { return $links; } }
		$links[] = '<a href="' . $newsletter . '">' . esc_html__( 'Newsletter', 'multisite-toolbar-additions' ) . '</a>';
		return $links;
	}

	/**
	 * Version local presentation files by content, including unpublished same-version test packages.
	 * @param string $file Fixed asset basename supplied by this plugin.
	 * @return string
	 */
	public static function asset_version( string $file ): string {
		static $versions = [];
		if ( ! preg_match( '/^[a-z0-9-]+\.(?:css|js)$/D', $file ) ) { return MSTBA_PLUGIN_VERSION; }
		if ( ! isset( $versions[ $file ] ) ) {
			$path = MSTBA_PLUGIN_DIR . 'assets/' . $file;
			$hash = is_file( $path ) && is_readable( $path ) ? hash_file( 'sha256', $path ) : false;
			$versions[ $file ] = MSTBA_PLUGIN_VERSION . ( $hash ? '-' . substr( $hash, 0, 12 ) : '' );
		}
		return $versions[ $file ];
	}

	/**
	 * Print the localized settings identity and in-page section navigation.
	 *
	 * @param string $section Optional translated context label; empty uses toolbar settings.
	 * @param bool $navigation Whether settings-section anchors are appropriate on this page.
	 * @return void
	 */
	public static function header( string $section = '', bool $navigation = true ): void {
		echo '<header class="mstba-header"><picture class="mstba-brand-icon"><source type="image/svg+xml" srcset="' . esc_url( plugins_url( 'assets/brand/icon.svg', MSTBA_PLUGIN_FILE ) ) . '"><img src="' . esc_url( plugins_url( 'assets/brand/icon-128x128.png', MSTBA_PLUGIN_FILE ) ) . '" width="72" height="72" alt=""></picture><div><p class="mstba-eyebrow">DECKERWEB · ' . ( '' === $section ? esc_html__( 'Toolbar settings', 'multisite-toolbar-additions' ) : esc_html( $section ) ) . '</p><h1>Multisite Toolbar Additions</h1><p>' . esc_html__( 'Many sites. One move.', 'multisite-toolbar-additions' ) . '</p></div></header><hr class="wp-header-end">';
		if ( $navigation ) { echo '<nav class="mstba-nav" aria-label="' . esc_attr__( 'Settings sections', 'multisite-toolbar-additions' ) . '"><a href="#mstba-menu-panel">' . esc_html__( 'Your toolbar menu', 'multisite-toolbar-additions' ) . '</a><a href="#mstba-shortcuts-panel">' . esc_html__( 'Useful shortcuts', 'multisite-toolbar-additions' ) . '</a></nav>'; }
	}
	/**
	 * Print local documentation and recent release history in accessible dialogs.
	 *
	 * @return void No value; output or hooks are updated as described.
	 */
	public static function footer(): void {
		if ( ! class_exists( '\Deckerweb\AdminFooter\V1\StructuredFooterWithLinks' ) ) { require_once MSTBA_PLUGIN_DIR . 'includes/deckerweb-admin-footer-v1.php'; }
		require_once MSTBA_PLUGIN_DIR . 'includes/deckerweb-changelog-v1.php';
		$repo = 'https://github.com/deckerweb/multisite-toolbar-additions';
		$language = 1 === preg_match( '/^de(?:_|$)/i', determine_locale() ) ? 'de' : 'en';
		$german = in_array( determine_locale(), [ 'de_DE', 'de_DE_formal' ], true );
		$file = 'de_DE_formal' === determine_locale() ? 'readme-de-formal.txt' : ( $german ? 'readme-de.txt' : 'readme.txt' );
		$path = MSTBA_PLUGIN_DIR . $file;
		$text = is_readable( $path ) ? file_get_contents( $path ) : '';
		$text = is_string( $text ) ? $text : '';
		$changelog_file = $german ? 'docs/changelog-de.txt' : 'docs/changelog.txt';
		$changelog_path = MSTBA_PLUGIN_DIR . $changelog_file;
		$full_changes = is_readable( $changelog_path ) ? file_get_contents( $changelog_path ) : '';
		$changes = preg_match( '/^== Changelog ==\s*\R(.*?)(?=^== [^\r\n]+ ==\s*$|\z)/ms', $text, $match ) ? trim( $match[1] ) : '';
		if ( is_string( $full_changes ) && $full_changes !== '' ) { $changes = trim( $full_changes ); }
		$guide = $german ? 'Deutsch' : 'English';
		\Deckerweb\AdminFooter\V1\StructuredFooterWithLinks::render( [
			'id' => 'mstba', 'name' => 'Multisite Toolbar Additions', 'version' => MSTBA_PLUGIN_VERSION,
			'version_label' => __( 'Version', 'multisite-toolbar-additions' ), 'about' => __( 'Plugin information', 'multisite-toolbar-additions' ),
			'slogan' => __( 'Many sites. One move.', 'multisite-toolbar-additions' ), 'copyright' => '© 2012–2026',
			'repository' => 'https://deckerwebplugins.com/' . $language . '/plugins/multisite-toolbar-additions/', 'author_url' => 'https://deckerwebplugins.com/' . $language . '/', 'website' => __( 'Plugin website', 'multisite-toolbar-additions' ), 'close' => __( 'Close', 'multisite-toolbar-additions' ),
			'links' => [
				[ 'url' => $repo, 'label' => __( 'GitHub repository', 'multisite-toolbar-additions' ) ],
				[ 'url' => self::newsletter_url(), 'label' => __( 'Newsletter', 'multisite-toolbar-additions' ) ],
			],
			'documents' => [
				'changelog' => [ 'label' => __( 'Changelog', 'multisite-toolbar-additions' ), 'url' => $repo . '/wiki/Changelog-' . ( $guide === 'Deutsch' ? 'Deutsch' : 'English' ), 'text' => $changes ],
				'documentation' => [ 'label' => __( 'Documentation', 'multisite-toolbar-additions' ), 'url' => $repo . '/wiki/' . $guide, 'text' => $text ],
			],
		] );
	}
}

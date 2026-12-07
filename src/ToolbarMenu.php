<?php
/**
 * Multisite Toolbar Additions.
 * Copyright © 2012–2026 David Decker – DECKERWEB.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
namespace Deckerweb\MultisiteToolbar;

defined( 'ABSPATH' ) || exit;

/** Render a source WordPress menu with configurable position, context and depth. */
final class ToolbarMenu {
	private $settings;
	private $menus;
	private $roots = [];
	/**
	 * Store the services used by this instance without persistent writes.
	 *
	 * @param Settings $settings Current site/network setting service.
	 * @param MenuRepository $menus Request-local source menu repository.
	 * @return void No value; output or hooks are updated as described.
	 */
	public function __construct( Settings $settings, MenuRepository $menus ) { $this->settings = $settings; $this->menus = $menus; }

	/**
	 * Register toolbar rendering, late positioning and conditional styles.
	 *
	 * @return void No value; output or hooks are updated as described.
	 */
	public function register() {
		add_action( 'admin_bar_menu', [ $this, 'render' ], 9999 );
		add_action( 'wp_before_admin_bar_render', [ $this, 'position' ], PHP_INT_MAX );
		add_action( 'wp_enqueue_scripts', [ $this, 'assets' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'assets' ] );
	}
	/**
	 * Enqueue toolbar styles only for an eligible visible menu.
	 *
	 * @return void No value; output or hooks are updated as described.
	 */
	public function assets() {
		if ( $this->visible() ) { wp_enqueue_style( 'mstba-toolbar', plugins_url( 'assets/toolbar.css', MSTBA_PLUGIN_FILE ), [ 'admin-bar' ], PageChrome::asset_version('toolbar.css') ); }
	}

	/**
	 * Check toolbar visibility, context, personal preference and audience rights.
	 *
	 * @return bool Result described above; unrelated hook values remain unchanged.
	 */
	public function visible() {
		if ( ! $this->settings->get( 'enabled' ) || ! is_user_logged_in() || ! is_admin_bar_showing() ) { return false; }
		$context = $this->settings->get( 'context' );
		if ( ( 'admin' === $context && ! is_admin() ) || ( 'frontend' === $context && is_admin() ) ) { return false; }
		if ( is_multisite() && 'administrators' === $this->settings->get( 'audience' ) ) { return is_super_admin(); }
		return current_user_can( 'manage_options' ) || ( is_multisite() && is_super_admin() );
	}

	/**
	 * Traverse menu levels iteratively, skipping cycles and orphaned entries.
	 *
	 * @param array $items Source menu item objects in their original order.
	 * @param int $child_depth Child-level limit; zero includes all reachable levels.
	 * @return array Result described above; unrelated hook values remain unchanged.
	 */
	public static function tree( array $items, $child_depth ) {
		$children = [];
		foreach ( $items as $item ) {
			if ( ! is_object( $item ) || empty( $item->ID ) ) { continue; }
			$children[ absint( $item->menu_item_parent ?? 0 ) ][] = $item;
		}
		$queue = [];
		foreach ( $children[0] ?? [] as $item ) { $queue[] = [ $item, 0 ]; }
		$out = []; $seen = [];
		for ( $i = 0; $i < count( $queue ); ++$i ) {
			[ $item, $depth ] = $queue[ $i ];
			$id = absint( $item->ID );
			if ( isset( $seen[ $id ] ) ) { continue; }
			$seen[ $id ] = true;
			$out[] = [ $item, $depth ];
			if ( 0 === (int) $child_depth || $depth < $child_depth ) {
				foreach ( $children[ $id ] ?? [] as $child ) { $queue[] = [ $child, $depth + 1 ]; }
			}
		}
		return $out;
	}

	/**
	 * Add escaped menu nodes without changing destination permissions.
	 *
	 * @param \WP_Admin_Bar $bar Toolbar instance receiving public nodes.
	 * @return void No value; output or hooks are updated as described.
	 */
	public function render( $bar ) {
		$this->roots = [];
		if ( ! $this->visible() ) { return; }
		$items = self::tree( $this->menus->items(), (int) $this->settings->get( 'child_depth' ) );
		if ( ! $items ) { return; }
		$grouped = 'grouped' === $this->settings->get( 'layout' );
		$right = 'right' === $this->settings->get( 'position' );
		$decorate = in_array($this->settings->get('menu_display'),['both','icon'],true) && ToolbarIcon::eligible($grouped,$items);
		$mode = $decorate ? $this->settings->get('menu_display') : 'text';
		$icon = (string)$this->settings->get('menu_icon');
		$icon_class = $decorate ? ' mstba-with-main-icon'.('icon'===$mode?' mstba-main-icon-only':'') : '';
		if ( $grouped ) {
			// Use a native anchor toggle so Core also synchronizes aria-expanded on keyboard interaction.
			$bar->add_node( [ 'id' => 'mstba-menu', 'parent' => $right ? 'top-secondary' : false, 'href' => '#', 'title' => $decorate ? wp_kses(ToolbarIcon::title((string)($this->settings->get('label') ?: $this->menus->name()),$mode,$icon),ToolbarIcon::tags()) : esc_html($this->settings->get('label') ?: $this->menus->name()), 'meta' => [ 'class' => 'mstba-menu mstba-root'.$icon_class, 'title'=>$decorate?wp_strip_all_tags((string)($this->settings->get('label') ?: $this->menus->name())):'', 'tabindex' => 0 ] ] );
			$this->roots[] = 'mstba-menu';
		}
		foreach ( $items as [ $item, $depth ] ) {
			$id = 'mstba_' . absint( $item->ID );
			$parent = $depth ? 'mstba_' . absint( $item->menu_item_parent ) : ( $grouped ? 'mstba-menu' : ( $right ? 'top-secondary' : false ) );
			$classes = array_filter( array_map( 'sanitize_html_class', (array) ( $item->classes ?? [] ) ) );
			$target = '_blank' === ( $item->target ?? '' ) ? '_blank' : '';
			$rel = preg_split( '/\s+/', (string) ( $item->xfn ?? '' ), -1, PREG_SPLIT_NO_EMPTY );
			$rel = array_map( 'sanitize_key', $rel );
			if ( $target ) { $rel = array_merge( $rel, [ 'noopener', 'noreferrer' ] ); }
			$bar->add_node( [
				'id' => $id, 'parent' => $parent, 'title' => (!$depth && !$grouped && $decorate) ? wp_kses(ToolbarIcon::title((string)$item->title,$mode,$icon),ToolbarIcon::tags()) : esc_html($item->title), 'href' => esc_url( $item->url ),
				'meta' => [ 'target' => $target, 'rel' => implode( ' ', array_unique( $rel ) ), 'title' => (!$depth && !$grouped && $decorate)?wp_strip_all_tags((string)$item->title).(!empty($item->attr_title)?' — '.wp_strip_all_tags((string)$item->attr_title):''):(string)($item->attr_title??''), 'class' => 'mstba ' . ( ! $depth && ! $grouped ? 'mstba-root'.$icon_class.' ' : '' ) . implode( ' ', $classes ) ],
			] );
			if ( ! $depth && ! $grouped ) { $this->roots[] = $id; }
		}
	}

	/**
	 * Reinsert public toolbar nodes around the configured available anchor.
	 *
	 * @return void No value; output or hooks are updated as described.
	 */
	public function position() {
		global $wp_admin_bar;
		if ( ! $this->roots || ! $wp_admin_bar ) { return; }
		$position = $this->settings->get( 'position' );
		if ( 'right' === $position ) { return; }
		$nodes = (array) $wp_admin_bar->get_nodes();
		$top = []; $custom = [];
		foreach ( $nodes as $id => $node ) {
			if ( in_array( $id, $this->roots, true ) ) { $custom[ $id ] = $node; }
			elseif ( empty( $node->parent ) && empty( $node->group ) ) { $top[ $id ] = $node; }
		}
		$ordered = []; $inserted = false;
		if ( 'first' === $position ) { $ordered = $custom; $inserted = true; }
		foreach ( $top as $id => $node ) {
			if ( $id === $this->settings->get( 'anchor' ) && 'before' === $position ) { $ordered += $custom; $inserted = true; }
			$ordered[ $id ] = $node;
			if ( $id === $this->settings->get( 'anchor' ) && 'after' === $position ) { $ordered += $custom; $inserted = true; }
		}
		if ( ! $inserted ) { $ordered += $custom; }
		foreach ( array_keys( $ordered ) as $id ) { $wp_admin_bar->remove_node( $id ); }
		foreach ( $ordered as $node ) { $wp_admin_bar->add_node( (array) $node ); }
	}
}

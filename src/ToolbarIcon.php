<?php
/**
 * Multisite Toolbar Additions.
 * Copyright © 2012–2026 David Decker – DECKERWEB.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
namespace Deckerweb\MultisiteToolbar;
defined( 'ABSPATH' ) || exit;
/** Original local vector icons and accessible titles for the custom menu's main item only. */
final class ToolbarIcon {
 /** Return the eight fixed original drawings; no uploaded or remote SVG is accepted. @return array Icon keys mapped to path data. */
 public static function paths(): array {
  return [
   'toolbox'=>'M8 7V4h8v3M3 8h18v12H3zM3 12h18M10 11h4v4h-4z',
   'compass'=>'M12 3a9 9 0 1 1 0 18 9 9 0 0 1 0-18zM16 8l-3 5-5 3 3-5zM12 1v2M12 21v2',
   'control'=>'M3 4h18v16H3zM6 8h5M15 8h3M6 12h2M12 12h6M6 16h8M18 16h0M9 6v4M10 10v4M16 14v4',
   'tree'=>'M4 3h7v4H4zM7 7v12M7 12h6M7 19h6M13 10h7v4h-7zM13 17h7v4h-7z',
   'rocket'=>'M9 15l-3-3C9 6 14 3 21 3c0 7-3 12-9 15zM7 9H3l-1 6 5-1M15 17l-1 5 6-1v-4M7 17l-3 3M5 16l-3 2M8 20l-2 2M15 7a2 2 0 1 1 0 4 2 2 0 0 1 0-4z',
   'bookmark'=>'M6 3h12v18l-6-4-6 4zM9 7h6M9 10h4',
   'network'=>'M9 2h6v5H9zM2 17h6v5H2zM16 17h6v5h-6zM12 7v5M5 17v-5h14v5M9 19h6',
   'star'=>'M12 2l3 6.5 7 .9-5.2 5 1.3 7-6.1-3.3L5.9 21l1.3-7L2 9.4l7-.9z',
  ];
 }
 /** Return translated labels for the allowlisted choices. @return array Icon labels. */
 public static function choices(): array {
  return ['toolbox'=>__('Toolbox','multisite-toolbar-additions'),'compass'=>__('Compass','multisite-toolbar-additions'),'control'=>__('Control center','multisite-toolbar-additions'),'tree'=>__('Menu tree','multisite-toolbar-additions'),'rocket'=>__('Rocket','multisite-toolbar-additions'),'bookmark'=>__('Bookmark','multisite-toolbar-additions'),'network'=>__('Network','multisite-toolbar-additions'),'star'=>__('Star','multisite-toolbar-additions')];
 }
 /** Return translated display modes. @return array Display labels. */
 public static function modes(): array { return ['text'=>__('Text','multisite-toolbar-additions'),'both'=>__('Icon and text','multisite-toolbar-additions'),'icon'=>__('Icon only','multisite-toolbar-additions')]; }
 /**
  * Check whether one unambiguous main toolbar item exists.
  * @param bool $grouped Whether MSTBA provides a shared parent item.
  * @param array $tree Validated reachable menu items with their depths.
  * @return bool Whether a main icon can be assigned.
  */
 public static function eligible(bool $grouped,array $tree): bool {
  if (!$tree) { return false; }
  if ($grouped) { return true; }
  $roots=0;foreach($tree as $entry){if(0===(int)$entry[1]){++$roots;}}
  return 1===$roots;
 }
 /**
  * Render a fixed decorative vector with the current text color.
  * @param string $key Selected allowlisted key; unknown values fall back to compass.
  * @return string Safe original SVG markup, without executable or remote content.
  */
 public static function svg(string $key): string {
  $paths=self::paths();return '<svg class="mstba-main-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="'.esc_attr($paths[$key]??$paths['compass']).'"/></svg>';
 }
 /** Return the limited HTML vocabulary accepted at toolbar and preview sinks. @return array Allowed tags and attributes. */
 public static function tags(): array {
  return ['span'=>['class'=>true],'svg'=>array_fill_keys(['class','xmlns','width','height','viewbox','fill','stroke','stroke-width','stroke-linecap','stroke-linejoin','aria-hidden','focusable'],true),'path'=>['d'=>true]];
 }
 /**
  * Keep the menu label accessible even when it is visually hidden.
  * @param string $label Plain menu title.
  * @param string $mode Text, both or icon; invalid values use text.
  * @param string $key Selected icon key.
  * @return string Escaped text or limited decorative SVG and label markup.
  */
 public static function title(string $label,string $mode,string $key): string {
  if (!in_array($mode,['both','icon'],true)) { return esc_html($label); }
  return self::svg($key).'<span class="'.('icon'===$mode?'screen-reader-text':'mstba-main-label').'">'.esc_html($label).'</span>';
 }
 /**
  * Render an accessible native radio group with a visual preview of every icon.
  * @param Settings $settings Current draft or saved values.
  * @return void
  */
 public static function picker(Settings $settings): void {
  echo '<fieldset class="mstba-icon-choices"><legend class="screen-reader-text">'.esc_html__('Toolbar icon','multisite-toolbar-additions').'</legend>';$first=true;
  foreach(self::choices()as $key=>$label){echo '<label class="mstba-icon-choice"><input '.($first?'id="mstba-menu_icon" ':'').'type="radio" name="mstba[menu_icon]" value="'.esc_attr($key).'" '.checked($settings->get('menu_icon'),$key,false).'><span>'.wp_kses(self::svg($key),self::tags()).'<span>'.esc_html($label).'</span></span></label>';$first=false;}
  echo '</fieldset>';
 }
}

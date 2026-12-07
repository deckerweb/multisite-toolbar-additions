<?php
/**
 * Multisite Toolbar Additions.
 * Copyright © 2012–2026 David Decker – DECKERWEB.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
namespace Deckerweb\MultisiteToolbar;
defined('ABSPATH')||exit;
/** One allowlist for individual detected-tool preferences and their admin overview. */
final class IntegrationControls {
 /** Return existing built-in tools and detected legacy destinations without loading plugins. @return array */
 public static function entries(): array {
  $rows=[
   'site-essentials'=>['Site Essentials',defined('SITE_ESSENTIALS_VERSION')&&version_compare(SITE_ESSENTIALS_VERSION,'1.1.0','>=')],
   'devkit'=>['DevKit Pro',defined('DPDEVKIT_URL')],
   'debug-toolkit'=>['WP Debug Toolkit',defined('DBTK_DEBUG_TOOLKIT_FILE')],
   'admin-cleaner'=>['WP Admin Cleaner',defined('DPLUGINS_AC_ADMIN_SLUG')],
  ];
  foreach(Integrations::destinations()as $link){if(is_array($link)&&is_string($link[0]??null)&&is_string($link[1]??null)){$rows[$link[0]]=[$link[1],true];}}
  return $rows;
 }
 /**
  * Render native enabled controls while retaining unknown stored exclusions.
  * @param Settings $settings Current or conflict-recovery settings.
  * @return void
  */
 public static function render(Settings $settings): void {
  echo '<section class="mstba-panel" id="mstba-integrations"><h2>'.esc_html__('Individual integrations','multisite-toolbar-additions').'</h2><p>'.esc_html__('Choose which detected tools may appear. The main integrations switch, target permissions and availability still apply.','multisite-toolbar-additions').'</p><table class="widefat striped"><thead><tr><th>'.esc_html__('Integration','multisite-toolbar-additions').'</th><th>'.esc_html__('Status','multisite-toolbar-additions').'</th><th>'.esc_html__('Show','multisite-toolbar-additions').'</th></tr></thead><tbody>';
  $disabled=(array)$settings->get('disabled_integrations');$rows=self::entries();
  foreach($disabled as $id){if(!isset($rows[$id])){$rows[$id]=[$id,false];}}
  foreach($rows as $id=>$row){
   echo '<tr><td>'.esc_html($row[0]).'</td><td>'.esc_html($row[1]?__('Detected','multisite-toolbar-additions'):__('Not detected','multisite-toolbar-additions')).'</td><td><input type="hidden" name="mstba[integration_choices]['.esc_attr($id).']" value="0"><label><input type="checkbox" name="mstba[integration_choices]['.esc_attr($id).']" value="1" '.checked(!in_array($id,$disabled,true),true,false).'> <span class="screen-reader-text">'.esc_html($row[0]).'</span></label></td></tr>';
  }
  echo '</tbody></table></section>';
 }
}

<?php
/**
 * Multisite Toolbar Additions.
 * Copyright © 2012–2026 David Decker – DECKERWEB.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
namespace Deckerweb\MultisiteToolbar;
defined('ABSPATH')||exit;
/** Add a few navigation commands only when WordPress already loads its own command palette. */
final class Commands {
 private Settings $settings;
 /** @param Settings $settings Current scope settings. @return void */
 public function __construct(Settings $settings){$this->settings=$settings;}
 /** Register late asset detection for administration only. @return void */
 public function register(): void {add_action('admin_enqueue_scripts',[$this,'enqueue'],100);add_action('enqueue_block_editor_assets',[$this,'enqueue'],100);}
 /**
  * Build capability-checked destinations without installing or changing anything.
  * @return array Command labels and local navigation URLs.
  */
 public function destinations(): array {
  if(!current_user_can(Settings::capability())){return [];}
  $source=$this->settings->source();$edit='block'===$this->settings->get('menu_type')?BlockNavigation::editor_url($source):get_admin_url($source,'nav-menus.php');$rows=[['settings',__('Configure toolbar','multisite-toolbar-additions'),Admin::url()]];
  if($edit&&MenuRepository::on_site($source,static fn()=>current_user_can('edit_theme_options'))){$rows[]=['menu',__('Edit toolbar source menu','multisite-toolbar-additions'),$edit];}
  foreach(['plugin','theme']as $type){if(Uploads::allowed($type)){$rows[]=[$type,'plugin'===$type?__('Upload plugin ZIP','multisite-toolbar-additions'):__('Upload theme ZIP','multisite-toolbar-additions'),Uploads::url($type)];}}
  if($this->settings->get('integrations')&&!in_array('site-essentials',(array)$this->settings->get('disabled_integrations'),true)&&defined('SITE_ESSENTIALS_VERSION')&&version_compare(SITE_ESSENTIALS_VERSION,'1.1.0','>=')&&current_user_can('manage_options')){$rows[]=['system',__('PHP Memory and System Information','multisite-toolbar-additions'),admin_url('tools.php?page=site-essentials-php#se-system-memory')];}
  return $rows;
 }
 /** Enqueue only a tiny adapter when the native palette is already enqueued. @return void */
 public function enqueue(): void {
  if(!$this->settings->get('commands')||!is_admin()||!wp_script_is('wp-commands','enqueued')){return;}
  $rows=$this->destinations();if(!$rows){return;}
  wp_enqueue_script('mstba-commands',plugins_url('assets/commands.js',MSTBA_PLUGIN_FILE),['wp-commands','wp-data'],PageChrome::asset_version('commands.js'),true);wp_localize_script('mstba-commands','mstbaCommands',$rows);
 }
}

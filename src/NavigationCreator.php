<?php
/**
 * Multisite Toolbar Additions.
 * Copyright © 2012–2026 David Decker – DECKERWEB.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
namespace Deckerweb\MultisiteToolbar;
defined( 'ABSPATH' ) || exit;
/** Create independent native navigation records without assigning templates or saving toolbar preferences. */
final class NavigationCreator {
 /** Provide a dedicated write nonce for the settings-screen control. @return array Local AJAX configuration. */
 public static function config(): array {
  return [ 'url' => admin_url('admin-ajax.php'), 'nonce' => wp_create_nonce('mstba_create_navigation'),
   'busy' => __('Creating navigation…','multisite-toolbar-additions'),
   'error' => __('The navigation could not be created. Your toolbar settings have not changed.','multisite-toolbar-additions'),
   'created' => __('Navigation created and selected in the menu list. Save your toolbar settings to use it. Header and templates remain unchanged.','multisite-toolbar-additions'),
   'edit' => __('Edit this block navigation','multisite-toolbar-additions'),
   'prefix' => __('Block navigation','multisite-toolbar-additions').': ',
  ];
 }
 /**
  * Create a published, empty native menu after checking both host and destination permissions.
  * @param int $source Destination website, restricted to the current network.
  * @param string $name Plain menu title requested by the administrator.
  * @return array|\WP_Error Created ID, title and native editor URL, or a safe error.
  */
 public static function create(int $source,string $name) {
  if (!get_current_user_id() || !current_user_can(Settings::capability())) { return new \WP_Error('mstba_create_denied',__('Access denied.','multisite-toolbar-additions')); }
  if (is_multisite()) {
   $site=get_site($source);
   if (!$site || (int)$site->network_id!==get_current_network_id() || $site->deleted || $site->archived || $site->spam) { return new \WP_Error('mstba_create_source',__('Choose an active website in this network.','multisite-toolbar-additions')); }
  } elseif ($source!==get_current_blog_id()) { return new \WP_Error('mstba_create_source',__('Access denied.','multisite-toolbar-additions')); }
  $name=trim(sanitize_text_field($name));
  if (''===$name || !preg_match('/^.{1,100}$/us',$name)) { return new \WP_Error('mstba_create_name',__('Enter a navigation name of at most 100 characters.','multisite-toolbar-additions')); }
  return MenuRepository::on_site($source,static function()use($name){
   $type=get_post_type_object('wp_navigation');
   if (!$type || !current_user_can('edit_theme_options') || !current_user_can($type->cap->create_posts) || !current_user_can($type->cap->publish_posts)) { return new \WP_Error('mstba_create_denied',__('Access denied.','multisite-toolbar-additions')); }
   if (!BlockNavigation::editor_url(get_current_blog_id())) { return new \WP_Error('mstba_create_editor',__('The source theme does not provide the native navigation editor.','multisite-toolbar-additions')); }
   $id=wp_insert_post(wp_slash(['post_type'=>'wp_navigation','post_status'=>'publish','post_title'=>$name,'post_content'=>'','post_author'=>get_current_user_id()]),true);
   if (is_wp_error($id)) { return new \WP_Error('mstba_create_failed',__('The navigation could not be created. Your toolbar settings have not changed.','multisite-toolbar-additions')); }
   return ['id'=>(int)$id,'name'=>get_post_field('post_title',$id,'raw'),'edit_url'=>get_edit_post_link($id,'raw')?:BlockNavigation::editor_url(get_current_blog_id())];
  });
 }
 /** Handle a nonce-protected explicit POST; never accept menu content or template assignments. @return void */
 public static function action(): void {
  if ('POST'!==(isset($_SERVER['REQUEST_METHOD'])?sanitize_text_field(wp_unslash($_SERVER['REQUEST_METHOD'])):'')) { wp_send_json_error(['message'=>__('Access denied.','multisite-toolbar-additions')],405); }
  if (!current_user_can(Settings::capability())) { wp_send_json_error(['message'=>__('Access denied.','multisite-toolbar-additions')],403); }
  check_ajax_referer('mstba_create_navigation','nonce');
  $source=isset($_POST['source'])&&is_string($_POST['source'])?absint(wp_unslash($_POST['source'])):0;
  $name=isset($_POST['name'])&&is_string($_POST['name'])?sanitize_text_field(wp_unslash($_POST['name'])):'';
  $result=self::create($source,$name);
  if (is_wp_error($result)) { wp_send_json_error(['message'=>$result->get_error_message()],'mstba_create_denied'===$result->get_error_code()?403:400); }
  wp_send_json_success($result);
 }
 /**
  * Render an auxiliary control with no form field names, so draft settings remain untouched.
  * @param int $source Currently displayed, validated source website.
  * @return void
  */
 public static function render(int $source): void {
  if (!BlockNavigation::editor_url($source)) { return; }
  echo '<details class="mstba-navigation-create" data-source="'.esc_attr($source).'"><summary>'.esc_html__('Create new block navigation','multisite-toolbar-additions').'</summary><p class="description">'.esc_html__('Create an independent empty menu. No header or template will be changed.','multisite-toolbar-additions').'</p><div class="mstba-navigation-create-fields"><label for="mstba-navigation-name">'.esc_html__('Navigation name','multisite-toolbar-additions').'</label><input id="mstba-navigation-name" type="text" autocomplete="off" maxlength="100"><button id="mstba-navigation-create" type="button" class="button" disabled>'.esc_html__('Create navigation','multisite-toolbar-additions').'</button></div><p id="mstba-navigation-create-status" role="status" aria-live="polite"></p><noscript><p>'.esc_html__('Creating navigation here requires JavaScript. You can also use the native navigation editor.','multisite-toolbar-additions').'</p></noscript></details>';
 }
}

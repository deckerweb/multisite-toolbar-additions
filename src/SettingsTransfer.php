<?php
/**
 * Multisite Toolbar Additions.
 * Copyright © 2012–2026 David Decker – DECKERWEB.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
namespace Deckerweb\MultisiteToolbar;
defined('ABSPATH')||exit;
/** Bounded JSON portability and explicit conflict review without transient or user-data storage. */
final class SettingsTransfer {
 /** Register authenticated native endpoints. @return void */
 public static function register(): void {
  add_action('admin_post_mstba_export',[self::class,'export']);add_action('admin_post_mstba_import',[self::class,'import']);add_action('admin_post_mstba_import_apply',[self::class,'apply']);add_action('admin_post_mstba_settings_review_apply',[self::class,'apply_settings']);
 }
 /** Return portable keys, excluding menu/site identifiers and security grants. @return array */
 public static function keys(): array {return array_values(array_diff(array_keys(Settings::defaults()),['source_site','menu_id','menu_type','delete_data','assistance_read','upload_menu_defaults']));}
 /**
  * Decode a strictly versioned, bounded, data-only settings document.
  * @param string $json Uploaded JSON, never executed or unserialized.
  * @return array|\WP_Error Portable values or a fixed validation error.
  */
 public static function decode(string $json) {
  $error=new \WP_Error('invalid_transfer',__('Choose a valid MSTBA settings JSON file, at most 64 KB.','multisite-toolbar-additions'));
  if(strlen($json)>65536){return $error;}$doc=json_decode($json,true,8);
  if(!is_array($doc)||array_diff(array_keys($doc),['plugin','format','settings'])||($doc['plugin']??'')!=='multisite-toolbar-additions'||($doc['format']??null)!==1||!is_array($doc['settings']??null)||array_diff(array_keys($doc['settings']),self::keys())){return $error;}
  $defaults=Settings::defaults();foreach($doc['settings'] as $key=>$value){
   if(gettype($value)!==gettype($defaults[$key])){return $error;}
   if(is_string($value)&&strlen($value)>1000){return $error;}
   if(is_array($value)&&(count($value)>100||array_filter($value,static fn($v)=>!is_string($v)||strlen($v)>100))){return $error;}
  }return $doc['settings'];
 }
 /** Authorize a POST against a fixed native nonce. @return void */
 private static function authorize(): void {
  if(!current_user_can(Settings::capability())||'POST'!==(isset($_SERVER['REQUEST_METHOD'])&&is_string($_SERVER['REQUEST_METHOD'])?sanitize_text_field(wp_unslash($_SERVER['REQUEST_METHOD'])):'')){wp_die(esc_html__('Access denied.','multisite-toolbar-additions'),'', ['response'=>403]);}
 }
 /** Return translated field names for import and conflict comparisons. @return array */
 private static function labels(): array { return [
  "enabled"=>__("Show the custom toolbar menu",'multisite-toolbar-additions'),
  "menu_id"=>__("Menu source",'multisite-toolbar-additions'),
  "context"=>__("Show in",'multisite-toolbar-additions'),
  "audience"=>__("Visible to",'multisite-toolbar-additions'),
  "position"=>__("Position",'multisite-toolbar-additions'),
  "anchor"=>__("Reference item",'multisite-toolbar-additions'),
  "child_depth"=>__("Child levels",'multisite-toolbar-additions'),
  "layout"=>__("Layout",'multisite-toolbar-additions'),
  "menu_display"=>__("Main item display",'multisite-toolbar-additions'),
  "menu_icon"=>__("Toolbar icon",'multisite-toolbar-additions'),
  "label"=>__("Group label",'multisite-toolbar-additions'),
  "admin_tools_position"=>__("Tools position",'multisite-toolbar-additions'),
  "admin_tools_label"=>__("Tools label",'multisite-toolbar-additions'),
  "admin_tools_icon"=>__("Tools icon",'multisite-toolbar-additions'),
  "commands"=>__("Add shortcuts to the WordPress command palette",'multisite-toolbar-additions'),
  "context_hints"=>__("Show website and network destination hints",'multisite-toolbar-additions'),
  "assistance_read"=>__("Allow read-only assistant diagnostics",'multisite-toolbar-additions'),
  "delete_data"=>__("Delete this plugin’s settings when uninstalling",'multisite-toolbar-additions'),
  "source_site"=>__("Source website",'multisite-toolbar-additions'),
  "menu_type"=>__("Menu source type",'multisite-toolbar-additions'),
  "disabled_integrations"=>__("Individual integrations",'multisite-toolbar-additions'),
 ]; }
 /** Download portable settings through a signed native POST. @return void */
 public static function export(): void {
  self::authorize();check_admin_referer('mstba_transfer');$values=array_intersect_key((new Settings())->all(),array_flip(self::keys()));nocache_headers();header('Content-Type: application/json; charset=utf-8');header('Content-Disposition: attachment; filename="mstba-settings.json"');echo wp_json_encode(['plugin'=>'multisite-toolbar-additions','format'=>1,'settings'=>$values],JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE);exit;
 }
 /** Validate an uploaded JSON and present a review; do not save or retain the file. @return void */
 public static function import(): void {
  self::authorize();check_admin_referer('mstba_transfer');$file=$_FILES['settings_file']??[];
  if(!is_array($file)||($file['error']??-1)!==UPLOAD_ERR_OK||!is_string($file['tmp_name']??null)||!is_uploaded_file($file['tmp_name'])||!is_string($file['name']??null)||!preg_match('/\.json$/iD',$file['name'])||filesize($file['tmp_name'])>65536){wp_die(esc_html__('Choose a valid MSTBA settings JSON file, at most 64 KB.','multisite-toolbar-additions'),'', ['response'=>400]);}
  $data=self::decode((string)file_get_contents($file['tmp_name']));if(is_wp_error($data)){wp_die(esc_html($data->get_error_message()),'', ['response'=>400]);}
  $settings=new Settings();$values=$settings->sanitize(array_replace($settings->all(),$data));if(is_wp_error($values)){wp_die(esc_html($values->get_error_message()),'', ['response'=>400]);}foreach($data as $key=>$value){if($values[$key]!==$value){wp_die(esc_html__('Choose a valid MSTBA settings JSON file, at most 64 KB.','multisite-toolbar-additions'),'', ['response'=>400]);}}self::review($values,false);
 }
 /** Apply explicitly reviewed values against a fresh scope-bound revision. @return void */
 public static function apply(): void { self::apply_review(false); }
 /** Apply a complete settings-conflict form only through its separate nonce/action. @return void */
 public static function apply_settings(): void { self::apply_review(true); }
 /** @param bool $settings_review Full settings conflict, not a portable import. @return void */
 private static function apply_review(bool $settings_review): void {
  self::authorize();check_admin_referer($settings_review?'mstba_settings_review':'mstba_transfer');if('1'!==(isset($_POST['reviewed'])&&is_string($_POST['reviewed'])?sanitize_text_field(wp_unslash($_POST['reviewed'])):'')){wp_die(esc_html__('Review and confirm these changes first.','multisite-toolbar-additions'),'', ['response'=>400]);}
  $input=isset($_POST['mstba'])&&is_array($_POST['mstba'])?map_deep(wp_unslash($_POST['mstba']),'sanitize_text_field'):[];
  if(!$settings_review){$current=(new Settings())->all();$input=array_replace($current,array_intersect_key($input,array_flip(self::keys())));$destination=isset($_POST['destination_menu'])&&is_string($_POST['destination_menu'])?sanitize_text_field(wp_unslash($_POST['destination_menu'])):null;if(null!==$destination){$input['menu_id']=$destination;$input['menu_type']='classic';}}
  $values=(new Settings())->sanitize($input);if(is_wp_error($values)){wp_die(esc_html($values->get_error_message()),'', ['response'=>400]);}
  if(!$settings_review){$excluded=array_diff_key($current,array_flip(self::keys()));if(null!==$destination){unset($excluded['menu_id'],$excluded['menu_type']);}$values=array_replace($values,$excluded);}
  $revision=isset($_POST['revision'])&&is_string($_POST['revision'])?sanitize_text_field(wp_unslash($_POST['revision'])):'';
  if(!SettingsRevision::save($values,$revision)){SettingsRevision::check_read_error();self::review($values,true,$settings_review);}wp_safe_redirect(add_query_arg('saved','1',Admin::url()));exit;
 }
 /**
  * Preserve sanitized inputs in an explicit comparison/review form without persistent drafts.
  * @param array $values Sanitized imported or conflicting values.
  * @param bool $conflict Whether another saved state invalidated the previous form.
  * @param bool $settings_review Complete settings conflict uses a distinct action and nonce.
  * @return void Outputs a self-contained private review page and terminates.
  */
 public static function review(array $values,bool $conflict,bool $settings_review=false): void {
  nocache_headers();status_header($conflict?409:200);header('Content-Type: text/html; charset=utf-8');$current=(new Settings())->all();
  if(!$settings_review){$values=array_replace($current,array_intersect_key($values,array_flip(array_merge(self::keys(),['menu_id','menu_type']))));}
  wp_enqueue_style('buttons');wp_enqueue_style('mstba-review',plugins_url('assets/settings.css',MSTBA_PLUGIN_FILE),[],PageChrome::asset_version('settings.css'));wp_enqueue_style('mstba-review-footer',plugins_url('assets/deckerweb-footer.css',MSTBA_PLUGIN_FILE),[],PageChrome::asset_version('deckerweb-footer.css'));wp_enqueue_script('mstba-review-footer',plugins_url('assets/deckerweb-footer.js',MSTBA_PLUGIN_FILE),[],PageChrome::asset_version('deckerweb-footer.js'),false);
  echo '<!doctype html><html lang="'.esc_attr(get_bloginfo('language')).'"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'.esc_html__('Review toolbar settings','multisite-toolbar-additions').'</title>';wp_print_styles(['buttons','mstba-review','mstba-review-footer']);echo '</head><body><main class="wrap mstba-settings mstba-review">';PageChrome::header('',false);
  echo '<h2>'.esc_html__('Review toolbar settings','multisite-toolbar-additions').'</h2><p role="alert">'.esc_html($conflict?__('Settings changed in another tab or session. Your inputs are preserved below. Compare them before saving.','multisite-toolbar-additions'):__('No settings have changed yet. Review the differences and choose the destination menu.','multisite-toolbar-additions')).'</p><table class="widefat"><thead><tr><th>'.esc_html__('Setting','multisite-toolbar-additions').'</th><th>'.esc_html__('Currently saved','multisite-toolbar-additions').'</th><th>'.esc_html__('Your changes','multisite-toolbar-additions').'</th></tr></thead><tbody>';
  foreach($values as $key=>$value){if(($current[$key]??null)===$value){continue;}echo '<tr><th>'.esc_html(self::labels()[$key]??ucwords(str_replace('_',' ',$key))).'</th><td>'.esc_html(is_bool($current[$key]??null)?($current[$key]?__('Yes','multisite-toolbar-additions'):__('No','multisite-toolbar-additions')):wp_json_encode($current[$key]??null)).'</td><td>'.esc_html(is_bool($value)?($value?__('Yes','multisite-toolbar-additions'):__('No','multisite-toolbar-additions')):wp_json_encode($value)).'</td></tr>';}
  echo '</tbody></table><form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="'.($settings_review?'mstba_settings_review_apply':'mstba_import_apply').'"><input type="hidden" name="revision" value="'.esc_attr(SettingsRevision::current()).'">';wp_nonce_field($settings_review?'mstba_settings_review':'mstba_transfer');
  foreach($values as $key=>$value){if(!$settings_review&&!in_array($key,self::keys(),true)){continue;}if(in_array($key,['menu_id','menu_type'],true)){continue;}if(is_array($value)){if(!$value){$value=[''];}foreach($value as $v){echo '<input type="hidden" name="mstba['.esc_attr($key).'][]" value="'.esc_attr($v).'">';}}else{echo '<input type="hidden" name="mstba['.esc_attr($key).']" value="'.esc_attr(is_bool($value)?(int)$value:$value).'">';}}
  $source=Settings::preview($values)->source();$menus=MenuRepository::on_site($source,static fn()=>array_merge(wp_get_nav_menus(),BlockNavigation::menus('block' === $values['menu_type'] ? (int) $values['menu_id'] : 0)));echo '<p><label>'.esc_html__('Destination menu','multisite-toolbar-additions').' <select name="'.($settings_review?'mstba[menu_id]':'destination_menu').'"><option value="0">'.esc_html__('Use the menu from the previous toolbar assignment','multisite-toolbar-additions').'</option>';
  foreach($menus as $menu){$block=$menu instanceof \WP_Post;$id=$block?'block:'.$menu->ID:(string)$menu->term_id;$selected=('block'===($values['menu_type']??'classic')?'block:':'').$values['menu_id'];echo '<option value="'.esc_attr($id).'" '.selected($selected,$id,false).'>'.esc_html($block?$menu->post_title:$menu->name).'</option>';}
  echo '</select></label></p><p><label><input type="checkbox" name="reviewed" value="1" required> '.esc_html__('I reviewed the current settings and want to save these changes.','multisite-toolbar-additions').'</label></p><p><button class="button button-primary">'.esc_html__('Save reviewed changes','multisite-toolbar-additions').'</button> <a href="'.esc_url(Admin::url()).'">'.esc_html__('Back to settings','multisite-toolbar-additions').'</a></p></form>';PageChrome::footer();echo '</main>';wp_print_scripts('mstba-review-footer');echo '</body></html>';exit;
 }
 /** Render export/import outside the main settings form. @return void */
 public static function panel(): void {
  echo '<section class="mstba-panel" id="mstba-transfer"><h2>'.esc_html__('Transfer settings','multisite-toolbar-additions').'</h2><p>'.esc_html__('Export preferences without menu IDs, website IDs or assistant grants. Import first shows a comparison and uses the configured source website; choose its destination menu before saving.','multisite-toolbar-additions').'</p><form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="mstba_export">';wp_nonce_field('mstba_transfer');echo '<button class="button">'.esc_html__('Download settings JSON','multisite-toolbar-additions').'</button></form><form method="post" enctype="multipart/form-data" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="mstba_import">';wp_nonce_field('mstba_transfer');echo '<p><label>'.esc_html__('Settings JSON (maximum 64 KB)','multisite-toolbar-additions').' <input type="file" name="settings_file" accept=".json,application/json" required></label> <button class="button">'.esc_html__('Preview import','multisite-toolbar-additions').'</button></p></form></section>';
 }
}

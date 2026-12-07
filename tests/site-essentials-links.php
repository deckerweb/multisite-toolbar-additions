<?php
/** Check read-only toolbar destinations on an isolated WordPress installation. */
define( 'WP_ADMIN', ( $argv[2] ?? 'site' ) !== 'frontend' );
if ( ( $argv[2] ?? '' ) === 'network' ) { define( 'WP_NETWORK_ADMIN', true ); }
$_SERVER['HTTP_HOST'] = 'localhost'; $_SERVER['REQUEST_URI'] = '/';
require $argv[1];
require_once ABSPATH . 'wp-admin/includes/admin.php';
require_once ABSPATH . 'wp-includes/class-wp-admin-bar.php';
use Deckerweb\MultisiteToolbar\AdminTools;
use Deckerweb\MultisiteToolbar\Settings;
use Deckerweb\MultisiteToolbar\Shortcuts;
$checks = 0;
function se_check( $ok, $label ) { global $checks; ++$checks; if ( ! $ok ) { throw new RuntimeException( $label ); } }
function se_bar( array $settings = [] ): WP_Admin_Bar {
 $bar = new WP_Admin_Bar(); $bar->add_node( [ 'id' => 'site-name', 'title' => 'Website' ] );
 (new AdminTools( Settings::preview( $settings ) ))->render( $bar ); return $bar;
}
wp_set_current_user( 1 ); show_admin_bar( true );
se_check( ! se_bar()->get_node( 'ddw-mstba-site-essentials' ), 'Inactive Site Essentials omitted' );
define( 'SITE_ESSENTIALS_FILE', WP_PLUGIN_DIR . '/site-essentials/site-essentials.php' );
define( 'SITE_ESSENTIALS_VERSION', ( $argv[3] ?? '' ) === 'old' ? '1.0.0' : '1.3.0' );
if ( SITE_ESSENTIALS_VERSION === '1.0.0' ) {
 se_check( ! se_bar()->get_node( 'ddw-mstba-site-essentials' ), 'Unsupported page generation omitted' );
 echo "PASS: $checks legacy/inactive checks\n"; exit;
}
$pages = $GLOBALS['_registered_pages'] ?? [];
$active = get_site_option( 'active_sitewide_plugins', [] );
try {
 $GLOBALS['_registered_pages'][get_plugin_page_hookname('site-essentials','options-general.php')] = true;
 $GLOBALS['_registered_pages'][get_plugin_page_hookname('site-essentials-php','tools.php')] = true;
 do_action( 'admin_menu' );
 $bar = se_bar();
 se_check( $bar->get_node('ddw-mstba-site-essentials')->parent === 'ddw-mstba-admin-tools', 'Site Essentials grouped under tools' );
 $targets = [ 'settings' => 'options-general.php?page=site-essentials', 'memory' => 'tools.php?page=site-essentials-php#se-system-memory', 'upload-limits' => 'tools.php?page=site-essentials-php#se-system-uploads', 'website-checks' => 'options-general.php?page=site-essentials#se-checks' ];
 foreach ( $targets as $id => $path ) {
  $node = $bar->get_node( 'ddw-mstba-site-essentials-' . $id );
  se_check( $node && html_entity_decode($node->href) === admin_url($path), 'Exact site destination ' . $id );
 }
 se_check( ! se_bar(['integrations'=>false])->get_node('ddw-mstba-site-essentials'), 'Integration preference respected' );
 $right = se_bar(['admin_tools_position'=>'right']);
 se_check( $right->get_node('ddw-mstba-admin-tools')->parent === 'top-secondary', 'Right-side group works with Site Essentials alone' );
 $tools = new AdminTools(Settings::preview(['admin_tools_position'=>'right']));
 wp_dequeue_style('mstba-toolbar'); $tools->assets();
 se_check( wp_style_is('mstba-toolbar','enqueued'), 'Right-side stylesheet enqueued for Site Essentials alone' );
 if ( is_multisite() ) {
  update_site_option('active_sitewide_plugins', $active + [plugin_basename(SITE_ESSENTIALS_FILE)=>time()]);
  se_check( se_bar()->get_node('ddw-mstba-site-essentials-network-settings')->href === network_admin_url('settings.php?page=site-essentials'), 'Network policies use network destination' );
  update_site_option('active_sitewide_plugins', $active);
  se_check( ! se_bar()->get_node('ddw-mstba-site-essentials-network-settings'), 'No network policy link for site-only activation' );
 }
 if ( is_admin() && ! is_network_admin() ) {
  unset($GLOBALS['_registered_pages'][get_plugin_page_hookname('site-essentials-php','tools.php')]);
  se_check( ! se_bar()->get_node('ddw-mstba-site-essentials-memory'), 'Removed information page honored' );
  se_check( (bool)se_bar()->get_node('ddw-mstba-site-essentials-settings'), 'Other destinations remain' );
 }
 $user = wp_get_current_user(); $roles = $user->roles; $caps = $user->allcaps; $supers = $GLOBALS['super_admins'] ?? null;
 $GLOBALS['super_admins']=[]; $user->roles=['editor']; $user->allcaps=['read'=>true,'manage_options'=>true];
 se_check( ! se_bar()->get_node('ddw-mstba-site-essentials'), 'Custom non-administrator role excluded' );
 $user->roles=$roles; $user->allcaps=$caps;
 if ( null === $supers ) { unset($GLOBALS['super_admins']); } else { $GLOBALS['super_admins']=$supers; }
 wp_set_current_user(0); se_check( ! se_bar()->get_node('ddw-mstba-site-essentials'), 'Visitor excluded' ); wp_set_current_user(1);
 // Late peers must not split our two plugin-installation children.
 $bar = new WP_Admin_Bar();
 foreach ( ['new-content'=>false,'ddw-mstba-addnew_plugin'=>'new-content','ddw-mstba-addnew_plugin-upload'=>'ddw-mstba-addnew_plugin','ddw-mstba-new-library'=>'ddw-mstba-addnew_plugin','late-peer'=>'ddw-mstba-addnew_plugin','ddw-mstba-addnew_theme'=>'new-content'] as $id=>$parent ) { $bar->add_node(['id'=>$id,'parent'=>$parent,'title'=>$id]); }
 $GLOBALS['wp_admin_bar']=$bar; (new Shortcuts(Settings::preview([])))->new_last();
 $children=array_values(array_filter($bar->get_nodes(),static fn($n)=>$n->parent==='ddw-mstba-addnew_plugin'));
 se_check( array_map(static fn($n)=>$n->id,array_slice($children,-2))===['ddw-mstba-addnew_plugin-upload','ddw-mstba-new-library'], 'Catalog follows ZIP after late third-party additions' );
 se_check( $bar->get_node('late-peer')->parent==='ddw-mstba-addnew_plugin', 'Foreign node retained' );
 echo "PASS: $checks Site Essentials and ordering checks / ".($argv[2]??'site')."\n";
} finally {
 $GLOBALS['_registered_pages']=$pages;
 if ( is_multisite() ) { update_site_option('active_sitewide_plugins',$active); }
}

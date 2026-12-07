<?php
/** Check native toolbar rendering, including the network New fallback on older Core. */
define( 'WP_ADMIN', true );
define( 'WP_NETWORK_ADMIN', true );
$_SERVER['HTTP_HOST'] = 'localhost'; $_SERVER['REQUEST_URI'] = '/';
require $argv[1];
require_once ABSPATH . 'wp-admin/includes/admin.php';
require_once ABSPATH . 'wp-includes/class-wp-admin-bar.php';
wp_set_current_user( 1 ); set_current_screen( 'dashboard-network' ); show_admin_bar( true );
if ( ! is_multisite() ) { throw new RuntimeException( 'Provide an isolated Multisite fixture.' ); }
$bar = new WP_Admin_Bar(); $bar->initialize(); $bar->add_menus();
$GLOBALS['wp_admin_bar'] = $bar; do_action_ref_array( 'admin_bar_menu', [ &$bar ] );
$node = $bar->get_node( 'new-content' );
if ( ! $node || ( $node->icon ?? '' ) !== 'core-admin/plus' ) { throw new RuntimeException( 'Network New does not request the native plus icon.' ); }
ob_start(); $bar->render(); $html = ob_get_clean();
$document = new DOMDocument(); $before = libxml_use_internal_errors( true );
$document->loadHTML( '<!doctype html><html><body>' . $html . '</body></html>' );
libxml_clear_errors(); libxml_use_internal_errors( $before ); $xpath = new DOMXPath( $document );
$base = '//*[@id="wp-admin-bar-new-content"]/*[contains(concat(" ",normalize-space(@class)," ")," ab-item ")]';
$svg = $xpath->query( $base . '/span[contains(concat(" ",normalize-space(@class)," ")," svg-icon ")]/svg' )->length;
$modern = version_compare( $wp_version, '7.2-alpha', '>=' );
if ( $svg !== ( $modern ? 1 : 0 ) ) { throw new RuntimeException( 'Unexpected native plus SVG count: ' . $svg ); }
if ( $xpath->query( $base . '/span[@class="ab-icon" and @aria-hidden="true"]' )->length !== 1 ) { throw new RuntimeException( 'Legacy fallback is missing or duplicated.' ); }
if ( $xpath->query( $base . '/span[@class="ab-label"]' )->length !== 1 ) { throw new RuntimeException( 'Network New label is missing or duplicated.' ); }
echo 'PASS: 4 rendered network icon checks / WordPress ' . $wp_version . ' / PHP ' . PHP_VERSION . "\n";

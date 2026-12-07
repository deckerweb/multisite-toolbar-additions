<?php
/**
 * Multisite Toolbar Additions.
 * Copyright © 2012–2026 David Decker – DECKERWEB.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
namespace Deckerweb\MultisiteToolbar;
defined('ABSPATH')||exit;
/** Compare the exact own option row before a user-requested write, including network scope. */
final class SettingsRevision {
 private static bool $read_error=false;
 /** Report storage failures separately from concurrent-edit conflicts. @return void */
 public static function check_read_error(): void { if(self::$read_error){wp_die(esc_html__('The settings could not be read from the database. Nothing was saved. Please try again.','multisite-toolbar-additions'),'', ['response'=>503,'back_link'=>true]);} }

 /** Read the exact current database row, bypassing stale request caches. @return string|null|false Serialized row, absent row or failed read. */
 private static function raw(): string|null|false {
  global $wpdb;
  $value=is_multisite()?$wpdb->get_var($wpdb->prepare('SELECT meta_value FROM %i WHERE site_id=%d AND meta_key=%s',$wpdb->sitemeta,get_current_network_id(),Settings::OPTION)):$wpdb->get_var($wpdb->prepare('SELECT option_value FROM %i WHERE option_name=%s',$wpdb->options,Settings::OPTION));
  self::$read_error=(bool)$wpdb->last_error;return self::$read_error ? false : $value;
 }
 /** Return a scope-bound digest without exposing settings in the form. @return string */
 public static function current(): string { $raw=self::raw(); return false===$raw?'':hash('sha256',(is_multisite()?'network:'.get_current_network_id():'site:'.get_current_blog_id()).'|'.($raw??'<missing>')); }
 /** Clear only Core caches for this settings option after a conditional write. @return void */
 private static function invalidate(): void {
  if(is_multisite()){wp_cache_delete(get_current_network_id().':'.Settings::OPTION,'site-options');wp_cache_delete(get_current_network_id().':notoptions','site-options');}else{wp_cache_delete(Settings::OPTION,'options');wp_cache_delete('alloptions','options');wp_cache_delete('notoptions','options');}
 }
 /**
  * Serialize network initialization without a permanent lock option or expiring lease.
  * MySQL/MariaDB release the named lock when the connection closes. The SQLite
  * drop-in emulates GET_LOCK without locking, so it needs a real write transaction.
  * Already active SQLite transactions are left untouched and rejected safely.
  * @param array $values Sanitized settings for the current network.
  * @return bool True only for the sole creator; contention or database errors fail closed.
  */
 private static function initialize_network(array $values): bool {
  global $wpdb;
  $network=get_current_network_id();
  $sqlite=(defined('DB_ENGINE')&&'sqlite'===DB_ENGINE)||(defined('DATABASE_TYPE')&&'sqlite'===DATABASE_TYPE)||is_a($wpdb,'WP_SQLite_DB');
  $lock='mstba_init_'.substr(hash('sha256',(defined('DB_NAME')?DB_NAME:'').'|'.$wpdb->sitemeta.'|'.$network),0,48);
  $held=false;$committed=false;$quiet=$wpdb->suppress_errors(true);
  try {
   if($sqlite){
    $connection=$wpdb->dbh;
    if(!is_object($connection)||!is_callable([$connection,'inTransaction'])||$connection->inTransaction()){return false;}
    if(false===$wpdb->query('START TRANSACTION')){return false;}
    $held=$connection->inTransaction();if(!$held){return false;}
   }else{
    $held='1'===(string)$wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, %d)',$lock,0));if(!$held){return false;}
   }
   // Recheck after acquisition: an earlier creator may have committed while we waited.
   $exists=$wpdb->get_var($wpdb->prepare('SELECT meta_id FROM %i WHERE site_id=%d AND meta_key=%s LIMIT 1',$wpdb->sitemeta,$network,Settings::OPTION));
   if($wpdb->last_error||null!==$exists){return false;}
   $ok=1===$wpdb->insert($wpdb->sitemeta,['site_id'=>$network,'meta_key'=>Settings::OPTION,'meta_value'=>maybe_serialize($values)],['%d','%s','%s']);
   if(!$ok){return false;}
   if($sqlite){$committed=false!==$wpdb->query('COMMIT');return $committed;}
   return true;
  }finally{
   if($held){if($sqlite&&!$committed){$wpdb->query('ROLLBACK');}elseif(!$sqlite){$wpdb->get_var($wpdb->prepare('SELECT RELEASE_LOCK(%s)',$lock));}}
   $wpdb->suppress_errors($quiet);
  }
 }
 /**
  * Conditionally write only the plugin-owned row and invalidate its Core caches.
  * @param array $values Sanitized settings.
  * @param string $expected Form revision captured before editing.
  * @return bool Whether the revision matched and the values were saved.
  */
 public static function save(array $values,string $expected): bool {
  global $wpdb;
  $raw=self::raw();if(false===$raw||''===$expected){return false;}if(!hash_equals(hash('sha256',(is_multisite()?'network:'.get_current_network_id():'site:'.get_current_blog_id()).'|'.($raw??'<missing>')),$expected)){self::invalidate();return false;}
  if(null===$raw){
   // Core add_option uses an upsert; an explicit insert-ignore preserves the first writer.
   $ok=is_multisite()?self::initialize_network($values):1===$wpdb->query($wpdb->prepare('INSERT IGNORE INTO %i (option_name,option_value,autoload) VALUES (%s,%s,%s)',$wpdb->options,Settings::OPTION,maybe_serialize($values),'no'));
   if($ok){self::invalidate();}return $ok;
  }
  $next=maybe_serialize($values);if($raw===$next){return true;}
  $ok=is_multisite()?$wpdb->query($wpdb->prepare('UPDATE %i SET meta_value=%s WHERE site_id=%d AND meta_key=%s AND HEX(meta_value)=HEX(%s)',$wpdb->sitemeta,$next,get_current_network_id(),Settings::OPTION,$raw)):$wpdb->query($wpdb->prepare('UPDATE %i SET option_value=%s WHERE option_name=%s AND HEX(option_value)=HEX(%s)',$wpdb->options,$next,Settings::OPTION,$raw));
  if(1===$ok||(0===$ok&&!$wpdb->last_error)){self::invalidate();}return 1===$ok;
 }
}

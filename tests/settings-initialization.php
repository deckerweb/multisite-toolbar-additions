<?php
/** Test first-write isolation against disposable WordPress only; never run on a customer site. */
$_SERVER['HTTP_HOST']='localhost';$_SERVER['REQUEST_URI']='/';require $argv[1];require_once ABSPATH.'wp-admin/includes/admin.php';wp_set_current_user(1);
use Deckerweb\MultisiteToolbar\SettingsRevision;
$checks=0;$field=is_multisite()?'sitemeta':'options';$original=$wpdb->$field;$table=$wpdb->prefix.'mstba_qa_'.substr(str_replace('-','',wp_generate_uuid4()),0,12);
function first_check($ok,$label){global $checks;++$checks;if(!$ok)throw new RuntimeException($label);}
$sql=is_multisite()?'(meta_id bigint unsigned NOT NULL AUTO_INCREMENT,site_id bigint unsigned NOT NULL,meta_key varchar(255),meta_value longtext,PRIMARY KEY(meta_id))':'(option_id bigint unsigned NOT NULL AUTO_INCREMENT,option_name varchar(191) NOT NULL,option_value longtext NOT NULL,autoload varchar(20) NOT NULL,PRIMARY KEY(option_id),UNIQUE KEY option_name(option_name))';
first_check(false!==$wpdb->query($wpdb->prepare('CREATE TABLE %i '.$sql,$table)),'Own test table');
try {
 $wpdb->$field=$table;$revision=SettingsRevision::current();first_check(SettingsRevision::save(['writer'=>'first'],$revision),'First writer accepted');first_check(!SettingsRevision::save(['writer'=>'second'],$revision),'Stale initializer rejected');$count=(int)$wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM %i',$table));first_check($count===1,'Only one settings row');
 $column=is_multisite()?'meta_value':'option_value';$raw=$wpdb->get_var($wpdb->prepare('SELECT %i FROM %i',$column,$table));first_check(maybe_unserialize($raw)===['writer'=>'first'],'Winning payload unchanged');first_check(SettingsRevision::save(['writer'=>'next'],SettingsRevision::current()),'Later ordinary CAS works');
 if(is_multisite()&&defined('DB_ENGINE')&&DB_ENGINE==='sqlite'){
  $wpdb->query($wpdb->prepare('DELETE FROM %i',$table));$revision=SettingsRevision::current();$wpdb->query('START TRANSACTION');try{first_check(!SettingsRevision::save(['writer'=>'nested'],$revision),'Reject caller-owned transaction');first_check($wpdb->dbh->inTransaction(),'Outer transaction not committed');}finally{$wpdb->query('ROLLBACK');}
  first_check(SettingsRevision::save(['writer'=>'after-rollback'],$revision),'Retry after foreign rollback works');
 }
 echo 'PASS: '.$checks.' first-write checks / '.$wp_version.' / '.(is_multisite()?'Multisite':'Single Site')."\n";
}finally{$wpdb->$field=$original;$wpdb->query($wpdb->prepare('DROP TABLE %i',$table));}

<?php
/** Regression proofs for the external RC1 audit, on disposable WordPress fixtures only. */
define('WP_ADMIN',true);$_SERVER['HTTP_HOST']='localhost';$_SERVER['REQUEST_URI']='/';require $argv[1];require_once ABSPATH.'wp-admin/includes/admin.php';
use Deckerweb\MultisiteToolbar\{Settings,SettingsRevision,SettingsTransfer,MenuGuard,BlockNavigation};
$n=0;function audit_check($value,$label){global $n;++$n;if(!$value)throw new RuntimeException($label);}
wp_set_current_user(1);$settings=new Settings();$old=$settings->all();$locations=get_theme_mod('nav_menu_locations',[]);$created=[];$user=0;
try{
 $settings->save(array_replace($old,['menu_type'=>'classic','menu_id'=>0]));$guard=new MenuGuard(new Settings());$guard->register();
 if(is_multisite()){
  $user=wp_insert_user(['user_login'=>'audit-'.wp_generate_uuid4(),'user_pass'=>wp_generate_password(),'role'=>'administrator']);audit_check(!is_wp_error($user),'Create own QA admin');
  set_theme_mod('nav_menu_locations',['mstba_menu'=>81,'primary'=>82]);wp_set_current_user($user);$_GET=$_POST=[];
  audit_check(current_user_can('edit_theme_options'),'Unrelated menu-edit capability retained');set_theme_mod('nav_menu_locations',['primary'=>83]);audit_check(get_nav_menu_locations()===['primary'=>83,'mstba_menu'=>81],'Whole-map overwrite preserves shared assignment');
  set_theme_mod('nav_menu_locations',['mstba_menu'=>99,'primary'=>84]);audit_check(get_nav_menu_locations()['mstba_menu']===81,'Explicit reassignment denied at persistence');audit_check(get_nav_menu_locations()['primary']===84,'Other locations editable');
  $mods=get_theme_mods();$mods['nav_menu_locations']=['primary'=>85];update_option('theme_mods_'.get_option('stylesheet'),$mods);audit_check(get_nav_menu_locations()['mstba_menu']===81,'Direct complete theme-mod update preserves assignment');
  require_once ABSPATH.'wp-admin/includes/ajax-actions.php';
  $die=static fn()=>static function($message){throw new LogicException('audit-ajax-'.(string)$message);};add_filter('wp_die_handler',$die);$_POST=['menu-locations'=>['primary'=>88],'menu-settings-column-nonce'=>wp_create_nonce('add-menu_item')];$_REQUEST=$_POST;
  try{wp_ajax_menu_locations_save();}catch(LogicException $e){audit_check($e->getMessage()==='audit-ajax-1','Native Core AJAX succeeds for unrelated locations');}finally{remove_filter('wp_die_handler',$die);$_POST=$_REQUEST=[];}
  audit_check(get_nav_menu_locations()['mstba_menu']===81&&get_nav_menu_locations()['primary']===88,'Actual AJAX whole-map write preserves shared assignment');
  wp_set_current_user(1);set_theme_mod('nav_menu_locations',['primary'=>86,'mstba_menu'=>87]);audit_check(get_nav_menu_locations()['mstba_menu']===87,'Super admin retains ownership');
 }
 wp_set_current_user(1);
 $leaf=wp_insert_post(['post_type'=>'wp_navigation','post_status'=>'publish','post_title'=>'Audit leaf','post_content'=>'<!-- wp:navigation-link {"label":"Leaf","url":"https://example.test/"} /-->']);$created[]=$leaf;
 $root=wp_insert_post(['post_type'=>'wp_navigation','post_status'=>'publish','post_title'=>'Audit root','post_content'=>'<!-- wp:navigation {"ref":'.$leaf.'} /-->']);$created[]=$root;
 $parses=0;$parser=static function($class)use(&$parses){++$parses;return $class;};add_filter('block_parser_class',$parser);BlockNavigation::clear_cache();$graph=BlockNavigation::protection($root);BlockNavigation::protection($root);audit_check($parses===2,'Guard graph reused within request');audit_check($graph['complete']&&in_array($leaf,$graph['references'],true),'Complete referenced graph');BlockNavigation::read($root);audit_check($parses===2,'Display reuses immutable parsed documents');
 wp_update_post(['ID'=>$root,'post_content'=>str_repeat('<!-- wp:navigation {"ref":'.$leaf.'} /-->',101)]);$graph=BlockNavigation::protection($root);audit_check(!$graph['complete'],'Reference count budget and cache invalidation');audit_check(BlockNavigation::read($root)['items']===[],'Incomplete display explicitly aborted');
 $unseen=wp_insert_post(['post_type'=>'wp_navigation','post_status'=>'publish','post_title'=>'Unseen navigation']);$created[]=$unseen;
 if(is_multisite()){
  $draft=Settings::preview(array_replace($old,['menu_type'=>'block','menu_id'=>$root]));$g=new MenuGuard($draft);audit_check($g->capabilities(['edit_theme_options'],'edit_post',$user,[$unseen])===['do_not_allow'],'Incomplete graph cannot expose unseen navigation');audit_check($g->capabilities(['edit_posts'],'edit_post',$user,[1])===['edit_posts'],'Incomplete graph does not block unrelated post');
 }
 $large=str_repeat(' ',400000);$large_ids=[];for($i=0;$i<3;$i++){$id=wp_insert_post(['post_type'=>'wp_navigation','post_status'=>'publish','post_title'=>'Large'.$i,'post_content'=>$large.'<!-- wp:navigation-link {"label":"L","url":"https://example.test"} /-->']);$created[]=$id;$large_ids[]=$id;}
 wp_update_post(['ID'=>$root,'post_content'=>implode('',array_map(static fn($id)=>'<!-- wp:navigation {"ref":'.$id.'} /-->',$large_ids))]);$data=BlockNavigation::read($root);audit_check(!$data['complete']&&in_array('limit',$data['issues'],true),'Cumulative byte budget enforced across individually valid documents');remove_filter('block_parser_class',$parser);
 // Simulate an actual failed own SELECT; no real user data is removed or corrupted.
 $revision=SettingsRevision::current();$writes=0;$bad=static function($sql)use(&$writes){if(preg_match('/^\s*(INSERT|UPDATE|DELETE|REPLACE)\b/i',$sql))++$writes;if(str_starts_with($sql,'SELECT ')&&str_contains($sql,Settings::OPTION)){return 'SELECT * FROM mstba_nonexistent_audit_table';}return $sql;};global $wpdb;$quiet=$wpdb->suppress_errors(true);add_filter('query',$bad);audit_check(SettingsRevision::current()==='','Read failure is not a missing-row digest');audit_check(!SettingsRevision::save($old,$revision)&&$writes===0,'Failed read aborts before any write');remove_filter('query',$bad);$wpdb->suppress_errors($quiet);
 // Invoke native authenticated apply endpoints and interrupt redirect only after the actual save.
 $_SERVER['REQUEST_METHOD']='POST';$redirect=static function(){throw new LogicException('audit-redirect');};add_filter('wp_redirect',$redirect);
 $baseline=array_replace($old,['menu_type'=>'classic','menu_id'=>0,'assistance_read'=>false,'delete_data'=>false]);$settings->save($baseline);
 $_POST=['reviewed'=>'1','revision'=>SettingsRevision::current(),'mstba'=>array_replace($baseline,['label'=>'Imported portable preference','assistance_read'=>true,'delete_data'=>true,'source_site'=>99999,'menu_id'=>'block:99999'])];$_REQUEST=['_wpnonce'=>wp_create_nonce('mstba_transfer')];
 try{SettingsTransfer::apply();}catch(LogicException $e){audit_check($e->getMessage()==='audit-redirect','Import redirects after save');}
 $saved=(new Settings())->all();audit_check($saved['label']==='Imported portable preference','Portable field applied');foreach(['source_site','menu_id','menu_type','assistance_read','delete_data']as$key)audit_check($saved[$key]===$baseline[$key],'Nonportable field preserved:'.$key);
 $_POST=['reviewed'=>'1','revision'=>SettingsRevision::current(),'mstba'=>array_replace($saved,['assistance_read'=>true])];$_REQUEST=['_wpnonce'=>wp_create_nonce('mstba_settings_review')];try{SettingsTransfer::apply_settings();}catch(LogicException $e){}
 audit_check((new Settings())->get('assistance_read')===true,'Separate full settings-review still permits deliberate grant change');remove_filter('wp_redirect',$redirect);
 echo 'PASS '.$n.' audit regression checks / '.get_bloginfo('version').' / '.PHP_VERSION.' / '.(is_multisite()?'Network':'Single')."\n";
}finally{
 wp_set_current_user(1);$settings->save($old);set_theme_mod('nav_menu_locations',$locations);foreach($created as$id){wp_delete_post($id,true);}if($user&&!is_wp_error($user)){require_once ABSPATH.'wp-admin/includes/ms.php';wpmu_delete_user($user);}
}

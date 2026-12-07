<?php
/** Native navigation creation regression checks; disposable fixtures only. */
$_SERVER['HTTP_HOST']='localhost';$_SERVER['REQUEST_URI']='/';require $argv[1];require_once ABSPATH.'wp-admin/includes/admin.php';
use Deckerweb\MultisiteToolbar\{NavigationCreator,Settings};
wp_set_current_user(1);$before=(new Settings())->all();$checks=0;$created=[];
function navigation_check($value,$label){global $checks;++$checks;if(!$value)throw new RuntimeException($label);}
try {
 $templates=get_posts(['post_type'=>['wp_template','wp_template_part'],'numberposts'=>-1,'post_status'=>'any']);$hash=hash('sha256',serialize($templates));
 $r=NavigationCreator::create(get_current_blog_id(),'Independent "test" & navigation');navigation_check(!is_wp_error($r),is_wp_error($r)?$r->get_error_message():'Creation');$created[]=$r['id'];$post=get_post($r['id']);
 navigation_check('wp_navigation'===$post->post_type&&'publish'===$post->post_status,'Published native record');navigation_check(''===$post->post_content,'Empty content');navigation_check($post->post_title==='Independent "test" & navigation','Exact title preserved');navigation_check(str_contains($r['edit_url'],'site-editor.php'),'Native editor URL');navigation_check($before===(new Settings())->all(),'No settings saved');navigation_check(hash('sha256',serialize(get_posts(['post_type'=>['wp_template','wp_template_part'],'numberposts'=>-1,'post_status'=>'any'])))===$hash,'Templates unchanged');
 navigation_check(is_wp_error(NavigationCreator::create(get_current_blog_id(),'')),'Empty name denied');navigation_check(is_wp_error(NavigationCreator::create(get_current_blog_id(),str_repeat('a',101))),'Long name denied');navigation_check(is_wp_error(NavigationCreator::create(9999999,'Wrong site')),'Unknown source denied');
 wp_set_current_user(0);navigation_check(is_wp_error(NavigationCreator::create(get_current_blog_id(),'Denied')),'Anonymous denied');wp_set_current_user(1);
 $old_theme=get_stylesheet();switch_theme('mstba-classic-test');try{navigation_check(is_wp_error(NavigationCreator::create(get_current_blog_id(),'No editor')),'Unavailable editor denied');}finally{switch_theme($old_theme);}
 echo 'PASS: '.$checks.' navigation creation checks / '.$wp_version.' / '.(is_multisite()?'Multisite':'Single Site')."\n";
}finally{wp_set_current_user(1);foreach($created as $id)wp_delete_post($id,true);}

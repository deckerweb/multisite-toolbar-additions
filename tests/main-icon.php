<?php
/** Verify fixed vectors, title accessibility, menu semantics and portable preferences against disposable WordPress. */
$_SERVER['HTTP_HOST']='localhost';$_SERVER['REQUEST_URI']='/';require $argv[1];require_once ABSPATH.'wp-admin/includes/admin.php';require_once ABSPATH.'wp-includes/class-wp-admin-bar.php';
use Deckerweb\MultisiteToolbar\{Settings,ToolbarIcon,ToolbarMenu,MenuRepository,MenuPreview,SettingsTransfer};
wp_set_current_user(1);show_admin_bar(true);$checks=0;$menus=[];$s=new Settings();$old=$s->all();
function icon_check($ok,$label){global $checks;++$checks;if(!$ok)throw new RuntimeException($label);}
function icon_bar($values){$draft=Settings::preview($values);$bar=new WP_Admin_Bar();(new ToolbarMenu($draft,new MenuRepository($draft)))->render($bar);return $bar;}
try{
 $one=wp_create_nav_menu('QA One root '.wp_generate_uuid4());$menus[]=$one;$root=wp_update_nav_menu_item($one,0,['menu-item-title'=>'Root <safe> & tools','menu-item-url'=>'https://example.test/','menu-item-status'=>'publish','menu-item-type'=>'custom','menu-item-target'=>'_blank']);$child=wp_update_nav_menu_item($one,0,['menu-item-title'=>'Child plain','menu-item-url'=>'https://example.test/child','menu-item-status'=>'publish','menu-item-type'=>'custom','menu-item-parent-id'=>$root]);
 $two=wp_create_nav_menu('QA Two roots '.wp_generate_uuid4());$menus[]=$two;foreach(['One','Two']as $name)wp_update_nav_menu_item($two,0,['menu-item-title'=>$name,'menu-item-url'=>'https://example.test/','menu-item-status'=>'publish','menu-item-type'=>'custom']);
 $base=array_replace($old,['enabled'=>true,'menu_type'=>'classic','menu_id'=>$one,'source_site'=>get_current_blog_id(),'context'=>'both','layout'=>'grouped','label'=>'Accessible menu & tools','position'=>'last']);
 icon_check(count(ToolbarIcon::choices())===8&&count(ToolbarIcon::paths())===8,'Eight fixed original icons');icon_check(Settings::defaults()['menu_display']==='text','Text default');
 foreach(array_keys(ToolbarIcon::paths())as $key){foreach(['text','both','icon']as $mode){
  $v=array_replace($base,['menu_display'=>$mode,'menu_icon'=>$key]);$bar=icon_bar($v);$node=$bar->get_node('mstba-menu');icon_check((str_contains($node->title,'<svg'))===('text'!==$mode),'Grouped SVG mode');icon_check(str_contains($node->title,'Accessible menu &amp; tools'),'Label remains escaped and accessible');icon_check(!str_contains($bar->get_node('mstba_'.$child)->title,'<svg'),'Children unchanged');
  if('text'!==$mode){icon_check($node->meta['title']==='Accessible menu & tools','Tooltip retains menu name');icon_check(str_contains($node->title,'aria-hidden="true"'),'Decorative SVG');}
  if('icon'===$mode)icon_check(str_contains($node->title,'screen-reader-text'),'Icon-only accessible name');
 }}
 $v=array_replace($base,['menu_display'=>'icon','menu_icon'=>'rocket','layout'=>'original']);$bar=icon_bar($v);$node=$bar->get_node('mstba_'.$root);icon_check(str_contains($node->title,'<svg'),'Single original root decorated');icon_check($node->href==='https://example.test/'&&$node->meta['target']==='_blank'&&str_contains($node->meta['rel'],'noopener'),'Destination and security attributes retained');
 $snapshot=MenuPreview::snapshot(Settings::preview($v));icon_check($snapshot['mainDisplay']==='icon'&&$snapshot['iconTarget']==='root','Preview matches single-root toolbar');
 $v['menu_id']=$two;$bar=icon_bar($v);foreach((array)$bar->get_nodes()as $node)icon_check(!str_contains($node->title,'<svg'),'Multiple roots retain text');$snapshot=MenuPreview::snapshot(Settings::preview($v));icon_check($snapshot['mainDisplay']==='text'&&count(array_filter($snapshot['warnings'],static fn($x)=>str_contains($x,'several root')))>0,'Multiple-root explanation');
 $v['layout']='grouped';icon_check(str_contains(icon_bar($v)->get_node('mstba-menu')->title,'<svg'),'Grouping multiple roots permits main icon');
 $v['menu_icon']='"><script>alert(1)</script>';$v['menu_display']='evil';$clean=$s->sanitize($v);icon_check(!is_wp_error($clean)&&$clean['menu_icon']==='compass'&&$clean['menu_display']==='text','Unknown mode/icon rejected to safe defaults');
 $portable=['menu_display'=>'both','menu_icon'=>'star'];$decoded=SettingsTransfer::decode(wp_json_encode(['plugin'=>'multisite-toolbar-additions','format'=>1,'settings'=>$portable]));icon_check($decoded===$portable,'Portable icon preferences');
 icon_check(!str_contains(ToolbarIcon::svg('bad<script>'),'script'),'Unknown SVG keys cannot inject');icon_check((new Settings())->all()===$old,'No persisted preference changes');
 echo 'PASS: '.$checks.' main-icon checks / '.$wp_version.' / PHP '.PHP_VERSION.' / '.(is_multisite()?'Multisite':'Single Site')."\n";
}finally{foreach($menus as $id)wp_delete_nav_menu($id);}

<?php
/**
 * Multisite Toolbar Additions.
 * Copyright © 2012–2026 David Decker – DECKERWEB.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
namespace Deckerweb\MultisiteToolbar;
defined( 'ABSPATH' ) || exit;
/** Convert saved Navigation blocks into bounded, passive toolbar link objects. */
final class BlockNavigation {
 private static array $parsed = [];
 private static int $cached_bytes = 0;
 private static array $graphs = [];
 private static bool $hooked = false;
 /** Discard request caches after any post mutation, including referenced targets. @return void */
 public static function clear_cache(): void { self::$parsed=[]; self::$graphs=[]; self::$cached_bytes=0; }
 /** Install cache invalidation lazily, without persistent storage. @return void */
 private static function cache_hooks(): void { if(!self::$hooked){add_action('clean_post_cache',[self::class,'clear_cache']); self::$hooked=true;} }
 /** Return a bounded, cached protection graph independent of the current user's capabilities.
  * @param int $id Selected navigation.
  * @return array Reference IDs and explicit traversal completeness.
  */
 public static function protection(int $id): array {
  self::cache_hooks();$key=get_current_blog_id().':'.$id;
  if(!isset(self::$graphs[$key])){ $data=self::read($id); if(count(self::$graphs)>=100){self::$graphs=[];}self::$graphs[$key]=['references'=>array_values(array_unique(array_merge([$id],$data['references']??[]))),'complete'=>$data['complete']??false]; }
  return self::$graphs[$key];
 }
 /** Parse one document under the cumulative read budget, reusing only immutable parse trees.
  * @param int $id Navigation ID in the current website.
  * @param array $state Remaining bytes/references and completeness.
  * @param array $issues Diagnostic codes.
  * @return array Parsed blocks, never rendered.
  */
 private static function document(int $id,array &$state,array &$issues): array {
  $post=get_post($id);if(!$post||'wp_navigation'!==$post->post_type||'publish'!==$post->post_status){$issues[]='missing';return [];}
  $size=strlen($post->post_content);$state['bytes']-=$size;
  if($size>524288||$state['bytes']<0){$state['complete']=false;$issues[]='limit';return [];}
  $key=get_current_blog_id().':'.$id.':'.hash('sha256',$post->post_content);
  if(!isset(self::$parsed[$key])){
   if(self::$cached_bytes+$size>2097152){self::$parsed=[];self::$cached_bytes=0;}
   self::$parsed[$key]=parse_blocks($post->post_content);self::$cached_bytes+=$size;
  }
  return self::$parsed[$key];
 }

 /**
  * List published menus without requiring a template assignment.
  * @param int $selected Selected published menu to retain beyond the list limit.
  * @return array Published navigation posts, with a bounded editor selection.
  */
 public static function menus( int $selected = 0 ): array {
  $menus = get_posts( [ 'post_type'=>'wp_navigation', 'post_status'=>'publish', 'numberposts'=>100, 'orderby'=>'title', 'order'=>'ASC', 'suppress_filters'=>false ] );
  if ( $selected && self::valid($selected) && ! in_array($selected,array_map('intval',wp_list_pluck($menus,'ID')),true) ) { $menus[] = get_post($selected); }
  return $menus;
 }
 /**
  * Return the native editor only when the source theme supports its screen.
  * @param int $source Source website identifier.
  * @return string Available editor URL, otherwise an empty string.
  */
 public static function editor_url(int $source): string {
  return MenuRepository::on_site($source,static fn()=>wp_is_block_theme()||current_theme_supports('block-template-parts')?admin_url('site-editor.php?path=/navigation'):'');
 }
 /**
  * Check the selected menu's type and publication status.
  * @param int $id Saved navigation identifier in the current website.
  * @return bool Whether it is an eligible saved source.
  */
 public static function valid( int $id ): bool {
  $post = get_post( $id ); return $post && 'wp_navigation' === $post->post_type && 'publish' === $post->post_status;
 }
 /**
  * Read links without rendering blocks, invoking callbacks or following external URLs.
  * @param int $id Saved navigation identifier in the current website.
  * @return array Items, menu name and untranslated diagnostic codes.
  */
 public static function read( int $id ): array {
  self::cache_hooks();
  if ( ! self::valid($id) ) { return ['items'=>[], 'name'=>'', 'issues'=>['missing'],'references'=>[$id],'complete'=>false]; }
  $post=get_post($id);$items=[];$issues=[];$seen=[$id=>true];$budget=1000;$state=['bytes'=>1048576,'refs'=>100,'complete'=>true];
  $blocks=self::document($id,$state,$issues);
  self::walk($blocks,0,0,$items,$issues,$seen,$budget,[$id],$state);
  return ['items'=>$state['complete']?$items:[],'name'=>$post->post_title,'issues'=>array_values(array_unique($issues)),'references'=>array_keys($seen),'complete'=>$state['complete']];
 }
 /**
  * Traverse allowlisted blocks under fixed size, count and depth limits.
  * @param array $blocks Parsed blocks, never rendered.
  * @param int $parent Parent toolbar item identifier.
  * @param int $depth Current nesting depth.
  * @param array $items Collected passive menu objects.
  * @param array $issues Diagnostic codes.
  * @param array $seen Expanded navigation references.
  * @param int $budget Remaining block budget.
  * @param array $chain Active navigation-reference ancestry.
  * @param array $state Shared byte/reference limits and completeness.
  * @return void
  */
 private static function walk(array $blocks,int $parent,int $depth,array &$items,array &$issues,array &$seen,int &$budget,array $chain,array &$state): void {
  if(!$state['complete']){return;}if($depth>10){$state['complete']=false;$issues[]='limit';return;}
  foreach($blocks as $block){
   if(!$state['complete']){return;}if(--$budget<0){$state['complete']=false;$issues[]='limit';return;}
   $name=$block['blockName']??''; $a=$block['attrs']??[];
   if('core/navigation'===$name){
    $ref=absint($a['ref']??0);
    if($ref){
     $seen[$ref]=true;if(--$state['refs']<0){$state['complete']=false;$issues[]='limit';return;}
     if(in_array($ref,$chain,true)){$issues[]='cycle';continue;}
     $referenced=self::document($ref,$state,$issues);
     self::walk($referenced,$parent,$depth+1,$items,$issues,$seen,$budget,array_merge($chain,[$ref]),$state);
    }else{self::walk($block['innerBlocks']??[],$parent,$depth+1,$items,$issues,$seen,$budget,$chain,$state);}
    continue;
   }
   if(!in_array($name,['core/navigation-link','core/navigation-submenu','core/home-link'],true)){
    if($name){$issues[]='unsupported';}continue;
   }
   $url='core/home-link'===$name?home_url('/'):(is_string($a['url']??null)?esc_url_raw($a['url']):'');
   if(!empty($a['id'])&&in_array($a['kind']??'',['post-type','taxonomy'],true)){
    $object=absint($a['id']);
    if('post-type'===$a['kind']){
     $target=get_post($object);if(!$target||!is_post_publicly_viewable($target)){$issues[]='missing';continue;}
     $url=get_permalink($object);
    }else{$term=get_term($object);if(!$term||is_wp_error($term)){$issues[]='missing';continue;}$link=get_term_link($term);$url=is_wp_error($link)?'':$link;}
   }
   $label=is_string($a['label']??null)?wp_strip_all_tags($a['label']):('core/home-link'===$name?__('Home','multisite-toolbar-additions'):'');
   if(''===$label){$issues[]='empty';continue;}
   if(''===$url&&'core/navigation-submenu'!==$name){$issues[]='empty';continue;}
   $item=(object)['ID'=>count($items)+1,'menu_item_parent'=>$parent,'title'=>$label,'url'=>$url?:'#','target'=>!empty($a['opensInNewTab'])?'_blank':'','xfn'=>'','attr_title'=>'','classes'=>[]];$items[]=$item;
   if('core/navigation-submenu'===$name){self::walk($block['innerBlocks']??[],$item->ID,$depth+1,$items,$issues,$seen,$budget,$chain,$state);}
  }
 }
}

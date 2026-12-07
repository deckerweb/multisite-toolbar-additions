<?php
/**
 * Multisite Toolbar Additions.
 * Copyright © 2012–2026 David Decker – DECKERWEB.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
namespace Deckerweb\MultisiteToolbar;
defined('ABSPATH')||exit;
/** Expose one explicitly enabled read-only diagnostic through deckerweb Abilities. */
final class Assistance {
 /** Register the optional host before component election, without enabling access. @return void */
 public static function register(): void {
  require_once MSTBA_PLUGIN_DIR.'includes/deckerweb-abilities/bootstrap.php';
  deckerweb_abilities_register_v1(MSTBA_PLUGIN_FILE,[
   'id'=>'mstba','contract'=>1,'requires'=>['read'], 'definitions'=>[self::class,'definitions'],
   'translate'=>require MSTBA_PLUGIN_DIR.'includes/abilities-translations.php',
   'enabled'=>static fn(string $name,string $phase,array $context): bool=>'read'===$phase&&(bool)(new Settings())->get('assistance_read'),
   'authorize'=>static fn(string $name,string $phase,array $context): bool=>self::allowed(),
   'authorize_target'=>static fn(string $name,string $phase,string $target,array $context): bool=>self::scope_allowed($target,$context),
   'diagnostics'=>static fn(array $context): bool=>current_user_can(Settings::capability()),
  ],MSTBA_PLUGIN_DIR.'includes/deckerweb-abilities');
 }
 /** Check the shared base capability and an optional stricter host filter. @return bool */
 private static function allowed(): bool { $cap=apply_filters('mstba_ability_cap',Settings::capability(),'mstba/toolbar-status'); return get_current_user_id()>0&&is_string($cap)&&current_user_can(Settings::capability())&&current_user_can($cap); }
 /** Return only a fixed server-selected configuration scope. @return string */
 private static function target(): string {return (is_multisite()?'network:'.get_current_network_id():'site:'.get_current_blog_id()).':toolbar';}
 /**
  * Authorize the concrete local configuration and source-menu object.
  * @param string $target Server-selected scope.
  * @param array $context Authenticated context.
  * @return bool Whether both scope and source permissions remain valid.
  */
 private static function scope_allowed(string $target,array $context): bool {
  $settings=new Settings();$source=$settings->source();
  if(!self::allowed()||!$settings->get('assistance_read')||self::target()!==$target||($context['site']??null)!==get_current_blog_id()||($context['network']??null)!==(is_multisite()?get_current_network_id():0)) {return false;}
  if(is_multisite()){$site=get_site($source);if(!$site||(int)$site->network_id!==(is_multisite()?get_current_network_id():0)){return false;}}
  $allowed=MenuRepository::on_site($source,static function()use($settings){return 'block'===$settings->get('menu_type')&&$settings->get('menu_id')?current_user_can('edit_post',(int)$settings->get('menu_id')):current_user_can('edit_theme_options');});
  if(!$allowed){return false;}
  return true;
 }
 /** Return the one bounded, data-only, authenticated read definition. @return array */
 public static function definitions(): array {
  return ['mstba/toolbar-status'=>[
   'mode'=>'read','label'=>__('Toolbar diagnostics','multisite-toolbar-additions'),'description'=>__('Read toolbar configuration status and visibility reasons. Does not expose menu contents or change anything.','multisite-toolbar-additions'),'rest'=>true,'mcp'=>true,
   'input_schema'=>['type'=>'object','default'=>[],'additionalProperties'=>false],
   'output_schema'=>['type'=>'object','additionalProperties'=>false,'required'=>['enabled','source_site','menu_type','reasons'],'properties'=>['enabled'=>['type'=>'boolean'],'source_site'=>['type'=>'integer'],'menu_type'=>['type'=>'string'],'reasons'=>['type'=>'array','items'=>['type'=>'string'],'maxItems'=>30]]],
   'resolve'=>static fn(array $input,array $context): string=>self::target(),
   'execute'=>[self::class,'read'],
  ]];
 }
 /**
  * Recheck configuration and concrete source access at execution, including the block-menu object.
  * @param array $input Strict empty input, no arbitrary option or object parameter.
  * @param string $target Server-selected configuration scope.
  * @param array $context Authenticated component context.
  * @return array|\WP_Error Safe status or a uniform authorization denial.
  */
 public static function read(array $input,string $target,array $context) {
  $settings=new Settings();$source=$settings->source();
  if(!self::scope_allowed($target,$context)){return new \WP_Error('rest_forbidden',__('Access denied.','multisite-toolbar-additions'),['status'=>403]);}
  return ['enabled'=>(bool)$settings->get('enabled'),'source_site'=>$source,'menu_type'=>(string)$settings->get('menu_type'),'reasons'=>Diagnostics::reasons($settings)];
 }
}

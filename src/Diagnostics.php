<?php
/**
 * Multisite Toolbar Additions.
 * Copyright © 2012–2026 David Decker – DECKERWEB.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
namespace Deckerweb\MultisiteToolbar;
defined('ABSPATH')||exit;
/** Reuse local visibility and menu data for human and assistant diagnostics, never scan URLs. */
final class Diagnostics {
 /**
  * Explain the selected source and current account without changing user preferences.
  * @param Settings $settings Saved or validated draft settings.
  * @return array Bounded plain-text reasons, with no external requests.
  */
 public static function reasons(Settings $settings): array {
  $out=[];
  if(!$settings->get('enabled')){$out[]=__('The custom toolbar menu is disabled.','multisite-toolbar-additions');}
  if('false'===get_user_option('show_admin_bar_front',get_current_user_id())){$out[]=__('Your profile hides the toolbar on the frontend. Check your profile preference.','multisite-toolbar-additions');}
  if('both'!==$settings->get('context')){$out[]=__('The menu is restricted to the configured website or WP-Admin context.','multisite-toolbar-additions');}
  if(is_multisite()&&'administrators'===$settings->get('audience')&&!is_super_admin()){$out[]=__('Only super administrators may see this menu.','multisite-toolbar-additions');}
  if(!$settings->get('integrations')){$out[]=__('All detected integration links are disabled by the main switch.','multisite-toolbar-additions');}
  /* translators: %s is the detected integration name. */
  $rows=IntegrationControls::entries();foreach((array)$settings->get('disabled_integrations')as $id){if(isset($rows[$id])){$out[]=sprintf(__('Hidden by your integration preferences: %s','multisite-toolbar-additions'),$rows[$id][0]);}}
  $repository=new MenuRepository($settings);$items=$repository->items();$reachable=ToolbarMenu::tree($items,0);$visible=ToolbarMenu::tree($items,(int)$settings->get('child_depth'));
  if(count($reachable)<count($items)){$out[]=__('Some menu entries have missing parents or circular relationships and are skipped.','multisite-toolbar-additions');}
  if(count($visible)<count($reachable)){$out[]=__('Some submenu entries are hidden by the configured depth limit.','multisite-toolbar-additions');}
  foreach($repository->issues()as $issue){
   $messages=['unsupported'=>__('This block menu contains unsupported blocks. Only links and submenus appear in the toolbar.','multisite-toolbar-additions'),'missing'=>__('Some navigation targets or referenced menus are missing or unavailable.','multisite-toolbar-additions'),'cycle'=>__('A circular navigation reference was skipped.','multisite-toolbar-additions'),'limit'=>__('The block navigation exceeded a safe parsing limit. Simplify the menu.','multisite-toolbar-additions'),'empty'=>__('Some navigation entries have no usable label or link and are skipped.','multisite-toolbar-additions')];
   if(isset($messages[$issue])){$out[]=$messages[$issue];}
  }
  return array_slice(array_values(array_unique($out)),0,30);
 }
}

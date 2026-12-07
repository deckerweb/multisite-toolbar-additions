<?php
/**
 * Multisite Toolbar Additions.
 * Copyright © 2012–2026 David Decker – DECKERWEB.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
namespace Deckerweb\MultisiteToolbar;
defined('ABSPATH')||exit;
/** Explain destination scope without queries to remote sites. */
final class ContextHints {
 /**
  * Describe a fixed site or network destination using the current local scope.
  * @param bool $network Whether the target affects network administration.
  * @return string Plain tooltip or context line, escaped by its output sink.
  */
 public static function label(bool $network): string {
  return $network?__('Network Admin','multisite-toolbar-additions'):__('WP-Admin','multisite-toolbar-additions').' · '.wp_strip_all_tags(get_bloginfo('name'));
 }
}

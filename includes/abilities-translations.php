<?php
/** Host-owned translation adapter. Copyright 2026 David Decker – DECKERWEB. SPDX-License-Identifier: GPL-2.0-or-later */
defined( 'ABSPATH' ) || exit;
/** @param string $source Fixed English component message. @return string Host-localized message. */
return static function ( string $source ): string {
 return match ( $source ) {
  "Check previous result" => __( "Check previous result", "multisite-toolbar-additions" ),
  "Creates a proposal only; does not apply the domain change. Give review_url to the user for personal review in their signed-in browser. Never open or submit the confirmation on their behalf. After confirmation call the matching -apply ability with proposal_id and one stable 32-character lowercase hexadecimal request_id." => __( "Creates a proposal only; does not apply the domain change. Give review_url to the user for personal review in their signed-in browser. Never open or submit the confirmation on their behalf. After confirmation call the matching -apply ability with proposal_id and one stable 32-character lowercase hexadecimal request_id.", "multisite-toolbar-additions" ),
  "Applies only the exact proposal previously confirmed by the user in their browser. Keep the same request_id for retries. On uncertain outcome query the matching -result ability; never create or execute a replacement change automatically." => __( "Applies only the exact proposal previously confirmed by the user in their browser. Keep the same request_id for retries. On uncertain outcome query the matching -result ability; never create or execute a replacement change automatically.", "multisite-toolbar-additions" ),
  "Checks a previous application attempt using its original proposal_id and request_id. Never repeats the domain change. An indeterminate outcome requires review rather than another application attempt." => __( "Checks a previous application attempt using its original proposal_id and request_id. Never repeats the domain change. An indeterminate outcome requires review rather than another application attempt.", "multisite-toolbar-additions" ),
  "Too many proposals. Please wait before creating another." => __( "Too many proposals. Please wait before creating another.", "multisite-toolbar-additions" ),
  "This operation is not permitted for the current account and website." => __( "This operation is not permitted for the current account and website.", "multisite-toolbar-additions" ),
  "The request contains invalid values." => __( "The request contains invalid values.", "multisite-toolbar-additions" ),
  "The operation could not be completed." => __( "The operation could not be completed.", "multisite-toolbar-additions" ),
  "The operation returned an invalid result." => __( "The operation returned an invalid result.", "multisite-toolbar-additions" ),
  "The proposed change could not be stored." => __( "The proposed change could not be stored.", "multisite-toolbar-additions" ),
  "The state changed. Create and review a new proposal." => __( "The state changed. Create and review a new proposal.", "multisite-toolbar-additions" ),
  "The confirmation is missing, expired or already used." => __( "The confirmation is missing, expired or already used.", "multisite-toolbar-additions" ),
  "The outcome is uncertain. Do not repeat the change without checking its result." => __( "The outcome is uncertain. Do not repeat the change without checking its result.", "multisite-toolbar-additions" ),
  "Review proposed change" => __( "Review proposed change", "multisite-toolbar-additions" ),
  "Review the exact changes below. Confirmation permits this proposal once and does not execute it." => __( "Review the exact changes below. Confirmation permits this proposal once and does not execute it.", "multisite-toolbar-additions" ),
  "I approve exactly this proposed change." => __( "I approve exactly this proposed change.", "multisite-toolbar-additions" ),
  "Confirm proposal" => __( "Confirm proposal", "multisite-toolbar-additions" ),
  "Cancel proposal" => __( "Cancel proposal", "multisite-toolbar-additions" ),
  "The proposal is confirmed. It has not been applied." => __( "The proposal is confirmed. It has not been applied.", "multisite-toolbar-additions" ),
  "The proposal was cancelled. Nothing was applied." => __( "The proposal was cancelled. Nothing was applied.", "multisite-toolbar-additions" ),
  "Setting" => __( "Setting", "multisite-toolbar-additions" ),
  "Before" => __( "Before", "multisite-toolbar-additions" ),
  "After" => __( "After", "multisite-toolbar-additions" ),
  "Effects" => __( "Effects", "multisite-toolbar-additions" ),
  "Please note" => __( "Please note", "multisite-toolbar-additions" ),
  "Website" => __( "Website", "multisite-toolbar-additions" ),
  "Valid until" => __( "Valid until", "multisite-toolbar-additions" ),
  "Apply confirmed change" => __( "Apply confirmed change", "multisite-toolbar-additions" ),
  default => $source,
 };
};

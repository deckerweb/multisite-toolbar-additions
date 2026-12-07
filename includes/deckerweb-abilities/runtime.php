<?php
/** Embedded implementation factory. Copyright 2026 David Decker – DECKERWEB. SPDX-License-Identifier: GPL-2.0-or-later */
if ( ! defined( 'ABSPATH' ) ) { exit; }
foreach ( array( 'Data', 'Messages', 'Store', 'AtomicOption', 'Runtime', 'Confirmation' ) as $ddwa_class ) {
	require_once __DIR__ . '/src/' . $ddwa_class . '.php';
}
unset( $ddwa_class );
/** @return \Deckerweb\Abilities\V0_1_0\Runtime Independent elected runtime. */
return static function () { return new \Deckerweb\Abilities\V0_1_0\Runtime(); };

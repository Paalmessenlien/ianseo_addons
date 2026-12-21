<?php
/*
 * Kings of Archery Series (JVD Open) — rule set "KOA".
 * Based on the Kings of Archery Rulebook v1.6.
 *
 * The master copy of this folder lives in Modules/Custom/KOA/set/ and is
 * copied to Modules/Sets/KOA/ by Modules/Custom/KOA/menu.php, because the
 * Ianseo updater removes every non-original file outside Modules/Custom/.
 */
$version='2026-12-21 20:00:00';

// 38 = the built-in 3-distance indoor type, used here as 3 x 30 arrows
// 6 = Indoor 18 (2 distances), used here as 2 x 30 arrows
$SetType['KOA']['descr']='Kings of Archery Series (JVD Open)';
$SetType['KOA']['noc']='';
$SetType['KOA']['types']=array(
	'38' => 'Kings of Archery - 3 x 30 arrows',
	'6' => 'Kings of Archery - 2 x 30 arrows',
	);
$SetType['KOA']['rules']=array();

<?php
/*
 * Kings of Archery Series — helpers for the KOA rule set.
 */

// Own target faces. Ids are kept high so they do not collide with faces
// that Ianseo adds in later versions (TarId is a tinyint, max 255).
define('KOA_TGT_CO', 240);        // compound 3-spot: X(inner ten)=10, 10, 9, 8, 7, 6
define('KOA_TGT_RB', 241);        // recurve/barebow 3-spot: whole yellow = 10, ten ring = X
define('KOA_TGT_BB_FULL', 242);   // barebow 40 cm full face 1-X, whole yellow = 10

/**
 * Makes sure the Kings of Archery faces exist in the Targets table.
 * Safe to call again and again: it rewrites its own three rows only.
 */
function KoaEnsureTargets() {
	$white='FFFFFF'; $black='000000'; $blue='00A3D1'; $red='ED2939'; $gold='F9E11E';

	// letter => (size in permille-like units of the full face, colour)
	// K = "X" worth 10, L = "10", J = 9, I = 8, H = 7, G = 6 ... B = 1
	$faces=array(
		KOA_TGT_CO => array('TrgKoaCompound', 'ag-l', array(
			'G'=>array(50,$blue), 'H'=>array(40,$red), 'I'=>array(30,$red),
			'J'=>array(20,$gold), 'L'=>array(10,$gold), 'K'=>array(5,$gold))),
		KOA_TGT_RB => array('TrgKoaRecurve', 'ag-l', array(
			'G'=>array(50,$blue), 'H'=>array(40,$red), 'I'=>array(30,$red),
			'L'=>array(20,$gold), 'K'=>array(10,$gold))),
		KOA_TGT_BB_FULL => array('TrgKoaBarebowFull', 'a-l', array(
			'B'=>array(100,$white), 'C'=>array(90,$white), 'D'=>array(80,$black), 'E'=>array(70,$black),
			'F'=>array(60,$blue), 'G'=>array(50,$blue), 'H'=>array(40,$red), 'I'=>array(30,$red),
			'L'=>array(20,$gold), 'K'=>array(10,$gold))),
	);

	foreach($faces as $id => $face) {
		$set=array(
			"TarDescr=".StrSafe_DB($face[0]),
			"TarArray=".StrSafe_DB($face[0]),
			"TarStars=".StrSafe_DB($face[1]),
			"TarOrder=".intval($id),
			"TarFullSize=100",
			"TarDummyLine=0",
		);
		foreach(array_merge(range('A','Z'), range('1','9')) as $letter) {
			$size=isset($face[2][$letter]) ? $face[2][$letter][0] : 0;
			$color=isset($face[2][$letter]) ? $face[2][$letter][1] : '';
			$set[]="`{$letter}_size`=".intval($size);
			$set[]="`{$letter}_color`=".StrSafe_DB($color);
		}
		$sql=implode(', ', $set);
		safe_w_sql("insert into Targets set TarId=".intval($id).", $sql on duplicate key update $sql");
	}
}

function KoaCreateDivisions($TourId) {
	$i=1;
	CreateDivision($TourId, $i++, 'R', 'Recurve', 1, 'R', 'R');
	CreateDivision($TourId, $i++, 'C', 'Compound', 1, 'C', 'C');
	CreateDivision($TourId, $i++, 'B', 'Barebow', 1, 'B', 'B');
}

function KoaCreateClasses($TourId) {
	$i=1;
	// adults: no upper age limit, so a 50+ archer may choose the adult class
	CreateClass($TourId, $i++,  1, 49, 0, 'M',  'M',     'Men');
	CreateClass($TourId, $i++,  1, 49, 1, 'W',  'W',     'Women');
	CreateClass($TourId, $i++, 50, 100, 0, 'SM', 'SM,M', 'Senior Men (50+)');
	CreateClass($TourId, $i++, 50, 100, 1, 'SW', 'SW,W', 'Senior Women (50+)');
}

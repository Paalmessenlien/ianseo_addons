<?php
/*
38	Kings of Archery - 3 x 30 arrows (90 arrows qualification)

$TourId is the ID of the tournament!
$SubRule is the eventual subrule (see sets.php for the order)
$TourType is the Tour Type (38)
*/

$TourType=38;

require_once(dirname(__FILE__).'/lib.php');
require_once(dirname(dirname(__FILE__)).'/lib.php');

$tourDetTypeName		= 'Kings of Archery 3x30';
$tourDetNumDist			= '3';
$tourDetNumEnds			= '10';
$tourDetMaxDistScore	= '300';
$tourDetMaxFinIndScore	= '180';
$tourDetMaxFinTeamScore	= '0';
$tourDetCategory		= '2'; // 0: Other, 1: Outdoor, 2: Indoor, 4:Field, 8:3D
$tourDetElabTeam		= '0';
$tourDetElimination		= '0';
$tourDetGolds			= '10';
$tourDetXNine			= 'X';
$tourDetGoldsChars		= 'KL';
$tourDetXNineChars		= 'K';
$tourDetDouble			= '0';
$DistanceInfoArray=array(array(10, 3), array(10, 3), array(10, 3));

KoaEnsureTargets();
KoaCreateDivisions($TourId);
KoaCreateClasses($TourId);

// three rounds of 30 arrows. The rulebook does not state the distance; 18 m is assumed.
CreateDistanceNew($TourId, $TourType, '%', array(array('Round 1',18), array('Round 2',18), array('Round 3',18)));

// faces: compound, recurve/barebow 3-spot, and the optional 40 cm full face for barebow
CreateTargetFace($TourId, 1, 'KOA Compound 3-spot', 'C%', '1', KOA_TGT_CO, 40, KOA_TGT_CO, 40, KOA_TGT_CO, 40);
CreateTargetFace($TourId, 2, 'KOA Recurve/Barebow 3-spot', 'REG-^R|^B', '1', KOA_TGT_RB, 40, KOA_TGT_RB, 40, KOA_TGT_RB, 40);
CreateTargetFace($TourId, 3, 'KOA Barebow 40 cm full face', 'B%', '', KOA_TGT_BB_FULL, 40, KOA_TGT_BB_FULL, 40, KOA_TGT_BB_FULL, 40);

CreateDistanceInformation($TourId, $DistanceInfoArray, 24, 4);

$tourDetails=array(
	'ToCollation' => '',
	'ToTypeName' => $tourDetTypeName,
	'ToNumDist' => $tourDetNumDist,
	'ToNumEnds' => $tourDetNumEnds,
	'ToMaxDistScore' => $tourDetMaxDistScore,
	'ToMaxFinIndScore' => $tourDetMaxFinIndScore,
	'ToMaxFinTeamScore' => $tourDetMaxFinTeamScore,
	'ToCategory' => $tourDetCategory,
	'ToElabTeam' => $tourDetElabTeam,
	'ToElimination' => $tourDetElimination,
	'ToGolds' => $tourDetGolds,
	'ToXNine' => $tourDetXNine,
	'ToGoldsChars' => $tourDetGoldsChars,
	'ToXNineChars' => $tourDetXNineChars,
	'ToDouble' => $tourDetDouble,
	);
UpdateTourDetails($TourId, $tourDetails);

<?php
/*
 * Kings of Archery rule set — self-repair.
 *
 * Ianseo includes every Modules/Custom/<name>/menu.php when it builds the menu.
 * The Ianseo updater deletes all non-original files outside Modules/Custom/,
 * so after an update Modules/Sets/KOA/ is gone. This file puts it back from
 * the master copy in Modules/Custom/KOA/set/ (also when the master is newer),
 * and makes sure the three Kings of Archery target faces are in the database.
 * It adds nothing to the menu.
 */
if(!function_exists('KoaInstallSet')) {
	function KoaInstallSet() {
		global $CFG;
		$src=dirname(__FILE__).'/set';
		$dst=$CFG->DOCUMENT_PATH.'Modules/Sets/KOA';
		if(!is_file($src.'/sets.php')) return;

		// 1. files: copy every master file that is missing or different
		$todo=array();
		foreach(glob($src.'/*.php') as $file) {
			$copy=$dst.'/'.basename($file);
			if(!is_file($copy) or md5_file($copy)!=md5_file($file)) $todo[]=$file;
		}
		if($todo) {
			if(!is_dir($dst) and !@mkdir($dst, 0777)) return;
			foreach($todo as $file) {
				@copy($file, $dst.'/'.basename($file));
			}
		}

		// 2. target faces: they live in the database, so a restored or new
		//    database does not have them. One small count per menu build.
		if(!is_file($dst.'/lib.php') or !function_exists('safe_r_sql')) return;
		require_once($dst.'/lib.php');
		$q=safe_r_sql("select count(*) as Faces from Targets where TarId in (".KOA_TGT_CO.",".KOA_TGT_RB.",".KOA_TGT_BB_FULL.") and TarDescr like 'TrgKoa%'");
		$r=safe_fetch($q);
		if(!$r or $r->Faces<3) {
			KoaEnsureTargets();
		}
	}
}
KoaInstallSet();

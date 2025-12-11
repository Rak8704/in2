<?php  

ob_start();
session_start();
error_reporting(0);



$spexcon = new mysqli(

	'localhost',	// DB HOST

	'viyo',			// DB USER

	'fOno96fhF(xtuFua',				// DB PASS

	'viyo'			// DB NAME

);


$web 	   = $_SERVER['SERVER_NAME'];

$userip    = $_SERVER['REMOTE_ADDR'];

date_default_timezone_set('Asia/Baku');

$getDbBaseSettings = $spexcon->query("SELECT * FROM settings WHERE 1");

foreach ($getDbBaseSettings as $getDbBaseSetting) {

	$admin_user = htmlspecialchars($getDbBaseSetting['admin_user']);
	$admin_pass = htmlspecialchars($getDbBaseSetting['admin_pass']);
	$regbonus   = htmlspecialchars($getDbBaseSetting['regbonus']);
	$refbonus   = htmlspecialchars($getDbBaseSetting['refbonus']);
	$reflimit   = htmlspecialchars($getDbBaseSetting['reflimit']);
	$base_name  = htmlspecialchars($getDbBaseSetting['base_name']);
	$base_desc  = htmlspecialchars($getDbBaseSetting['base_desc']);
	$base_logo  = htmlspecialchars($getDbBaseSetting['base_logo']);
	$lvl1_kom   = htmlspecialchars($getDbBaseSetting['lvl1']);
	$lvl2_kom   = htmlspecialchars($getDbBaseSetting['lvl2']);
	$lvl3_kom   = htmlspecialchars($getDbBaseSetting['lvl3']);
	$min_cek    = htmlspecialchars($getDbBaseSetting['min_cek']);
	$min_yat    = htmlspecialchars($getDbBaseSetting['min_yat']);
	$bnk_name   = htmlspecialchars($getDbBaseSetting['bank_name']);
	$bnk_iban   = htmlspecialchars($getDbBaseSetting['bank_iban']);
	$bnk_usdt   = htmlspecialchars($getDbBaseSetting['usdt']);
	$usdt_kod   = htmlspecialchars($getDbBaseSetting['usdt_img']);
	$tg_1       = htmlspecialchars($getDbBaseSetting['tg1']);
	$tg_2       = htmlspecialchars($getDbBaseSetting['tg2']);
	$tg_3       = htmlspecialchars($getDbBaseSetting['tg3']);

}

function zalert($title,$msg,$type) {
	//echo "<div id='exs' class='offcanvas offcanvas-bottom pwa-offcanvas show bg-gradient-2'><div class='container'><div class='offcanvas-body small'><b><h5 class='title'>$title</h5><p>$msg</p></b></div></div></div>";
	echo "<script>swal('$title','$msg','$type',);</script>";

}

function go($url) {

	header("Location:$url");

}

function sgo($delay,$url) {

	header("Refresh:$delay;url=$url");

}

function debug_log($user,$type,$amount){
	
}


?>
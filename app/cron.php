<?php  
date_default_timezone_set('Asia/Baku');
require __DIR__ . '/config.php';


$basla = $spexcon->query("SELECT * FROM repacks ORDER BY id DESC");
                         
foreach ($basla as $ff) {
  
  $phonex = $ff['user'];
  $pid = $ff['paket_id'];

  $getdas = $spexcon->query("SELECT * FROM users WHERE user='".$phonex."' ");

  foreach ($getdas as $fasd) {
    $refcode1 = $fasd['ref_code'];
    $refd1    = $fasd['ref_old'];
  }

  $paketbul = $spexcon->query("SELECT * FROM pakets WHERE id='".$pid."'");

  foreach ($paketbul as $da) {

    $gka = $da['paket_ska'];

    $upa = $spexcon->query("UPDATE users SET `balance`=balance+'".$gka."' WHERE user='".$phonex."'");
    
    $updasdlogsd = $spexcon->query("INSERT INTO `logs`(`id`, `user`, `type`, `amount`, `tarih`) VALUES (NULL,'".$phonex."','Package Earnings','".$gka."',current_timestamp())");
      
  }
}

/*
$baslasx = $spexcon->query("SELECT * FROM cronx ORDER BY id DESC");
                         
foreach ($baslasx as $fsfd) {

  $cronphone    = $fsfd['phone'];
  $cronrefphone = $fsfd['ref_phone'];
  $cronl        = $fsfd['l'];

}

*/

$baslas = $spexcon->query("SELECT * FROM repacks ORDER BY id DESC");
                        
if (mysqli_num_rows($baslas)==0) {

} else {


foreach ($baslas as $fsf) {
  
  $cronphone   = $fsf['user'];
  //$phone       = $fsf['user'];
  $pids        = $fsf['paket_id'];

  $getdass = $spexcon->query("SELECT * FROM users WHERE user='".$cronphone."' ");

  foreach ($getdass as $fasds) {
    $refcode1 = $fasds['ref_code'];
    $refd1    = $fasds['ref_old'];
    $phone    = $fasds['phone'];
  }

$paketbulsss = $spexcon->query("SELECT * FROM pakets WHERE id='".$pids."'");

  foreach ($paketbulsss as $dasss) {

    $gksa = $dasss['paket_ska'];    

    $lv1kaz = ($gksa * $lvl1_kom) /100 ;
      

    /*
    * L1
    */

    if ($refd1=="") {} else {

      $lv1kazcara = $spexcon->query("SELECT * FROM users WHERE ref_code='".$refd1."' ");

      foreach ($lv1kazcara as $lv1sa) {
        $usadx13    = $lv1sa['user'];
        $phones1    = $lv1sa['phone'];
        $refd2      = $lv1sa['ref_old'];
        $refcode2   = $lv1sa['ref_code'];
      }

      $updasasddlodgsd = $spexcon->query("INSERT INTO `logs`(`id`, `user`, `type`, `amount`, `tarih`) VALUES (NULL,'".$usadx13."','Reference Earnings','".$lv1kaz."',current_timestamp())");

      $asdacadasasddlsmasla = $spexcon->query("UPDATE ref SET `amount`=amount+'".$lv1kaz."' WHERE ref_s='".$usadx13."' AND ref_o='".$cronphone."' ");

      $sdfsddw3fa = $spexcon->query("UPDATE users SET `balance`=balance+'".$lv1kaz."' WHERE phone='".$phones1."'");

    }

      
    }
  }
}

?>
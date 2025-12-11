<?php 

require __DIR__ . '/../app/config.php';

if ($_SESSION['adminlogin']==true){}else{Header("Location:index.php");} 

?>
<!DOCTYPE html>
<html lang="zxx">
<head>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/jquery.slick/1.6.0/slick.css"/>
<script type="text/javascript" src="https://cdn.jsdelivr.net/jquery.slick/1.6.0/slick.min.js"></script>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
<title>Admin</title>
<link rel="icon" href="img/logo.png" type="image/png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>
<body style="background-color:#eeecf5;" class="crm_body_bg">
<?php require 'topbar.php'; ?>
<br><br>
<div class="container">

   <h3>Ayarları Guncelle</h3>
<br>
<br>

<?php  

if ($_POST['sub']) {
    
    $tg_1   = htmlspecialchars($_POST['tg1']);
    $tg_2  = htmlspecialchars($_POST['tg2']);
    $tg_3  = htmlspecialchars($_POST['tg3']);
    $lvl1_kom   = htmlspecialchars($_POST['lvl1']);
    $lvl2_kom   = htmlspecialchars($_POST['lvl2']);
    $lvl3_kom   = htmlspecialchars($_POST['lvl3']);
    $min_yat  = htmlspecialchars($_POST['min_yat']);
    $min_cek  = htmlspecialchars($_POST['min_cek']);
    $bnk_name = htmlspecialchars($_POST['bank_name']);
    $bnk_iban = htmlspecialchars($_POST['bank_iban']);
    $bnk_usdt  = htmlspecialchars($_POST['usdt']);
    $usdt_kod  = htmlspecialchars($_POST['usdt_img']);
    
	
    $azs = $spexcon->query("UPDATE `settings` SET `id`='1', `tg1`='".$tg_1."', `tg2`='".$tg_2."', `tg3`='".$tg_3."', `lvl1`='".$lvl1_kom."', `lvl2`='".$lvl2_kom."', `lvl3`='".$lvl3_kom."', `min_cek`='".$min_cek."', `min_yat`='".$min_yat."', `bank_name`='".$bnk_name."', `bank_iban`='".$bnk_iban."', `usdt`='".$bnk_usdt."', `usdt_img`='".$usdt_kod."' WHERE 1");

    if ($azs) {
        echo "<script>alert('Guncellendi');</script>";
        Header("Refresh:1;url=sett.php");
        // code...
    }

}

?>


<form method="POST">
    <label>Telegram Kanalı</label>
    <input type="text" class="form-control" name="tg1" value="<?php echo $tg_1; ?>" required><br>
    <label>Telegram Musteri Hızmetleri 1</label>
    <input type="text" class="form-control" name="tg2" value="<?php echo $tg_2; ?>" required><br>
    <label>Whatsapp</label>
    <input type="text" class="form-control" name="tg3" value="<?php echo $tg_3; ?>" required><br>
    <label>Lv1 Komisyon</label>
    <input type="text" class="form-control" name="lvl1" value="<?php echo $lvl1_kom; ?>" required><br>
    <label>Lv2 Komisyon</label>
    <input type="text" class="form-control" name="lvl2" value="<?php echo $lvl2_kom; ?>" required><br>
    <label>Lv3 Komisyon</label>
    <input type="text" class="form-control" name="lvl3" value="<?php echo $lvl3_kom; ?>" required><br>
    <label>Min Çekim</label>
    <input type="text" class="form-control" name="min_cek" value="<?php echo $min_cek; ?>" required><br>
    <label>Min Yatırım</label>
    <input type="text" class="form-control" name="min_yat" value="<?php echo $min_yat; ?>" required><br>
    <label>TRX KURU</label>
    <input type="text" class="form-control" name="bank_iban" value="<?php echo $bnk_iban; ?>" required><br>
    <label>USDT AĞI</label>
    <input type="text" class="form-control" name="bank_name" value="<?php echo $bnk_name; ?>" required><br>
    <label>USDT-TRC20 Adresi</label>
    <input type="text" class="form-control" name="usdt" value="<?php echo $bnk_usdt; ?>" required><br>
    <label>USDT-TRC20 Kare Kodu Urlsi</label>
    <input type="text" class="form-control" name="usdt_img" value="<?php echo $usdt_kod; ?>" required><br>

    <input type="submit" class="btn btn-primary" name="sub" value="Guncelle">

</form>

<br><br>


<h3>Admin Panel Şifresi Değiştir</h3>
<br>
<br>

<?php  

if ($_POST['cs']) {
    
    $l11   = htmlspecialchars($_POST['lv11']);
    $l22   = htmlspecialchars($_POST['lv22']);

    $azs = $spexcon->query("UPDATE admin SET `user`='".$l11."',`pass`='".$l22."' WHERE 1");

    if ($azs) {
        echo "<script>alert('Guncellendo');</script>";
        Header("Refresh:1;url=sett.php");
        // code...
    }

}

?>


<form method="POST">
    <label>User</label>
    <input type="text" class="form-control" name="lv11" value="" required><br>
    <label>Pass</label>
    <input type="text" class="form-control" name="lv22" value="" required><br>

    <input type="submit" class="btn btn-primary" name="cs" value="Guncelle">

</form>


</div>


<div id="back-top" style="display: none;">
<a title="Go to Top" href="#">
<i class="ti-angle-up"></i>
</a>
</div>
</body>
</html>

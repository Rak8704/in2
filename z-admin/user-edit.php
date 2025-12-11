<?php 

require __DIR__ . '/../app/config.php';

if ($_SESSION['adminlogin']==true){}else{Header("Location:index.php");} 


$user = htmlspecialchars($_GET['user']);
$balance = htmlspecialchars($_GET['balance']);
$pass = htmlspecialchars($_GET['pass']);
$bank_name = htmlspecialchars($_GET['bank_name']);
?>
<!DOCTYPE html>
<html lang="zxx">
<head>

<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
<title>Admin</title>
<link rel="icon" href="img/logo.png" type="image/png">

<link rel="stylesheet" href="css/bootstrap1.min.css" />

<link rel="stylesheet" href="vendors/themefy_icon/themify-icons.css" />

<link rel="stylesheet" href="vendors/niceselect/css/nice-select.css" />

<link rel="stylesheet" href="vendors/owl_carousel/css/owl.carousel.css" />

<link rel="stylesheet" href="vendors/gijgo/gijgo.min.css" />

<link rel="stylesheet" href="vendors/font_awesome/css/all.min.css" />
<link rel="stylesheet" href="vendors/tagsinput/tagsinput.css" />

<link rel="stylesheet" href="vendors/datepicker/date-picker.css" />

<link rel="stylesheet" href="vendors/scroll/scrollable.css" />

<link rel="stylesheet" href="vendors/datatable/css/jquery.dataTables.min.css" />
<link rel="stylesheet" href="vendors/datatable/css/responsive.dataTables.min.css" />
<link rel="stylesheet" href="vendors/datatable/css/buttons.dataTables.min.css" />

<link rel="stylesheet" href="vendors/text_editor/summernote-bs4.css" />

<link rel="stylesheet" href="vendors/morris/morris.css">

<link rel="stylesheet" href="vendors/material_icon/material-icons.css" />

<link rel="stylesheet" href="css/metisMenu.css">

<link rel="stylesheet" href="css/style1.css" />
<link rel="stylesheet" href="css/colors/default.css" id="colorSkinCSS">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>
<style>
          /* Özelleştirilmiş butonlar */
         .red-button {
         background-color: #FF4136;
         color: #fff;
         border-radius: 5px;
         border: none;
         cursor: pointer;
         font-weight: bold;
         padding: 10px 20px;
         margin-right: 10px;
         }
         .red-button:hover {
         background-color: #E4002B;
         }
         .green-button {
         background-color: #2ECC40;
         color: #fff;
         border-radius: 5px;
         border: none;
         cursor: pointer;
         font-weight: bold;
         padding: 10px 20px;
         margin-right: 10px;
         }
         .green-button:hover {
         background-color: #22A12E;
         }
         
         .butonlar {
                 display: flex;
    flex-wrap: wrap;
    align-content: center;
    justify-content: space-around;
    align-items: center;
    padding:5px;

         }
         h1{
             font-family:Arial;
         }
         h2{
             font-family:Arial;
         }
         h3{
             font-family:Arial;
         }
         h4{
             font-family:Arial;
         }
         h5{
             font-family:Arial;
         }
         h6{
             font-family:Arial;
         }
         .ayri{
             
             display: flex;
             justify-content: space-between;
    align-items: center;
         }
</style>
<body class="crm_body_bg">



<?php require 'topbar.php'; ?>

<br><br><br>
<div class="container">


<a href="dashboard.php"><button class="btn btn-primary">Geri Çık</button></a>

<br><br><br>

<?php
$getdb = $spexcon->query("SELECT * FROM users WHERE user='".$user."' ORDER BY id DESC");

foreach ($getdb as $key) {
    $id = $key['id'];
    $user = $key['user'];
    $pass = $key['pass'];
    $balance = $key['balance'];
    $refcode = $key['refcode'];
    $refold = $key['refd'];
    $reftp = $key['reftp'];
    $iban = $key['iban'];
    $isim = $key['isim'];
    $usdt = $key['usdt'];
    $ip = $key['ip'];
    $tarih = $key['tarih'];
    $bank_name = $key['bank_name'];
}
?>

<?php
if (isset($_POST['addBonus'])) {
    $user = htmlspecialchars($_POST['user']);
    $balance = htmlspecialchars($_POST['balance']);

    $update = $spexcon->query("UPDATE users SET `balance`=`balance`+'".$balance."' WHERE user='".$user."'");

    if ($update) {
        echo "<script>alert('Bakiye Eklendi');</script>";
        Header("Refresh:1;url=dashboard.php");
    }
}
?>

<?php
if (isset($_POST['deleteBalance'])) {
    $user = htmlspecialchars($_POST['user']);
    $balance = htmlspecialchars($_POST['balance']);

    $update2 = $spexcon->query("UPDATE users SET `balance`=`balance`-'".$balance."' WHERE user='".$user."'");

    if ($update2) {
        echo "<script>alert('Bakiye Silindi');</script>";
        Header("Refresh:1;url=dashboard.php");
    }
}
?>

<?php
if (isset($_POST['updatePassword'])) {
    $user = htmlspecialchars($_POST['user']);
    $pass = htmlspecialchars($_POST['pass']);

    $update3 = $spexcon->query("UPDATE users SET pass='".$pass."' WHERE user='".$user."'");

    if ($update3) {
        echo "<script>alert('Şifre Güncellendi');</script>";
        Header("Refresh:1;url=dashboard.php");
    }
}
?>

<?php  
if (isset($_POST['deleteWallet'])) {
    $user = htmlspecialchars($_POST['user']);
    
    $update4 = $spexcon->query("UPDATE users SET bank_name='' WHERE user='".$user."'");

    if ($update4) {
        echo "<script>alert('Cüzdan Silindi');</script>";
        Header("Refresh:1;url=dashboard.php");
    }
}
?>

<div class="white_card_body">
    <h3><?php echo $user; ?></h3>
    <h5 class="card-subtitle mb-2 mb-2">Bakiye: <?php echo $balance; ?> $</h5>
</div>
<br>
<form method="POST">
    <div class="white_card_body">
        <h6 class="card-subtitle mb-2 mb-2">Şifre</h6>
        <div class=" mb-0">
            <input type="text" class="form-control" name="pass" id="inputText" value="<?php echo $pass; ?>">
        </div>
    </div>
    <br>
    <div class="white_card_body">
        <h6 class="card-subtitle mb-2 mb-2">Kullanıcı Adı</h6>
        <div class=" mb-0">
            <input type="text" class="form-control" name="user" id="inputText" value="<?php echo $user; ?>">
        </div>
    </div>
    <br>
    <div class="white_card_body">
        <h6 class="card-subtitle mb-2 mb-2">Bonus Ekle</h6>
        <h6 style="color:red">Eklemek istediğiniz miktarı yazınız!</h6>
        <div class=" mb-0">
            <input type="text" class="form-control" name="balance" id="inputText" value="">
        </div>
    </div>
    <br>
    <div class="white_card_body">
        <h6 class="card-subtitle mb-2 mb-2">Cüzdan Adresi</h6>
        <div class=" mb-0">
            <input type="text" class="form-control" name="bank_name" id="inputText" value="<?php echo $bank_name; ?>">
        </div>
    </div>
    <br>
    
    <div class="ayri">
        <div class="butonlar">
            <input type="submit" name="addBonus" class="green-button" value="BONUS EKLE">
        </div>
        <br>
        <div class="butonlar">
            <input type="submit" name="deleteBalance" class="red-button" value="BAKİYE SİL">
        </div>
    </div>
    <br>
    
    <div class="ayri">
        <div class="butonlar">
            <input type="submit" name="updatePassword" class="green-button" value="Şifre Güncelle">
        </div>
        <br>
        <div class="butonlar">
            <input type="submit" name="deleteWallet" class="red-button" value="Cüzdanı Sil">
        </div>
    </div>
</form>



<div id="back-top" style="display: none;">
<a title="Go to Top" href="#">
<i class="ti-angle-up"></i>
</a>
</div>

<script src="js/jquery1-3.4.1.min.js"></script>

<script src="js/popper1.min.js"></script>

<script src="js/bootstrap1.min.js"></script>

<script src="js/metisMenu.js"></script>

<script src="vendors/count_up/jquery.waypoints.min.js"></script>

<script src="vendors/chartlist/Chart.min.js"></script>

<script src="vendors/count_up/jquery.counterup.min.js"></script>

<script src="vendors/niceselect/js/jquery.nice-select.min.js"></script>

<script src="vendors/owl_carousel/js/owl.carousel.min.js"></script>

<script src="vendors/datatable/js/jquery.dataTables.min.js"></script>
<script src="vendors/datatable/js/dataTables.responsive.min.js"></script>
<script src="vendors/datatable/js/dataTables.buttons.min.js"></script>
<script src="vendors/datatable/js/buttons.flash.min.js"></script>
<script src="vendors/datatable/js/jszip.min.js"></script>
<script src="vendors/datatable/js/pdfmake.min.js"></script>
<script src="vendors/datatable/js/vfs_fonts.js"></script>
<script src="vendors/datatable/js/buttons.html5.min.js"></script>
<script src="vendors/datatable/js/buttons.print.min.js"></script>
<script src="js/chart.min.js"></script>

<script src="vendors/progressbar/jquery.barfiller.js"></script>

<script src="vendors/tagsinput/tagsinput.js"></script>

<script src="vendors/text_editor/summernote-bs4.js"></script>
<script src="vendors/am_chart/amcharts.js"></script>

<script src="vendors/scroll/perfect-scrollbar.min.js"></script>
<script src="vendors/scroll/scrollable-custom.js"></script>
<script src="vendors/chart_am/core.js"></script>
<script src="vendors/chart_am/charts.js"></script>
<script src="vendors/chart_am/animated.js"></script>
<script src="vendors/chart_am/kelly.js"></script>
<script src="vendors/chart_am/chart-custom.js"></script>

<script src="js/custom.js"></script>
</body>

</html>

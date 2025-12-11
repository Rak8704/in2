 <?php require __DIR__ . '/header.php'; ?>
<?php
    require_once('language.php');
?>
<?php
session_start();

if (isset($_SESSION['username'])) {
  // Kullanıcı oturum açmıştır.
} else {
  header('Location: login.php');
  exit;
}
?>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#000000">
    <title>Viyotrader</title>
    <meta name="description" content="Viyotrader">
    <meta name="keywords"
        content="bootstrap, wallet, banking, fintech mobile template, cordova, phonegap, mobile, html, responsive" />
    <link rel="icon" type="image/png" href="assets/img/favicon.png" sizes="32x32">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/logo.png">
    <link rel="stylesheet" href="assets/css/style2.css">
    <link rel="manifest" href="__manifest.json">
    <link href="https://unpkg.com/ionicons@4.5.10-0/dist/css/ionicons.min.css" rel="stylesheet">
       <!-- Bootstrap v4.4.1 css -->
        <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css" />
        <!-- animate css -->
        <link rel="stylesheet" type="text/css" href="assets/css/animate.css" />
        <!-- magnific css -->
        <link rel="stylesheet" type="text/css" href="assets/css/magnific-popup.css" />
        <!-- owl.carousel css -->
        <link rel="stylesheet" type="text/css" href="assets/css/owl.carousel.css" />
        <!-- off canvas css -->
        
        <!-- flaticon css  -->
        <link rel="stylesheet" type="text/css" href="assets/css/ico-moon-fonts.css" />
        <!-- spacing css -->
        <link rel="stylesheet" type="text/css" href="assets/css/sc-spacing.css" />
        <!-- style css -->
        <link rel="stylesheet" type="text/css" href="assets/css/style3.css" />
        <!-- responsive css -->
        <link rel="stylesheet" type="text/css" href="assets/css/responsive.css" />
    <style>
div.container {
        
        overflow: hidden;
        width: 100%;
        max-width: 100%;
        text-align: center;
        height: 100%;
}
div.sol {
        width: 33%;
        float: left;
        height: 50%;
       text-align: center;
       display: inline-grid;
       align-items: center;
    justify-content: center;
    align-content: center;
    justify-items: center;
}
div.sag {
        width: 33%;
        float: right;
      text-align: center;
}
div.orta {
        width: 33%;
        display: inline-block;
        text-align: center;
}
.modal-body {
    position: relative;
    flex: 1 1 auto;
    padding: 0px;
}
.modal-content {
    background: #1E1F35;
    padding: 5px;
    text-align: center;
}

        .modal-title {
    color: #cdcdcd;
    font-weight: 600;
    font-size: 20px;
}
.modal-body{
        text-align: center;
        font-weight: 600;
        padding: 5px;
}
.modal-content{
    background: rgb(11 9 23 / 48%);
    box-shadow: 0 8px 32px 0 rgb(31 38 135 / 37%);
    backdrop-filter: blur( 1.5px );
    -webkit-backdrop-filter: blur( 2.5px );
    border-radius: 10px;
    border: 1px solid rgb(84 84 84 / 18%);
}
 h7 {
     color:green;
     font-weight:700;
 }
</style>
</head>
<body>
      <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
      <!-- Header start -->
     <div class="appHeader" style="background-color: #090a1a;">
                <div class="left">
                    <a href="#" class="headerButton">
                     <img style="width: 134px;" src="assets/img/logo.png">
                    </a>
                </div>
                <div class="pageTitle"></div>
                <div class="right">
                    
                        <?php include 'balance.php';?>
                  
                </div>
            </div>
    <!-- Header End -->
  <br><br>
                    <div class="list item-list recent-jobs-list">
                        <ul>


                       <?php
$getDbPacksx = $spexcon->prepare("SELECT * FROM pakets");
$getDbPacksx->execute();
$result = $getDbPacksx->get_result();

while ($pac = $result->fetch_assoc()) {
    $item_id = htmlspecialchars($pac['id']);
    $item_name = htmlspecialchars($pac['paket_name']);
    $item_logo = htmlspecialchars($pac['paket_logo']);
    $item_bala = htmlspecialchars($pac['paket_balance']);
    $item_ska = htmlspecialchars($pac['paket_ska']);
    $paket_desc = htmlspecialchars($pac['paket_desc']);

    $gka = $item_ska * 24;
    $mprofit = $gka * 30;
    // Günlük kar oranı
    $gka_orani = ($gka / $item_bala) * 100;

    // Aylık kar oranı
    $mprofit_orani = ($mprofit / $item_bala) * 100;

    echo "<div class='gamfi-explore-content gamfi-previous-section pt-100 md-pt-14 pb-110 md-pb-0'>
        <div class='container'>
        </div>

        <div class='tab-content' id='myTabContent'>

            <div class='tab-pane fade show active' id='open-igo' role='tabpanel' aria-labelledby='home-tab'>
                <div class='row align-items-center'>
                    <div class='col-lg-4 col-md-6'>
                        <div class='project-shape-item hover-shape-border'>
                            <div class='project-item '>
                                <div class='project-content'>
                                    <div class='project-header d-flex justify-content-between'>
                                        <div class='heading-title'>
                                            <a href='#' class='item-media' data-bs-toggle='modal' data-bs-target='#actionSheetForm$item_id'>
                                                <h3 class='mb-10'>$item_name</h3>
                                            </a>
                                            <div class='dsc'>$price</div>
                                        </div>
                                        <div class='project-icon'>
                                            <a href='#' class='item-media' data-bs-toggle='modal' data-bs-target='#actionSheetForm$item_id'>
                                                <img width='48' height='48' src='$item_logo' alt='Project-Image' />
                                            </a>
                                        </div>
                                    </div>
                                    <div class='project-media'>
                                        <ul class='project-listing'>
                                            <li>"; echo translate('Saatlıq mənfəət'); echo " <span>$item_ska</span></li>
                                            <li>"; echo translate('Gündəlik mənfəət'); echo " <h7></h7><span>$gka AZN</span></li>
                                            <li>"; echo translate('Aylıq mənfəət'); echo " <h7></h7><span>$mprofit AZN</span></li>
                                            <li>"; echo translate('İstifadə müddəti'); echo " <h7></h7><span>365 "; echo translate('gün'); echo "</span></li>
                                            <li style='font-size: 17px;font-weight: bold;'>"; echo translate('Qiymət'); echo " <span>$item_bala AZN</span></li>
                                            <li>
                                                <button type='button' class='btn btn-danger  me-1 mb-1' data-bs-toggle='modal' data-bs-target='#actionSheetForm$item_id'>"; echo translate('al'); echo "</button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <a href='#' class='item-media' data-bs-toggle='modal' data-bs-target='#actionSheetForm'>
                                    <span class='border-shadow shadow-4'></span>
                                </a>
                            </div>
                            <span class='border-shadow shadow-4'></span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
    </div>";

    echo "<div class='modal fade action-sheet' id='actionSheetForm$item_id' tabindex='-1' role='dialog'>
        <div class='modal-dialog' role='document'>
            <div class='modal-content'>
                <div class='modal-header'>
                    <h4 class='modal-title'>$item_name</h4>
                </div>
                <div class='modal-body'>
                    <div class='action-sheet-content'>
                        <form method='POST'>
                            <div class='form-group basic' style='visibility: hidden;height: 0px;'>
                                <div class='input-wrapper'>
                                    <input type='text' style='height: 0px;' class='form-control' name='item_id' value='$item_id'>
                                </div>
                            </div>
                            <div class='form-group basic'>
                                <label class='label'>"; echo translate('Paket dəyəri'); echo "</label>
                                <div class='input-group'>
                                    <span class='input-group-text' id='basic-addon1' style='color: green;font-weight: bold;'>AZN</span>
                                    <input type='text' class='form-control' name='paket_balance'  value='$item_bala' disabled>
                                </div>
                            </div>
                            <div class='form-group basic'>
                                <input type='hidden' class='form-control' name='paket_balance' value='$item_bala'>
                                <input type='submit' name='buy' class='btn mt-2 btn-primary w-100 btn-rounded' value='"; echo translate('al'); echo "'>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>";
}

echo "<div style='padding-top: 80px;background-color: #090a1a;'></div>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['buy'])) {
        $paket_balance = $_POST['paket_balance'];

        if ($user_balance >= $paket_balance) {
            $item_id = $_POST['item_id'];

            $buysinsert = $spexcon->prepare("INSERT INTO `repacks`(`id`, `paket_id`, `user`, `tarih`) VALUES (NULL, ?, ?, current_timestamp())");
            $buysinsert->bind_param("ss", $item_id, $user_name);
            $buysinsert->execute();

            $edbugsschd = $spexcon->prepare("UPDATE users SET `balance` = balance - ? WHERE user = ?");
            $edbugsschd->bind_param("ss", $paket_balance, $user_name);
            $edbugsschd->execute();

            $insertusx1 = $spexcon->prepare("INSERT INTO `logs`(`id`, `user`, `type`, `amount`, `tarih`) VALUES (NULL, ?, 'You Bought a Package', ?, current_timestamp())");
            $insertusx1->bind_param("ss", $user_name, $paket_balance);
            $insertusx1->execute();

            if ($buysinsert && $edbugsschd && $insertusx1) {
                echo '<script>
                var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
                \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                \'<div class="modal-content">\'+
                \'<div class="modal-header">\'+
                \'<div class="modal-title" id="alertModalLabel">'; echo translate('Success'); echo '</div>\'+
                \'</div>\'+
                \'<div class="modal-body">\'+
                \'<span>'; echo translate('You have successfully purchased the package.'); echo '</span>\'+
                \'</div>\'+
                \'</div>\'+
                \'</div>\';

                $(\'body\').append(alertModal);
                $(\'#alertModal\').modal(\'show\');
                setTimeout(function() {
                    $(\'#alertModal\').modal(\'hide\');
                }, 2000);
                </script>';
                sgo('1', 'my-packs');
            }
        } else {
            echo '<script>
                var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
                \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                \'<div class="modal-content">\'+
                \'<div class="modal-header">\'+
                \'<div class="modal-title" id="alertModalLabel">'; echo translate('Error'); echo '</div>\'+
                \'</div>\'+
                \'<div class="modal-body">\'+
                \'<span>'; echo translate('Insufficient balance...'); echo '</span>\'+
                \'</div>\'+
                \'</div>\'+
                \'</div>\';
                $(\'body\').append(alertModal);
                $(\'#alertModal\').modal(\'show\');
                setTimeout(function() {
                    $(\'#alertModal\').modal(\'hide\');
                }, 2000);
                </script>';
                sgo('1', 'packets');
        }
    }
}
?>


    <div class="appBottomMenu">
        <a href="home" class="item">
            <div class="col">
               <i class="icon ion-md-home"></i>
                <strong><?php echo translate('Ev'); ?></strong>
            </div>
        </a>
        <a href="my-packs" class="item">
            <div class="col">
                <i class="icon ion-md-pulse"></i>
                <strong><?php echo translate('Paketlərim'); ?></strong>
            </div>
        </a>
        <a href="packets" class="item active">
            <div class="col">
                <i class="icon ion-md-cube" style="
    font-size: 50px;
    color: #bb3030;
"></i>
                
            </div>
        </a>
        <a href="my-team" class="item">
            <div class="col">
                <i class="icon ion-md-contacts"></i>
                <strong><?php echo translate('Komandam'); ?></strong>
            </div>
        </a>
        <a href="my-settings" class="item">
            <div class="col">
               <i class="icon ion-md-person"></i>
                <strong><?php echo translate('Mənim'); ?></strong>
            </div>
        </a>
    </div>
    
    <script src="https://unpkg.com/ionicons@4.5.10-0/dist/ionicons.js"></script>
    
    <!-- ========= JS Files =========  -->
    <!-- Bootstrap -->
    <script src="assets/js/lib/bootstrap.bundle.min.js"></script>
    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <!-- Splide -->
    <script src="assets/js/plugins/splide/splide.min.js"></script>
    <!-- Base Js File -->
    <script src="assets/js/base.js"></script>
<script src="https://unpkg.com/ionicons@4.5.10-0/dist/ionicons.js"></script>
    <script>
        // Add to Home with 2 seconds delay.
        AddtoHome("2000", "once");
    </script>
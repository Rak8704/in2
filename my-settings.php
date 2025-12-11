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
    
</head>
<body>
    <style>
    .modal-header .close {
position: absolute;
    top: 0;
    right: 0;
    padding: 0px;
    color: #fff;
    opacity: 0.5;
    transition: opacity 0.3s ease;
    background: none;
    border-radius: 15px;
    width: 33px;
    }

    .modal-header .close:hover {
        opacity: 1;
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
h4{
    margin:0;
    font-weight: 700;
    color: #6236ff;
    font-size: 20px;
    text-align: center;
}
    </style>
      <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    
<div class="page-wraper">
    
        <!-- Wallet Card -->
        <div class="section wallet-card-section pt-1">
            <div class="wallet-card">
                <!-- Balance -->

                <div class="balance">
                    <div class="left">
                          <h4> <?php echo $user_name ?></h4>
                        <span class="title"><?php echo translate('Balans Hesabı'); ?></span>
                        <h2 class="total"> <?php echo $user_balance ?> AZN</h2>
                    </div>
                    <div>
                        
                    </div>
                    <div class="right" style="box-shadow: 0px 0px 11px 1px #6236ff;border-radius: 10px;">
                        <a href="my-payment-request" class="button" data-bs-toggle="modal" data-bs-target="#depositActionSheet">
                            <i class="icon ion-md-add"></i>
                        </a>
                    </div>
                </div>
                <!-- * Balance -->
                <?php
    // Kullanıcının bakiyesi (örnek değer)
    $user_balance = $user_balance;
     $price = $price;
    ?>

    <script>
        function updateBalance() {
            var selectedCurrency = document.getElementById("currency").value;
            var userBalance = <?php echo $user_balance; ?>;
            var convertedBalance = selectedCurrency === "₺" ? userBalance * (23.5 + 1) : userBalance;
            document.getElementById("result").innerHTML = convertedBalance.toFixed(2) + " " + selectedCurrency;
        }

        // Sayfa yüklendiğinde bakiyeyi güncelle
        updateBalance();
    </script>

                <!-- Wallet Footer -->
                <div class="wallet-footer">
                    <div class="item">
                        <a href="my-payment-request" class="button" data-bs-toggle="modal" data-bs-target="#depositActionSheet">
                            <div class="icon-wrapper bg-danger">
                               <i class="icon ion-md-arrow-round-down"></i>
                            </div>
                            <strong><?php echo translate('Doldurun'); ?></strong>
                        </a>
                    </div>
                    <div class="item">
                         <a href="#" data-bs-toggle="modal" data-bs-target="#withdrawActionSheet">
                            <div class="icon-wrapper">
                               <i class="icon ion-md-arrow-round-up"></i>
                            </div>
                            <strong><?php echo translate('Çəkilmək'); ?></strong>
                        </a>
                    </div>
                    <div class="item">
                        <a href="add-bank">
                            <div class="icon-wrapper bg-success">
                              <i class="icon ion-md-card"></i>
                            </div>
                            <strong><?php echo translate('Cüzdan'); ?></strong>
                        </a>
                    </div>
                    <div class="item">
                        <a href="my-team">
                            <div class="icon-wrapper bg-warning">
                             <i class="icon ion-md-contacts"></i>
                            </div>
                            <strong><?php echo translate('Komandam'); ?></strong>
                        </a>
                    </div>

                </div>
                <!-- * Wallet Footer -->
            </div>
        </div>
        <!-- Wallet Card -->

    <!-- Banner -->
 
    </header>
     <!-- Deposit Action Sheet -->
      <?php  

                if ($_POST['new']) {
                    
                    $_SESSION['type']   = "banka";

                    $_SESSION['amount'] = htmlspecialchars($_POST['try']);

                    go('my-payment-request-details');

                }

                ?>

        <div class="modal fade action-sheet" id="depositActionSheet" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><?php echo translate('Yenidən doldurun'); ?></h5>
                    </div>	<form method="POST">
                    <div class="modal-body">
                        <div class="action-sheet-content">
                            <form>
                                <div class="form-group basic">
                                  
                                </div>

                                <div class="form-group basic">
                                    <label class="label"><?php echo translate('məbləği daxil edin'); ?> / 1 USDT = 1.7 AZN</label>
                                    <div class="input-group mb-2">
                                        <span class="input-group-text" id="basic-addona1">AZN</span>
                                       <input type="number" min="<?php echo $min_yat; ?>" class="form-control" name="try" placeholder="<?php echo translate('Minimum'); ?> <?php echo $min_yat; ?> AZN" required id="password">
                               
                                    </div>
                                </div>


                                <div class="form-group basic">
                                  	<input type="submit" name="new" class="btn btn-primary btn-block btn-lg" value="<?php echo translate('Davam edin'); ?>">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php
if ($_POST['cekim']) {
    $amount = htmlspecialchars($_POST['try']);
    
    // Kullanıcının repacks tablosunda yer alıp almadığını kontrol et
    $repacksQuery = $spexcon->query("SELECT * FROM `repacks` WHERE `user` = '".$user_name."'");
    if ($repacksQuery->num_rows > 0) {
        // Kullanıcı repacks tablosunda yer alıyorsa çekim işlemine devam et
        
        // Kullanıcının payments tablosunda yer alıp almadığını ve onaylı olup olmadığını kontrol et
        $paymentsQuery = $spexcon->query("SELECT * FROM `payments` WHERE `user` = '".$user_name."' AND `status` = 'onay'");
        if ($paymentsQuery->num_rows > 0) {
            // Kullanıcı payments tablosunda yer alıyor ve onaylı ise çekim işlemine devam et
            if ($user_bank_iban == "" || $user_bank_name == "") {
                // İlgili uyarı mesajını göster
                echo '
                <script>
                    var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
                        \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                            \'<div class="modal-content">\'+
                                \'<div class="modal-header">\'+
                                    \'<h5 class="modal-title" id="alertModalLabel">'; echo translate('Warning'); echo '</h5>\'+
                                    \'<button type="button" class="close" data-dismiss="modal" aria-label="Close">\'+
                                        \'<span aria-hidden="true">&times;</span>\'+
                                    \'</button>\'+
                                \'</div>\'+
                                \'<div class="modal-body">\'+
                                    \'<p>'; echo translate('Please save the withdrawal address!'); echo '</p>\'+
                                \'</div>\'+
                            \'</div>\'+
                        \'</div>\'+
                    \'</div>\'+
                    \'</div>\';
                $("body").append(alertModal);
                $("#alertModal").modal("show");
                </script>';
                sgo('2', 'add-bank');
            } else {
                if ($user_balance >= $amount) {
                    $logsınex1 = $spexcon->query("INSERT INTO `logs`(`id`, `user`, `type`, `amount`, `tarih`) VALUES (NULL, '".$user_name."', 'Withdrawal Money', '".$amount."', current_timestamp())");
                    $aslcbalx1 = $spexcon->query("UPDATE users SET `balance` = balance - '".$amount."' WHERE user = '".$user_name."'");
                    $widasereq = $spexcon->query("INSERT INTO `withdraw`(`id`, `user`, `amount`, `status`, `type`, `tarih`) VALUES (NULL, '".$user_name."', '".$amount."', 'islem', 'banka', current_timestamp())");
                    
                    echo '
                    <script>
                        var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
                            \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                                \'<div class="modal-content">\'+
                                    \'<div class="modal-header">\'+
                                        \'<h5 class="modal-title" id="alertModalLabel">'; echo translate('Successful'); echo '</h5>\'+
                                        \'<button type="button" class="close" data-dismiss="modal" aria-label="Close">\'+
                                            \'<span aria-hidden="true">&times;</span>\'+
                                        \'</button>\'+
                                    \'</div>\'+
                                    \'<div class="modal-body">\'+
                                        \'<p>'; echo translate('Your Withdrawal Has Been Successfully Performed!'); echo '</p>\'+
                                    \'</div>\'+
                                \'</div>\'+
                            \'</div>\'+
                        \'</div>\'+
                        \'</div>\';
                    $("body").append(alertModal);
                    $("#alertModal").modal("show");
                    </script>';
                    
                    // Telegram botunuzun API anahtarını buraya girin
                    $telegramApiKey = "6205705640:AAGxLKkMp2v1R8CDVdDiAJbC7nh6Lu-cbTI";
                    
                    // Alıcının Telegram kullanıcı adını buraya girin
                    $telegramUsername = "6297786386";
                    
                    // Gönderilecek mesajı buraya girin
                    $message = "$user_name kullanıcısının $amount USDT Çekim Talebi var!";
                    
                    // Telegram botu API URL'sini oluşturun
                    $url = "https://api.telegram.org/bot".$telegramApiKey."/sendMessage?chat_id=".$telegramUsername."&text=".urlencode($message);
                    
                    // HTTP isteği yapın
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    $response = curl_exec($ch);
                    curl_close($ch);
                    
                    // Ana sayfaya yönlendirin
                    sgo('1', 'withdraw-history');
                } else {
                    echo '
                    <script>
                        var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
                            \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                                \'<div class="modal-content">\'+
                                    \'<div class="modal-header">\'+
                                        \'<h5 class="modal-title" id="alertModalLabel">'; echo translate('Failed'); echo '</h5>\'+
                                        \'<button type="button" class="close" data-dismiss="modal" aria-label="Close">\'+
                                            \'<span aria-hidden="true">&times;</span>\'+
                                        \'</button>\'+
                                    \'</div>\'+
                                    \'<div class="modal-body">\'+
                                        \'<span>'; echo translate('Insufficient Balance!'); echo '</span>\'+
                                    \'</div>\'+
                                \'</div>\'+
                            \'</div>\'+
                        \'</div>\'+
                        \'</div>\';
                    $("body").append(alertModal);
                    $("#alertModal").modal("show");
                    </script>';
                }
            }
        } else {
            // Kullanıcı payments tablosunda yer almıyor veya onaylı değilse uyarı mesajını göster
            echo '
            <script>
                var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
                    \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                        \'<div class="modal-content">\'+
                            \'<div class="modal-header">\'+
                                \'<h5 class="modal-title" id="alertModalLabel">'; echo translate('Warning'); echo '</h5>\'+
                                \'<button type="button" class="close" data-dismiss="modal" aria-label="Close">\'+
                                    \'<span aria-hidden="true">&times;</span>\'+
                                \'</button>\'+
                            \'</div>\'+
                            \'<div class="modal-body">\'+
                                \'<span>'; echo translate('Please make an investment first!'); echo '</span>\'+
                            \'</div>\'+
                        \'</div>\'+
                    \'</div>\'+
                \'</div>\'+
                \'</div>\';
            $("body").append(alertModal);
            $("#alertModal").modal("show");
            </script>';
        }
    } else {
        // Kullanıcı repacks tablosunda yer almıyorsa uyarı mesajını göster
        echo '
        <script>
            var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
                \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                    \'<div class="modal-content">\'+
                        \'<div class="modal-header">\'+
                            \'<h5 class="modal-title" id="alertModalLabel">'; echo translate('Warning'); echo '</h5>\'+
                            \'<button type="button" class="close" data-dismiss="modal" aria-label="Close">\'+
                                \'<span aria-hidden="true">&times;</span>\'+
                            \'</button>\'+
                        \'</div>\'+
                        \'<div class="modal-body">\'+
                            \'<span>'; echo translate('Please purchase a package!'); echo '</span>\'+
                        \'</div>\'+
                    \'</div>\'+
                \'</div>\'+
            \'</div>\'+
            \'</div>\';
        $("body").append(alertModal);
        $("#alertModal").modal("show");
        </script>';
    }
}
?>


         <!-- Withdraw Action Sheet -->
        <div class="modal fade action-sheet" id="withdrawActionSheet" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><?php echo translate('Geri çəkilmək'); ?></h5>
                    </div>
                    <div class="modal-body">
                        <div class="action-sheet-content">
                             
                      
                              

                                <div class="form-group basic">
                                    <div class="input-wrapper">
                                        <label class="label" for="text11d"><?php echo translate('kimə'); ?></label>
                                        <input type="text" class="form-control" id="text11d" value="<?php echo $user_bank_name; ?>">
                                        <i class="clear-input">
                                            <ion-icon name="close-circle"></ion-icon>
                                        </i>
                                    </div>
                                </div>
                            <form method="POST">
                                <div class="form-group basic">
                                    <label class="label"><?php echo translate('məbləği daxil edin'); ?></label>
                                    <form method="POST">
                                    <div class="input-group mb-2">
                                        <span class="input-group-text" id="basic-addonb1">AZN</span>
                                       <input type="number" min="<?php echo $min_cek; ?>" class="form-control" name="try" placeholder="<?php echo translate('Minimum'); ?> <?php echo $min_cek; ?>AZN" required id="password">
                                    <p>bank vergi 15%</p>
                                    </div>
                                </div>

                                <div class="form-group basic">
                                   <input type="submit" name="cekim" class="btn btn-primary btn-block btn-lg" value="<?php echo translate('Geri çəkilin'); ?>">
                                </div>  	
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- * Withdraw Action Sheet -->
        
<div id="appCapsule">
<div class="listview-title mt-1"><?php echo translate('Profil'); ?></div>
        <ul class="listview image-listview text inset">
            <li>
                <a href="my-team" class="item">
                    <div class="in">
                        <div><?php echo translate('Mənim komandam'); ?></div>
                    </div>
                </a>
            </li>
             <li>
                <a href="cuponAbeC" class="item">
                    <div class="in">
                        <div><?php echo translate('Mükafat kodu'); ?></div>
                    </div>
                </a>
            </li>
            <li>
                <a href="my-packs" class="item">
                    <div class="in">
                        <div><?php echo translate('Paketlərim'); ?></div>
                    </div>
                </a>
            </li>
            <li>
                <a href="add-bank" class="item">
                    <div class="in">
                        <div><?php echo translate('Cüzdan əlavə edin'); ?></div>
                        <span class="text-primary">+</span>
                    </div>
                </a>
            </li>
            <li>
                <a href="my-payments-history" class="item">
                    <div class="in">
                        <div><?php echo translate('Doldurma tarixi'); ?></div>
                    </div>
                </a>
            </li>
       
  <li>
      <li>
                <a href="withdraw-history" class="item">
                    <div class="in">
                        <div><?php echo translate('Geri çəkilmə tarixi'); ?></div>
                    </div>
                </a>
            </li>
        <li>
                <a href="process-history" class="item">
                    <div class="in">
                        <div><?php echo translate('Proses tarixi'); ?></div>
                    </div>
                </a>
            </li>
             <li>
                <a href="viyotrader.apk" class="item">
                    <div class="in">
                        <div><?php echo translate('APP quraşdırın'); ?></div>
                    </div>
                </a>
            </li>
        </ul>
        <div class="listview-title mt-1"><?php echo translate('Təhlükəsizlik'); ?></div>
        <ul class="listview image-listview text mb-2 inset">
            <li>
                <a href="https://wa.me/+6282220356725" class="item">
                    <div class="in">
                        <div><?php echo translate('Müştəri Xidməti'); ?></div>
                    </div>
                </a>
            </li>
                        <li>
                <a href="https://chat.whatsapp.com/DeYLPm8OBCP2QMTfgcUxqM" class="item">
                    <div class="in">
                        <div><?php echo translate('WhatsApp Group Azerbaijan'); ?></div>
                    </div>
                </a>
            </li>
             <li>
                <a href="https://chat.whatsapp.com/Hvi7JCYZmDtBMJcn9hx28K" class="item">
                    <div class="in">
                        <div><?php echo translate('WhatsApp Group Türkiyə'); ?></div>
                    </div>
                </a>
            </li>
            <li>
               
                <a href="re-pass" class="item">
                    <div class="in">
                        <div><?php echo translate('Parolun sıfırlanması'); ?></div>
                    </div>
                </a>
            </li>
             <li>
               
                <a href="lang" class="item">
                    <div class="in">
                        <div><?php echo translate('Diller'); ?></div>
                    </div>
                </a>
            </li>
            <li>
                <a href="logout" class="item">
                    <div class="in">
                        <div><?php echo translate('Hesabdan çıxın'); ?></div>
                    </div>
                </a>
            </li>
        </ul>


    </div>
   
<br><br>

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
        <a href="packets" class="item">
            <div class="col">
                <i class="icon ion-md-cube" style="
    font-size: 50px;
"></i>
                
            </div>
        </a>
        <a href="my-team" class="item">
            <div class="col">
                <i class="icon ion-md-contacts"></i>
                <strong><?php echo translate('Komandam'); ?></strong>
            </div>
        </a>
        <a href="my-settings" class="item active">
            <div class="col">
               <i class="icon ion-md-person"></i>
                <strong><?php echo translate('Mənim'); ?></strong>
            </div>
        </a>
    </div>
 
    <!-- Theme Color Settings End -->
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
    
</body>
<?php require __DIR__ . '/footer.php'; ?>
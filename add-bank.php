<?php require __DIR__ . '/header.php'; ?>
<?php
    require_once('language.php');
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
 <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>

    <!-- loader -->
   
    <!-- * loader -->

    <!-- App Header -->
    <div class="appHeader">
        <div class="left">
            <a href="#" class="headerButton goBack">
                <ion-icon name="chevron-back-outline"></ion-icon>
            </a>
        </div>
        <div class="pageTitle">
            <?php echo translate('Mənim bank kartlarım'); ?>
        </div>
        <div class="right">
            <a href="#" class="headerButton" data-bs-toggle="modal" data-bs-target="#addCardActionSheet">
               <i class="icon ion-md-add"></i>
            </a>
        </div>
    </div>
    <!-- * App Header -->
 <?php
if ($_POST) {
  // Bağlantıyı sağla ve güvenli hale getir
  $pass1 = htmlspecialchars($_POST['newpass1']);
  $pass2 = htmlspecialchars($_POST['newpass2']);
  
  // Sorguyu hazırla ve parametreleri kullanarak bağlantıyı güvenli bir şekilde gerçekleştir
  if (empty($user_bank_name)) {
    // kullanıcının cüzdan adresi kaydedilmemiştir, verileri güncelle
    $query = $spexcon->prepare("UPDATE users SET bank_name=?, bank_iban=? WHERE user=?");
    $query->bind_param("sss", $pass2, $pass1, $user_name);
    $ups = $query->execute();

    if ($ups) {
      // Başarılı mesajını göster
      echo '<script>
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
                                        \'<p>'; echo translate('Your wallet address has been registered!'); echo '</p>\'+
                                    \'</div>\'+
                                    \'<div class="modal-footer">\'+
                                        \'<button type="button" class="btn btn-secondary" data-dismiss="modal">'; echo translate('Close'); echo '</button>\'+
                                    \'</div>\'+
                                \'</div>\'+
                            \'</div>\'+
                        \'</div>\';
        $("body").append(alertModal);
        $("#alertModal").modal("show");
      </script>';

      sgo('1', 'my-settings');
    }
  } else {
    // Hatalı mesajını göster
    echo '<script>
        var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
                            \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                                \'<div class="modal-content">\'+
                                    \'<div class="modal-header">\'+
                                        \'<h5 class="modal-title" id="alertModalLabel">'; echo translate('Unsuccessful'); echo '</h5>\'+
                                        \'<button type="button" class="close" data-dismiss="modal" aria-label="Close">\'+
                                            \'<span aria-hidden="true">&times;</span>\'+
                                        \'</button>\'+
                                    \'</div>\'+
                                    \'<div class="modal-body">\'+
                                        \'<p>'; echo translate('Dəyişmək üçün müştəri xidmətləri ilə əlaqə saxlayın!'); echo '</p>\'+
                                    \'</div>\'+
                                    \'<div class="modal-footer">\'+
                                        \'<button type="button" class="btn btn-secondary" data-dismiss="modal">'; echo translate('Close'); echo '</button>\'+
                                    \'</div>\'+
                                \'</div>\'+
                            \'</div>\'+
                        \'</div>\';
        $("body").append(alertModal);
        $("#alertModal").modal("show");
    </script>';

    sgo('3', 'my-settings');
  }
}

?>

    <!-- Add Card Action Sheet -->
    <div class="modal fade action-sheet" id="addCardActionSheet" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?php echo translate('Pul qabı əlavə edin'); ?></h5>
                </div>
                <div class="modal-body">
                    <div class="action-sheet-content">
                    
                            <div class="form-group basic">
                                <div class="input-wrapper"><form method="POST">
                                    <label class="label" for="cardnumber1"><?php echo translate('bank hesabı nömrəsi'); ?></label>
                                   <input type="text" class="form-control" placeholder="<?php echo translate('bank hesabını daxil edin'); ?>" value="<?php echo $user_bank_name; ?>" required name="newpass2">
                                    
                                </div>
                            </div>

                                <div class="col-6" style="display: contents;">
                                    <div class="form-group basic">
                                        <div class="input-wrapper">
                                            <label class="label" for="cardnumber1"><?php echo translate('bank adı'); ?></label>
                                        <input type="text" class="form-control" placeholder="<?php echo translate('bank adını daxil edin'); ?>" value="TRC20/M10" required name="newpass1">
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="form-group basic mt-2">
                              <button type="submit" class="btn btn-primary btn-block btn-lg"><?php echo translate('Əlavə edin'); ?></button>
                            </div> 
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- * Add Card Action Sheet -->

    <!-- App Capsule -->
    <div id="appCapsule">
<br><br>
        <div class="section mt-2">

            <!-- card block -->
            <div class="card-block bg-dark mb-2">
                <div class="card-main">
                    <div class="card-button dropdown">
                        <button type="button" class="btn btn-link btn-icon" data-bs-toggle="dropdown">
                            <ion-icon name="ellipsis-horizontal"></ion-icon>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="#">
                                <ion-icon name="pencil-outline"></ion-icon><?php echo translate('Edit'); ?>
                            </a>
                            <a class="dropdown-item" href="#">
                                <ion-icon name="close-outline"></ion-icon><?php echo translate('Remove'); ?>
                            </a>
                            <a class="dropdown-item" href="#">
                                <ion-icon name="arrow-up-circle-outline"></ion-icon><?php echo translate('Upgrade'); ?>
                            </a>
                        </div>
                    </div>
                    <div class="balance">
                        <span class="label"><?php echo translate('Hesab balansı'); ?></span>
                        <h1 class="title"><?php echo $user_balance;?> AZN</h1>
                    </div>
                    <div class="in">
                        <div class="card-number">
                            <span class="label"<?php echo translate('Bank hesabı'); ?>></span>
                            <?php echo $user_bank_name; ?>
                        </div>
                        <div class="bottom">
                            <div class="card-expiry">
                                <span class="label"><?php echo translate('bank adı'); ?></span>
                                TRC20/M10
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
            <!-- * card block -->

        </div>


    </div>
    <!-- * App Capsule -->

          



    <!-- App Bottom Menu -->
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
        <a href="my-settings" class="item">
            <div class="col">
               <i class="icon ion-md-person"></i>
                <strong><?php echo translate('Mənim'); ?></strong>
            </div>
        </a>
    </div>
    <!-- * App Bottom Menu -->


    <!-- ========= JS Files =========  -->
    <!-- Bootstrap -->
    <script src="assets/js/lib/bootstrap.bundle.min.js"></script>
    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <!-- Splide -->
    <script src="assets/js/plugins/splide/splide.min.js"></script>
    <!-- Base Js File -->
    <script src="assets/js/base.js"></script>


</body>

</html>
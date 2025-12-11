<?php require __DIR__ . '/header.php'; ?>
<?php
    require_once('language.php');
?>
 <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#000000">
    <title>Bit Trader</title>
    <meta name="description" content="Bit Trader">
    <meta name="keywords"
        content="bootstrap, wallet, banking, fintech mobile template, cordova, phonegap, mobile, html, responsive" />
    <link rel="icon" type="image/png" href="assets/img/favicon.png" sizes="32x32">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/logo.png">
    <link rel="stylesheet" href="assets/css/style2.css">
    <link rel="manifest" href="__manifest.json">
    <link href="https://unpkg.com/ionicons@4.5.10-0/dist/css/ionicons.min.css" rel="stylesheet">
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

<div class="page-wraper">
     <!-- Header start -->
     <div class="appHeader">
                <div class="left">
                    <a href="#" class="headerButton">
                     <img style="width: 134px;" src="assets/img/logo.png">
                    </a>
                </div>
                <div class="pageTitle"></div>
                <div class="right">
                    <a href="my-settings" class="headerButton">
                        <span class="btn btn-primary"><?php echo $user_balance;?>$</span>
                    </a>
                </div>
            </div>
    <!-- Header End -->
    <br>
    <br>


        <div class="main-container container">
            <div class="row mb-2">

                <?php  

                if ($_POST['new']) {
                    
                    $_SESSION['type']   = "TRON";

                    $_SESSION['amount'] = htmlspecialchars($_POST['try']);

                    go('my-payment-request-details');

                }

                ?>

            	<form method="POST">

              
            <div class="section-title">
            <div class="card">
                <div class="card-body">
                    <form>
                        <div class="form-group boxed">
                            <div class="input-wrapper">
                                <label class="label" for="text4b" style="font-weight: bold;"><?php echo translate('Deposit Amount'); ?></label>
                                <input type="number" min="<?php echo $min_yat; ?>" class="form-control" name="try" placeholder="<?php echo translate('Minimum'); ?> <?php echo $min_yat; ?> USDT" required id="password">
                                        <i class="clear-input">
                                    <ion-icon name="close-circle"></ion-icon>
                                </i>
                          <br>
   

            <div class="row h-100 mb-4">
                <div class="col-12 d-grid">
                	<input type="submit" name="new" class="btn btn-primary shadow-sm" value="<?php echo translate('Devam Et'); ?>">
                </div>
            </div>

        	</form>
</div></div>
      </div>
            </div>
        </div>
</div></div></div>





<?php require __DIR__ . '/footer.php'; ?>
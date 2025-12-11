<?php
    require_once('language.php');
?>
<?php require __DIR__ . '/header.php'; 
date_default_timezone_set('Asia/Baku');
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
    <meta name="keywords" content="bootstrap, wallet, banking, fintech mobile template, cordova, phonegap, mobile, html, responsive" />
    <link rel="icon" type="image/png" href="assets/img/favicon.png" sizes="32x32">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/logo.png">
    <link rel="stylesheet" href="assets/css/style2.css">
    <link rel="manifest" href="__manifest.json">
</head>
  <script src="assets/js/lib/bootstrap.bundle.min.js"></script>
    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <!-- Splide -->
    <script src="assets/js/plugins/splide/splide.min.js"></script>
    <!-- Base Js File -->
    <script src="assets/js/base.js"></script>
 <!-- Header start -->
     <div class="appHeader">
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
    <br> <br>
   
                        <div id="appCapsule">
 <h2><?php echo translate('Proses tarixi'); ?></h2>


                                

                                <?php
date_default_timezone_set('Asia/Baku');

$lvlresdb3 = $spexcon->query("SELECT * FROM logs WHERE user='".$user_name."' ORDER BY id DESC ");
$lvlrows3  = mysqli_num_rows($lvlresdb3);

if ($lvlrows3 < 1) {
    echo "<div class='list-group-item text-center py-2 text-opac' style='color:white; background: transparent;'>"; echo translate('No Information Detected'); echo "</div>";
} else {
?>
<div class="responsive-table list-group list-group-flush bg-none rounded-0" style="text-align: center;">
    <table class="table">
        <thead>
            <th><?php echo translate('Əməliyyat'); ?></th>
            <th><?php echo translate('Məbləğ'); ?></th>
            <th><?php echo translate('Vaxt'); ?></th>
        </thead>
        <tbody>
            <?php
            foreach ($lvlresdb3 as $lvlfetch22) {
                $type3    = htmlspecialchars($lvlfetch22['type']);
                $amount3  = htmlspecialchars($lvlfetch22['amount']);
                $dates3   = htmlspecialchars($lvlfetch22['tarih']);

                $cevir3 = strtotime($dates3);
                $deathdate3 = date("Y-m-d", $cevir3);

                echo "<tr> <td style='color:white;'>$type3</td> <td style='color:white;'>$amount3</td> <td style='color:white;'>$deathdate3</td> </tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<?php } ?>

                                   
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
</div>

      
 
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
  




<?php require __DIR__ . '/footer.php'; ?>
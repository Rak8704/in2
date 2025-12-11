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
    <title>Bit Trader</title>
    <meta name="description" content="Bit Trader">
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
                    <a href="my-settings" class="headerButton">
                        <span class="btn btn-primary"><?php echo $user_balance;?>$</span>
                    </a>
                </div>
            </div>
    <!-- Header End -->
    <br> <br>
   
                        <div id="appCapsule">
 <h2><?php echo translate('Deposit History'); ?></h2>
 <div class="container" style="
    display: flex;
    justify-content: space-around;
    flex-wrap: nowrap;
    flex-direction: row;
    gap: 15px;
    border: 1px solid;
    border-radius: 34px;
    padding: 4px;
">
     <div><?php echo translate('Amount'); ?></div>
      <div><?php echo translate('Date'); ?></div>
      <div><?php echo translate('Status'); ?></div>
 </div>
                                	<?php  

								        $lvlresdb = $spexcon->query("SELECT * FROM payments WHERE user='".$user_name."' ORDER BY id DESC ");

								        $lvlrows  = mysqli_num_rows($lvlresdb);

								        if ($lvlrows<1) {

								       		echo "<div class='list-group-item text-center py-2 text-opac' style='color:white;'>"; echo translate('Bilgi Tespit Edilemedi'); echo "</div>";

								        } else {

								        ?>
								         

								       
								        			
								        			<?php  

								        			foreach ($lvlresdb as $lvlfetch) {

								        				$pays    = htmlspecialchars($lvlfetch['pay']);
								        				$status  = htmlspecialchars($lvlfetch['status']);
								        				$dates   = htmlspecialchars($lvlfetch['tarih']);

													    $cevir = strtotime($dates,strtotime($dates));
													    $deathdate = date("Y-m-d",$cevir);

													    if ($status=="islem") {
													    	$stat = '<span class="badge rounded-pill btn-warning" style="color:white;">'.translate('Processing').'</span>';
													    } elseif ($status=="onay") {
													    	$stat = '<span class="badge rounded-pill btn-success" style="color:white;">'.translate('Approved').'</span>';
													    } elseif ($status=="red") {
													    	$stat = '<span class="badge rounded-pill btn-danger" style="color:white;">'.translate('REJECTION').'</span>';
													    }

								        				echo "

      
        <div class='section mt-2'>
            <div class='section-title'></div>
            <div class='transactions'>
          
                <div class='item'>
                    <div class='detail'>
                   <strong>$pays</strong>
                   </div>
                        <div class='detail'>
                            <strong>$deathdate</strong> 
                        </div>
                    
                    <div class='detail'>
                        <strong>$stat</strong>
                    </div>
             </div>

            </div>
        </div>";

								        			}

								        			?>

								        	

								    	<?php } ?>
                                   
                                </div>
                               

                                   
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
        <a href="my-payments-history" class="item">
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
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
<!-- Header -->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#000000">
    <title>Viyotrader</title>
    <meta name="description" content="Bit Trader">
    <meta name="keywords"
        content="bootstrap, wallet, banking, fintech mobile template, cordova, phonegap, mobile, html, responsive" />
    <link rel="icon" type="image/png" href="assets/img/favicon.png" sizes="32x32">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/logo.png">
    <link rel="stylesheet" href="assets/css/style2.css">
    <link rel="manifest" href="__manifest.json">
    <link href="https://unpkg.com/ionicons@4.5.10-0/dist/css/ionicons.min.css" rel="stylesheet">

</head>
<body>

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
                        <span class="btn btn-primary"><?php echo $user_balance;?> AZN</span>
                    </a>
                </div>
            </div>
    <!-- Header End -->
   
    
   <style>
       .table td, .table th {
           
           padding:6px;
           width:100%;
           max-width:100%;
       }
   </style>

    <br><br><br>

        <div class="main-container container">

  

            <div class="row">
                <div class="col align-self-center">
                    <h5 class="mb-0" style="text-align: left;"><?php echo translate('Mənim istinad kodum'); ?></h5>
                </div>
                <div class="col-auto pe-3">
                    <a href="#" onclick="copy1();" class="link text-color-theme"><svg fill="none" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="
    color: green;
">
    <path d="M12.1221 15.436L12.1221 3.39502" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
    <path d="M15.0381 12.5083L12.1221 15.4363L9.20609 12.5083" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
    <path d="M16.7551 8.12793H17.6881C19.7231 8.12793 21.3721 9.77693 21.3721 11.8129V16.6969C21.3721 18.7269 19.7271 20.3719 17.6971 20.3719L6.55707 20.3719C4.52207 20.3719 2.87207 18.7219 2.87207 16.6869V11.8019C2.87207 9.77293 4.51807 8.12793 6.54707 8.12793L7.48907 8.12793" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
  </svg></a>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="form-group">
                        <input type="text" id="refcode" class="form-control" disabled id="couponcode" style="
    color: #adadad;
    border-radius: 12px;
    background-color: #03010800;
    box-shadow: 0px 0px 2px 1px #1c074e;
    border: none;
"
                            value="<?php echo $user_ref_code ?>">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col align-self-center">
                    <h5 class="mb-0" style="text-align: left;"><?php echo translate('Mənim istinad keçidim'); ?></h5>
                </div>
                <div class="col-auto pe-3">
                    <a href="#" onclick="copy2();" class="link text-color-theme"><svg fill="none" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="
    color: green;
">
    <path d="M12.1221 15.436L12.1221 3.39502" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
    <path d="M15.0381 12.5083L12.1221 15.4363L9.20609 12.5083" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
    <path d="M16.7551 8.12793H17.6881C19.7231 8.12793 21.3721 9.77693 21.3721 11.8129V16.6969C21.3721 18.7269 19.7271 20.3719 17.6971 20.3719L6.55707 20.3719C4.52207 20.3719 2.87207 18.7219 2.87207 16.6869V11.8019C2.87207 9.77293 4.51807 8.12793 6.54707 8.12793L7.48907 8.12793" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
  </svg></a>
                </div>
            </div>
            <div class="row">
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="form-group">
                        <input type="text" id="reflink" class="form-control" disabled id="couponcode" placeholder="<?php echo translate('Reference link'); ?> " style="
    font-size: 14px;
    color: #adadad;
    border-radius: 12px;
    background-color: #03010800;
    box-shadow: 0px 0px 2px 1px #1c074e;
    border: none;
"
                            value="<?php echo $link; ?>">
                    </div>
                </div>
            </div>

            <script>
                

            function copy1(elemanID){
                  var cop = document.createElement("div");
                  cop.setAttribute("contentEditable", true);
                  cop.innerHTML = document.getElementById('refcode').value;
                  cop.setAttribute("onfocus", "document.execCommand('selectAll',false,null)"); 
                  document.body.appendChild(cop);
                  cop.focus();
                  document.execCommand("copy");
                  document.body.removeChild(cop);
                  swal('','Kopyalandı','info',);
            }


            function copy2(elemanID){
                  var cop = document.createElement("div");
                  cop.setAttribute("contentEditable", true);
                  cop.innerHTML = document.getElementById('reflink').value;
                  cop.setAttribute("onfocus", "document.execCommand('selectAll',false,null)"); 
                  document.body.appendChild(cop);
                  cop.focus();
                  document.execCommand("copy");
                  document.body.removeChild(cop);
                  swal('','Kopyalandı','info',);
            }


            </script>


            <div class="row">
                <div class="col align-self-center">
                    <h5 class="mb-0" style="text-align: left; padding-top: 8px;padding-bottom: 7px;"><?php echo translate('Mənim istinadlarım'); ?></h5>
                </div>
            </div>
            <div class="container">
                
            <div class="row">

           
           <?php
$lvlresdb = $spexcon->query("SELECT * FROM ref WHERE ref_s='".$user_name."' ORDER BY id DESC ");
$lvlrows = mysqli_num_rows($lvlresdb);

if ($lvlrows < 1) {
    echo "<div class='list-group-item text-center py-2 text-opac' style='color: #adadad;border-radius: 12px;background-color: #03010800;box-shadow: 0px 0px 12px 3px #1c074e;border: none;'>"; echo translate('Heç bir məlumat aşkarlanmadı'); echo "</div>";
} else {
?>
<div class="responsive-table list-group list-group-flush bg-none rounded-0">
    <table class="table">
        <thead>
            <th><?php echo translate('İstinad'); ?></th>
            <th><?php echo translate('Gəlir'); ?></th>
            
             <th><?php echo translate('Doldurma'); ?></th>
        </thead>
        <tbody>
            <?php
            foreach ($lvlresdb as $lvlfetch) {
                $pays = htmlspecialchars($lvlfetch['ref_o']);
                $status = htmlspecialchars($lvlfetch['amount']);
             

                $payTotal = 0;
                $payRes = $spexcon->query("SELECT SUM(pay) AS total FROM payments WHERE user='$pays' AND status='onay'");
                $payRow = mysqli_fetch_assoc($payRes);
                if ($payRow['total'] != null) {
                    $payTotal = $payRow['total'];
                }

                echo "<tr>
                        <td style='color:grey;'>$pays</td>
                        <td style='color:grey;'>$status AZN</td>
                       
                        <td style='color:grey;'>$payTotal AZN</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<?php } ?>


            </div></div>

    </div>

    <br><br>



    <!-- Menubar -->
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
        <a href="my-team" class="item active">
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

<?php require __DIR__ . '/footer.php'; ?>
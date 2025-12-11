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
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  <div class="d-flex justify-content-center align-items-center w-100 h-100 mb-show-2">
<div class="d-flex p-2 mb-show-3" style="width: 40rem;">
    <div class="rounded p-2 mb-menu shadow" style="height: 20rem; width: 30rem; background-color: #1d1f35;">
        <div class="d-flex align-items-center">    
            <img class="rounded-circle no-select shadow" style="height: 4.5rem; width: 4.5rem; margin-right: 2rem;" src="https://www.emojiall.com/images/240/skype/1f381.png">
            <h2 style="color: #e31836;"><?php echo translate('Mükafat kodu'); ?></h2>
        </div>
        <p class="p-2"><?php echo translate('Açmaq üçün yuxarıdakı şəklin üzərinə klikləyin'); ?></p><bn>
    </div>
    <div class="mb-show arrow-triangle left" style="background-color: #1d1f35;"></div>
</div>
<svg id="seed" class="seedEfct mb-seed" style="margin-bottom: 5rem; min-height: 300px; min-width: 300px;" xmlns="http://www.w3.org/2000/svg" width="300px" height="300px" viewBox="0.004 0 64 64"><path d="M63.04 39.741c-4.274 17.143-21.638 27.575-38.783 23.301C7.12 58.768-3.313 41.404.962 24.262 5.234 7.117 22.597-3.317 39.737.957c17.144 4.274 27.576 21.64 23.302 38.784z" fill="#f7931a"/><path d="M46.11 27.441c.636-4.258-2.606-6.547-7.039-8.074l1.438-5.768-3.512-.875-1.4 5.616c-.922-.23-1.87-.447-2.812-.662l1.41-5.653-3.509-.875-1.439 5.766c-.764-.174-1.514-.346-2.242-.527l.004-.018-4.842-1.209-.934 3.75s2.605.597 2.55.634c1.422.355 1.68 1.296 1.636 2.042l-1.638 6.571c.098.025.225.061.365.117l-.37-.092-2.297 9.205c-.174.432-.615 1.08-1.609.834.035.051-2.552-.637-2.552-.637l-1.743 4.02 4.57 1.139c.85.213 1.683.436 2.502.646l-1.453 5.835 3.507.875 1.44-5.772c.957.26 1.887.5 2.797.726L27.504 50.8l3.511.875 1.453-5.823c5.987 1.133 10.49.676 12.383-4.738 1.527-4.36-.075-6.875-3.225-8.516 2.294-.531 4.022-2.04 4.483-5.157zM38.087 38.69c-1.086 4.36-8.426 2.004-10.807 1.412l1.928-7.729c2.38.594 10.011 1.77 8.88 6.317zm1.085-11.312c-.99 3.966-7.1 1.951-9.083 1.457l1.748-7.01c1.983.494 8.367 1.416 7.335 5.553z" fill="#ffffff"/></svg>
</div>
<div class="py-3"></div>




<script type="text/javascript">
    $('#seed').on('click', function() {
        $('#popup').modal('show');
    });
</script>
<div class="modal fade" id="popup">
            <div class="w-100 h-100 absolute d-flex align-items-center justify-content-center">
            <div class="modal-dialog h-100 w-100 d-flex m-0 align-items-center justify-content-center">
                <div class="modal-content" style="border-radius: 20px; border: unset; width: 90%;">

                            <button type="button" class="close btn btn-sm btn-close position-absolute" style="right: 10px; top: 10px; z-index: 9999;" data-bs-dismiss="modal"></button>
                        <div class="modal-body">
                                <h1><div align="center"><p><?php echo translate('Mükafat kodu'); ?></p> </div></h1>
                                <div class="form-group d-flex align-items-center justify-content-center" style="height:auto; min-height: 5rem;">
                                <div align="center">
                                    <form method="POST">
                                      <label for="code" class="label fs-6 fw-norma"><?php echo translate('daxil edin'); ?></label>
                                      <input class="form-control special-input mt-1 mb-input" style="width: 22rem;" type="text" name="code" placeholder="<?php echo translate('mükafat kodunu daxil edin'); ?>" required>
                                        <input class="spbtn mt-1" type="submit" name="checkcode" value="<?php echo translate('Təqdim'); ?>">
                                    </form>
                                </div>
                                </div>
                        
                        </div>
                </div>
            </div>
           </div>
</div>

<style>
     .special-input {
        background-color: #00000070 !important;
        border-radius: 5px !important;
        border: solid 1px #353535 !important;
        padding-left: 5px !important;
    }
    .special-input:focus {
        border: solid 1px #0d6efd !important;
    }
    
    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }
    
    /* Firefox */
    input[type=number] {
      -moz-appearance: textfield;
    }
    html, body {
        height: 100%;
        width: 100%;
    }
    
    .page-wrapper {
        height: 100% !important;
    }
</style>
   <style>
 .btn-close {
     color: white!important;
 }  
 
 .btn-close:hover {
     color:whitesmoke!important;
 }
  
    .spbtn {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 13rem;
  height: 3rem;
  background-size: 300% 300%;
  backdrop-filter: blur(1rem);
  border-radius: 5rem;
  transition: 0.5s;
  animation: gradient_301 5s ease infinite;
  border: double 4px transparent;
  background-image: linear-gradient(137.48deg, #36ff4c 10%,#4e9927 45%, #1c9d20 67%, #4ceb25 87%);
  background-origin: border-box;
  background-clip: content-box, border-box;
}

#container-stars {
  position: absolute;
  z-index: -1;
  width: 100%;
  height: 100%;
  overflow: hidden;
  transition: 0.5s;
  backdrop-filter: blur(1rem);
  border-radius: 5rem;
}

.strong {
  z-index: 2;
  font-family: 'Avalors Personal Use';
  font-size: 12px;
  letter-spacing: 5px;
  color: #FFFFFF;
  text-shadow: 0 0 4px white;
}

#glow {
  position: absolute;
  display: flex;
  width: 12rem;
}

.circle {
  width: 100%;
  height: 30px;
  filter: blur(2rem);
  animation: pulse_3011 4s infinite;
  z-index: -1;
}

.circle:nth-of-type(1) {
  background: rgba(254, 83, 186, 0.636);
}

.circle:nth-of-type(2) {
  background: rgba(142, 81, 234, 0.704);
}

.spbtn:hover #container-stars {
  z-index: 1;
  background-color: #212121;
}

.spbtn:hover {
  transform: scale(1.1)
}

.spbtn:active {
  border: double 4px #FE53BB;
  background-origin: border-box;
  background-clip: content-box, border-box;
  animation: none;
}

.spbtn:active .circle {
  background: #FE53BB;
}

#stars {
  position: relative;
  background: transparent;
  width: 200rem;
  height: 200rem;
}

#stars::after {
  content: "";
  position: absolute;
  top: -10rem;
  left: -100rem;
  width: 100%;
  height: 100%;
  animation: animStarRotate 90s linear infinite;
}

#stars::after {
  background-image: radial-gradient(#ffffff 1px, transparent 1%);
  background-size: 50px 50px;
}

#stars::before {
  content: "";
  position: absolute;
  top: 0;
  left: -50%;
  width: 170%;
  height: 500%;
  animation: animStar 60s linear infinite;
}

#stars::before {
  background-image: radial-gradient(#ffffff 1px, transparent 1%);
  background-size: 50px 50px;
  opacity: 0.5;
}

@keyframes animStar {
  from {
    transform: translateY(0);
  }

  to {
    transform: translateY(-135rem);
  }
}

@keyframes animStarRotate {
  from {
    transform: rotate(360deg);
  }

  to {
    transform: rotate(0);
  }
}

@keyframes gradient_301 {
  0% {
    background-position: 0% 50%;
  }

  50% {
    background-position: 100% 50%;
  }

  100% {
    background-position: 0% 50%;
  }
}

@keyframes pulse_3011 {
  0% {
    transform: scale(0.75);
    box-shadow: 0 0 0 0 rgba(0, 0, 0, 0.7);
  }

  70% {
    transform: scale(1);
    box-shadow: 0 0 0 10px rgba(0, 0, 0, 0);
  }

  100% {
    transform: scale(0.75);
    box-shadow: 0 0 0 0 rgba(0, 0, 0, 0);
  }
}
</style>
<style>
    .arrow-triangle {
  position: relative;
  background-color: white;
  text-align: left;
  position: relative;
  right: 1rem;
}

.arrow-triangle:before,
.arrow-triangle:after {
  content: '';
  position: absolute;
  background-color: inherit;
}

.arrow-triangle,
.arrow-triangle:before,
.arrow-triangle:after {
  width:  2em;
  height: 2em;
  border-top-right-radius: 30%;
}

.arrow-triangle.left {
  transform: rotate(-90deg) skewX(0deg) scale(1,.866);
}

.arrow-triangle:before {
  transform: rotate(-135deg) skewX(-45deg) scale(1.414,.707) translate(0,-50%);
}

.arrow-triangle:after {
  transform: rotate(135deg) skewY(-45deg) scale(.707,1.414) translate(50%);
}

</style>
<style>
    html, body {
        height: 100%;
    }
    
    .page-wrapper {
        height: 100%;
    }
    
    .seedEfct {
        cursor: pointer;
        transition: 0.3s all ease-in-out;
    }
    
    .seedEfct:hover {
        transform: rotate(20deg);
        filter: drop-shadow(0px 0px 25px #f7931a) hue-rotate(0deg);
        scale: 1.05;
    }
    
@media only screen and (max-width: 850px) {
  .mb-show {
    display: none;
  }
  
  .mb-show-2 {
      display: flex;
      flex-direction: column-reverse!important;
  }
  
  .mb-show-3 {
      width: auto!important;
  }
  .mb-seed {
      margin-bottom: 2rem!important;
  }
}


@media only screen and (max-width: 500px) {
    .mb-menu {
        width: auto!important;
        height: auto!important;
    }
    .mb-input {
        width: auto!important;
    }
}
</style>

<div class="py-3"></div>

  
  
  
  
  
  
  
  
  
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
    </body>

</html>
    <?php 
    if ($_POST['checkcode']) {
            $CodePost = htmlspecialchars($_POST['code']);
        
            $datacode = $spexcon->query("SELECT * FROM codes WHERE code='".$CodePost."'");
            $dataRow = $datacode->fetch_assoc();

            $datalog = $spexcon->query("SELECT * FROM codes_logs WHERE code_id='".$dataRow['id']."'");

            $usercontrol = $spexcon->query("SELECT * FROM `users` WHERE `user` = '".$user_name."'");
            $userRow = $usercontrol->fetch_assoc();

            
             if (!$datacode->num_rows > 0) {
                // Kupon kodu veritabanında bulunamadı, hata mesajını gösterin
                echo '<script>
                        var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
                                            \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                                                \'<div class="modal-content">\'+
                                                        \'<div id="alertModalLabel" align="center"><p style="color: #e31836; font-size: 1.25rem; font-weight: bold;">'; echo translate('Xəbərdarlıq'); echo '</p> </div>\'+
                                                        \'<p>'; echo translate('Mükafat kodu müvcud deyil'); echo '</p>\'+
                                                    \'</div>\'+
                                                \'</div>\'+
                                            \'</div>\'+
                                        \'</div>\';
                        $("body").append(alertModal);
                        $("#alertModal").modal("show");
                    </script>';
                    return;
            } 
                 
                 
                 
            if($dataRow['status'] == 2) {
                // Kupon kodu devredışı, hata mesajını gösterin
                echo '<script>
                        var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
                                            \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                                                \'<div class="modal-content">\'+
                                                        \'<div id="alertModalLabel" align="center"><p style="color: #e31836; font-size: 1.25rem; font-weight: bold;">'; echo translate('Uyarı'); echo '</p> </div>\'+
                                                        \'<p>'; echo translate('Mükafat kodu istifadə etmək üçün uyğun deyil'); echo '</p>\'+
                                                    \'</div>\'+
                                                \'</div>\'+
                                            \'</div>\'+
                                        \'</div>\';
                        $("body").append(alertModal);
                        $("#alertModal").modal("show");
                    </script>';
                    return;
            }
            
            if($dataRow['limit'] == $dataRow['used']) {
                // Kupon kodu kullanma sınıra ulaşmışsa, hata mesajını gösterin
                echo '<script>
                        var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
                                            \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                                                \'<div class="modal-content">\'+
                                                        \'<div id="alertModalLabel" align="center"><p style="color: #e31836; font-size: 1.25rem; font-weight: bold;">'; echo translate('Xəbərdarlıq'); echo '</p> </div>\'+
                                                        \'<p>'; echo translate('Müafat kodu artıq istifadə edilib'); echo '</p>\'+
                                                    \'</div>\'+
                                                \'</div>\'+
                                            \'</div>\'+
                                        \'</div>\';
                        $("body").append(alertModal);
                        $("#alertModal").modal("show");
                    </script>';
                    return;
            }
            
            while ($datalogRow = $datalog->fetch_assoc()) {
            if ($datalogRow['user_id'] == $userRow['id']) {
                echo '<script>
                    var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
                                        \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                                            \'<div class="modal-content">\'+
                                                    \'<div id="alertModalLabel" align="center"><p style="color: #e31836; font-size: 1.25rem; font-weight: bold;">'; echo translate('Uyarı'); echo '</p> </div>\'+
                                                    \'<p>'; echo translate('Bu kod istifadə edilmişdir.'); echo '</p>\'+
                                                \'</div>\'+
                                            \'</div>\'+
                                        \'</div>\'+
                                    \'</div>\';
                $("body").append(alertModal);
                $("#alertModal").modal("show");
                 </script>';
                 return;
            }
        }
            
            $updatecode =  $spexcon->query("UPDATE codes set `used`='+1' WHERE id='".$dataRow['id']."'");
            $updateuser = $spexcon->query("UPDATE users SET balance = balance + '".$dataRow['amount']."' WHERE id = '".$userRow['id']."'");
            $addnew =  $spexcon->query("INSERT INTO `codes_logs`(`code_id`, `user_id`, `amount`) VALUES ('".$dataRow['id']."','".$userRow['id']."','".$dataRow['amount']."')");
            $formatmoney = number_format($dataRow['amount'], 2, '.', '');
            if ($addnew) {
                    echo '<script>
                        var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
                                            \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                                                \'<div class="modal-content">\'+
                                                        \'<div id="alertModalLabel" align="center"><p style="color: green; font-size: 1.25rem; font-weight: bold;">'; echo translate('Mükafat uğurla alındı!'); echo '</p> </div>\'+
                                                        \'<p>'; echo translate('Balans hesabınıza'); echo ' '.$formatmoney.' '; echo translate('AZN  mükafat əlavə olundu'); echo '</p>\'+
                                                    \'</div>\'+
                                                \'</div>\'+
                                            \'</div>\'+
                                        \'</div>\';
                        $("body").append(alertModal);
                        $("#alertModal").modal("show");
                    </script>';
            }
        exit;       
    }
    ?>
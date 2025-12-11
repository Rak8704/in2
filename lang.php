<?php require __DIR__ . '/header.php'; ?>

<?php
session_start();

if (isset($_SESSION['username'])) {
  // Kullanıcı oturum açmıştır.
} else {
  header('Location: login.php');
  exit;
}
?>
 <?php
    // language.php dosyasını dahil edin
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
 
.hoverefct, .hoverefct div {
    transition: all 0.2s ease-in-out;
} 
 
.hoverefct:hover {
    transform: translateY(-5px);
    color: #7887ff;
}

.hoverefct:hover div {
    background-color: #303153!important;
}

.selected {
    border: solid 2px steelblue;
}

.selected::before {
    content: "";
    height: 0.7rem;
    width: 0.7rem;
    position: absolute;
    background: #879bff;
    border-radius: 100%;
    left: 5px;
    top: 5px;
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
  

 <!-- Dil değiştirme mekanizmasını ekleyin -->
<div class="d-flex flex-wrap p-4 gap-4 py-md-5">
    <!-- İngilizce -->
    <a class="hoverefct <?php if ($current_lang === 'en') { echo 'selected'; } ?>" href="?lang=en" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/gb.png">
            English
        </div>
    </a>
<!-- Türkçe -->
    <a class="hoverefct <?php if ($current_lang === 'tr') { echo 'selected'; } ?>" href="?lang=tr" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/tr.png">
            Turkish
        </div>
    </a>
    <!-- İspanyolca -->
    <a class="hoverefct <?php if ($current_lang === 'az') { echo 'selected'; } ?>" href="?lang=az" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/az.png">
            Azerbaijan
        </div>
    </a>

    <!-- Arapça -->
    <a class="hoverefct <?php if ($current_lang === 'ar') { echo 'selected'; } ?>" href="?lang=ar" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/ae.png">
            العربية
        </div>
    </a>

    <!-- Hintçe -->
    <a class="hoverefct <?php if ($current_lang === 'hi') { echo 'selected'; } ?>" href="?lang=hi" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/in.png">
            हिन्दी
        </div>
    </a>

    <!-- Çince -->
    <a class="hoverefct <?php if ($current_lang === 'zh') { echo 'selected'; } ?>" href="?lang=zh" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/cn.png">
            中文
        </div>
    </a>

    <!-- Urduca -->
    <a class="hoverefct <?php if ($current_lang === 'ur') { echo 'selected'; } ?>" href="?lang=ur" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/pk.png">
            اردو
        </div>
    </a>

    <!-- Farsça -->
    <a class="hoverefct <?php if ($current_lang === 'fa') { echo 'selected'; } ?>" href="?lang=fa" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/ir.png">
            فارسی
        </div>
    </a>

    <!-- Portekizce -->
    <a class="hoverefct <?php if ($current_lang === 'pt') { echo 'selected'; } ?>" href="?lang=pt" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/pt.png">
            Português
        </div>
    </a>

    <!-- Bengalce -->
    <a class="hoverefct <?php if ($current_lang === 'bn') { echo 'selected'; } ?>" href="?lang=bn" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/bd.png">
            বাংলা
        </div>
    </a>

    <!-- Rusça -->
    <a class="hoverefct <?php if ($current_lang === 'ru') { echo 'selected'; } ?>" href="?lang=ru" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/ru.png">
            Русский
        </div>
    </a>

    <!-- Japonca -->
    <a class="hoverefct <?php if ($current_lang === 'ja') { echo 'selected'; } ?>" href="?lang=ja" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/jp.png">
            日本語
        </div>
    </a>

    <!-- Javanca -->
    <a class="hoverefct <?php if ($current_lang === 'jv') { echo 'selected'; } ?>" href="?lang=jv" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/id.png">
            Basa Jawa
        </div>
    </a>

    <!-- Fransızca -->
    <a class="hoverefct <?php if ($current_lang === 'fr') { echo 'selected'; } ?>" href="?lang=fr" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/fr.png">
            Français
        </div>
    </a>

    <!-- Almanca -->
    <a class="hoverefct <?php if ($current_lang === 'de') { echo 'selected'; } ?>" href="?lang=de" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/de.png">
            Deutsch
        </div>
    </a>

    <!-- Joruba dili -->
    <a class="hoverefct <?php if ($current_lang === 'yo') { echo 'selected'; } ?>" href="?lang=yo" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/ng.png">
            Yorùbá
        </div>
    </a>

    <!-- Türkçe -->
    <a class="hoverefct <?php if ($current_lang === 'tr') { echo 'selected'; } ?>" href="?lang=tr" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/tr.png">
            Turkish
        </div>
    </a>

    <!-- Korece -->
    <a class="hoverefct <?php if ($current_lang === 'ko') { echo 'selected'; } ?>" href="?lang=ko" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/kr.png">
            한국어
        </div>
    </a>

    <!-- İtalyanca -->
    <a class="hoverefct <?php if ($current_lang === 'it') { echo 'selected'; } ?>" href="?lang=it" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/it.png">
            Italiano
        </div>
    </a>

    <!-- Tamilce -->
    <a class="hoverefct <?php if ($current_lang === 'ta') { echo 'selected'; } ?>" href="?lang=ta" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/in.png">
            தமிழ்
        </div>
    </a>

    <!-- Malayca -->
    <a class="hoverefct <?php if ($current_lang === 'ms') { echo 'selected'; } ?>" href="?lang=ms" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/my.png">
            Bahasa Melayu
        </div>
    </a>

    <!-- Vietnamca -->
    <a class="hoverefct <?php if ($current_lang === 'vi') { echo 'selected'; } ?>" href="?lang=vi" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/vn.png">
            Tiếng Việt
        </div>
    </a>

    <!-- Marathi -->
    <a class="hoverefct <?php if ($current_lang === 'mr') { echo 'selected'; } ?>" href="?lang=mr" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/in.png">
            मराठी
        </div>
    </a>

    <!-- Telugu -->
    <a class="hoverefct <?php if ($current_lang === 'te') { echo 'selected'; } ?>" href="?lang=te" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/in.png">
            తెలుగు
        </div>
    </a>

    <!-- Urduca -->
    <a class="hoverefct <?php if ($current_lang === 'ur') { echo 'selected'; } ?>" href="?lang=ur" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/pk.png">
            اردو
        </div>
    </a>

    <!-- Oksitanca -->
    <a class="hoverefct <?php if ($current_lang === 'oc') { echo 'selected'; } ?>" href="?lang=oc" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/fr.png">
            Occitan
        </div>
    </a>

    <!-- Ukraynaca -->
    <a class="hoverefct <?php if ($current_lang === 'uk') { echo 'selected'; } ?>" href="?lang=uk" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/ua.png">
            Українська
        </div>
    </a>

    <!-- Fince -->
    <a class="hoverefct <?php if ($current_lang === 'fi') { echo 'selected'; } ?>" href="?lang=fi" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/fi.png">
            Suomi
        </div>
    </a>

    <!-- Felemenkçe -->
    <a class="hoverefct <?php if ($current_lang === 'nl') { echo 'selected'; } ?>" href="?lang=nl" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/nl.png">
            Nederlands
        </div>
    </a>

    <!-- Kanada Fransızcası -->
    <a class="hoverefct <?php if ($current_lang === 'fr-ca') { echo 'selected'; } ?>" href="?lang=fr-ca" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/ca.png">
            Français (Canada)
        </div>
    </a>

    <!-- Polonyaca -->
    <a class="hoverefct <?php if ($current_lang === 'pl') { echo 'selected'; } ?>" href="?lang=pl" style="position: relative;">
        <div class="rounded-3 d-flex align-items-center justify-content-center" style="height: 4rem; width: 12rem; background-color:#24253f;">
            <img class="rounded me-3" width="64" height="64" src="https://flagcdn.com/h60/pl.png">
            Polski
        </div>
    </a>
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
<?php
    require_once('language.php');
?>
<!doctype html>
<html lang="en">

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
  
    <link rel="stylesheet" href="assets/css/style2.css">
    <link rel="manifest" href="__manifest.json">
</head>
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
<?php require __DIR__ . '/app/header.php'; ?>

    <?php  

    $refs = htmlspecialchars($_GET['refcode']);

    if ($_POST['register']) {

        $username   = htmlspecialchars($_POST['user']);
        $phone      = htmlspecialchars($_POST['phone']);
        $password   = htmlspecialchars($_POST['pass']);
        $password2  = htmlspecialchars($_POST['pass2']);
        $refcode    = htmlspecialchars($_POST['ref']);

        $harfler="ABCDEFGHIJKLMNOPRSTVYZ";
        $harf_say=mb_strlen($harfler)-1;
        $harf_sec=mt_rand(0,$harf_say);
        $fa = mb_substr($harfler,$harf_sec,3);
        $fs = mb_substr($harfler,$harf_sec,3);
        $refkodu = $fa.mt_rand(1000000,9999999).$fs;

        $strlenght  = mb_strlen($phone);

        $tara1   = $spexcon->query("SELECT * FROM users WHERE user='".$username."' ");
        $numrow1 = mysqli_num_rows($tara1);

        $tara2   = $spexcon->query("SELECT * FROM users WHERE phone='".$phone."' ");
        $numrow2 = mysqli_num_rows($tara2);

        $tara3   = $spexcon->query("SELECT * FROM users WHERE ip='".$userip."' ");
        $numrow3 = mysqli_num_rows($tara3);

        if ($password==$password2) {

            if ($strlenght>8) {

                if ($numrow3==0) {

                    if ($numrow1==0) {
                    
                        if ($numrow2==0) {
                           
                            $regs = $spexcon->query(" INSERT INTO `users`(`id`, `user`, `pass`, `phone`, `balance`, `ref_code`, `ref_top`, `ref_old`, `usdt`, `ip`, `reg_date`) VALUES (NULL,'".$username."','".$password."','".$phone."','0','".$refkodu."','0','".$refcode."','','".$userip."',current_timestamp()) ");

                            $refdenuser = $spexcon->query("SELECT * FROM users WHERE ref_code='".$refcode."'");

                            foreach ($refdenuser as $refdenuserx) {
                                $refuser = htmlspecialchars($refdenuserx['user']);
                                $reftopl = htmlspecialchars($refdenuserx['ref_top']);
                            }

                            if ($regbonus>0) {
                                $updatebalancex1 = $spexcon->query("UPDATE users SET `balance`=balance+'".$regbonus."' WHERE user='".$username."' ");
                                $insertuserlogx1 = $spexcon->query("INSERT INTO `logs`(`id`, `user`, `type`, `amount`, `tarih`) VALUES (NULL,'".$username."','Registration Bonus','".$regbonus."',current_timestamp())");
                            }

                            if ($refbonus>0) {
                                if ($reflimit>=$reftopl) {
                                    $updatebalancex2 = $spexcon->query("UPDATE users SET `balance`=balance+'".$refbonus."' WHERE user='".$refuser."' ");
                                    $insertuserlogx2 = $spexcon->query("INSERT INTO `logs`(`id`, `user`, `type`, `amount`, `tarih`) VALUES (NULL,'".$refuser."','Referral Bonus','".$refbonus."',current_timestamp())");
                                }
                            }

                            $refsup = $spexcon->query("INSERT INTO `ref`(`id`, `ref_s`, `ref_o`, `amount`, `lvl`,  `tarih`) VALUES (NULL,'".$refuser."','".$username."','0','0',current_timestamp())");

                        
                            

                            if ($regs) {
                                
                                $_SESSION['userlogin'] = true ;

                                $_SESSION['username']  = "$username";

                                zalert('', translate('Qeydiyyat uğurlu oldu!'),'success');

                                sgo('3','home');

                            } else {

                                zalert('', translate('Qeydiyyat xətası, yenidən cəhd edin.'),'error');
                                
                            }
                            
                        } else {
                            
                            zalert('', translate('Bu telefon nömrəsi qeydiyyatdan keçib.'),'error');

                        }

                    } else {
                    
                        zalert('', translate('Bu hesab adı qeydiyyata aınmışdır.'),'error');

                    }

                } else {

                    zalert('', translate('Bu IP ünvanı artıq qeydiyyatdan keçmişdir.'),'error');

                }
            
            } else {
            
                zalert('', translate('Telefon nömrənizi düzgün formatda daxil edin.'),'error');

            }
                
        } else {

            zalert('', translate('Daxil edilmiş parollar uyğun gəlmir.'),'error');

        }
    
    }


    ?>
<body>

    <!-- loader -->
    <div id="loader">
        <img src="assets/img/bitcoin.png" alt="icon" class="loading-icon">
    </div>
    <!-- * loader -->

    <!-- App Header -->
    <div class="appHeader no-border transparent position-absolute">
        <div class="left">
            <a href="login" class="headerButton goBack">
                 <ion-icon name="arrow-back-circle-sharp" style="font-size: 2.5rem;"></ion-icon>
            </a>
        </div>
        <div class="pageTitle"></div>
     
    </div>
    <!-- * App Header -->

    <!-- App Capsule -->
    <div id="appCapsule">

        <div class="section mt-2 text-center">
            <h1 style="
    COLOR: white;
"><?php echo translate('Qeydiyyatdan keçin'); ?></h1>
            <h4 style="
    COLOR: white;
"><?php echo translate('Hesab Yaradın'); ?></h4>
        </div>
        <div class="section mb-5 p-2">
             <form class="" method="POST">
                <div class="card">
                    <div class="card-body">
                        <div class="form-group basic">
                            <div class="input-wrapper">
                                <label class="label" for="username"><?php echo translate('Hesab adı'); ?></label>
                                <input type="text" name="user" oninput="if(value.length>10)value=value.slice(0,10)" required class="form-control" id="emailaddress" placeholder="<?php echo translate('hesab adınızı daxil edin'); ?>">
                                <i class="clear-input">
                                    <ion-icon name="close-circle"></ion-icon>
                                </i>
                            </div>
                        </div>

                        <div class="form-group basic">
                            <div class="input-wrapper">
                                <label class="label" for="phone"><?php echo translate('Telefon'); ?></label>
                                  <input type="number" name="phone" oninput="if(value.length>11)value=value.slice(0,11)" required class="form-control" id="emailaddress" placeholder="<?php echo translate('mobil nömrənizi daxil edin'); ?>" style="
    color: white;
">
                                <i class="clear-input">
                                    <ion-icon name="close-circle"></ion-icon>
                                </i>
                            </div>
                        </div>

                        <div class="form-group basic">
                            <div class="input-wrapper">
                                <label class="label" for="password1"><?php echo translate('Parol'); ?> </label>
                                <input type="password" name="pass" required class="form-control" id="password"
                                            placeholder="<?php echo translate('parolunuzu daxil edin'); ?>" style="
    color: white;
">
                                <i class="clear-input">
                                    <ion-icon name="close-circle"></ion-icon>
                                </i>
                            </div>
                        </div>
                            <div class="form-group basic">
                            <div class="input-wrapper">
                                <label class="label" for="password2"><?php echo translate('Təkrar parol'); ?></label>
                                <input type="password" name="pass2" required class="form-control" id="password"
                                            placeholder="<?php echo translate('təkrar parolunuzu daxil edin'); ?>" style="
    color: white;
">
                                <i class="clear-input">
                                    <ion-icon name="close-circle"></ion-icon>
                                </i>
                            </div>
                        </div>
                          <div class="form-group basic">
                            <div class="input-wrapper">
                                <label class="label" for="ref"><?php echo translate('İstinad kodu'); ?>  </label>
                                <input type="text" name="ref" class="form-control" value="<?php echo $refs ?>"
                                            placeholder="<?php echo translate('istinad kodunu daxil edin'); ?>" style="
    color: white;
">
                                <i class="clear-input">
                                    <ion-icon name="close-circle"></ion-icon>
                                </i>
                            </div>
                        </div>
                         
                     
                                
                            </div>
                            
                        </div>

                    </div>
                </div>


                
                </div>

<div class="button">
                    <input type="submit" name="register" class="btn" value="<?php echo translate('Qeydiyyatdan keçin'); ?>"style="background: #6236FF !important;border-color: #6236FF !important;color: #FFF;width: 60%;display: flex;justify-content: center;align-content: center;flex-wrap: wrap;margin: auto;    margin-top: 80px;">
            </form>
        </div>

    </div>
    <!-- * App Capsule -->


   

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
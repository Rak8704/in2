    <script type="text/javascript">
var arrgetbtn=[];
arrgetbtn.push({"title":"","icon":"fwidgethelp-language","link":"https://viyotrader.com/lang.php","target":"_blank","color":"#FFFFFF","background":"#0000ff"});
 var WidGetButtonOptions = {
  id:"43fc2617eac90b5424814daf99ae9f99",
  iconopen:"fwidgethelp-language",
  maintitle:"",
  mainbackground:"#0000ff",
  maincolor:"#FFFFFF",
  pulse:"",
  fasize:"1.57",
  direction:"left",
  position:"rightcentery",
  arrbtn: arrgetbtn
};
(function() {
  var script = document.createElement("script");
  script.type = "text/javascript";
  script.async = true;
  script.src = "https://getbtn.com/widget/index.php?id="+WidGetButtonOptions.id;
  document.getElementsByTagName("head")[0].appendChild(script);
})();</script>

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
    <meta name="description" content="Viyotrader">
    <meta name="keywords"
        content="bootstrap, wallet, banking, fintech mobile template, cordova, phonegap, mobile, html, responsive" />
    <link rel="icon" type="image/png" href="assets/img/viyo.jpg" sizes="32x32">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/viyo.jpg">
    <link rel="stylesheet" href="assets/css/style2.css">
    <link rel="manifest" href="__manifest.json">
    <link href="https://unpkg.com/ionicons@4.5.10-0/dist/css/ionicons.min.css" rel="stylesheet">
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-4G8G1YQ9YZ"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-4G8G1YQ9YZ');
</script>
<style>
    body {
          line-height: 1.4rem;
       
    }
  .error-message {
        display: flex;
        align-items: center;
        justify-content: center;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        padding: 10px;
        background-color: #a70b00;
        color: #ffffff;
        font-weight: bold;
        font-size: 18px;
        border-radius: 8px;
        width: 80%;
    }

    .error-message i {
        margin-right: 5px;
    }
    
    .succes-message {
        display: flex;
        align-items: center;
        justify-content: center;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        padding: 10px;
        background-color: #47a501;
        color: #ffffff;
        font-weight: bold;
        font-size: 18px;
        border-radius: 8px;
        width: 80%;
    }

    .succes-message i {
        margin-right: 5px;
    }
    .popup-container {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            backdrop-filter: blur(3px);
        }

        .popup {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #0b0814;
            padding: 16px;
            border-radius: 5px;
            text-align: center;
            z-index: 10000;
            width: 80%;
        }

        .popup h2 {
            margin-top: 0;
        }

        .popup p {
            margin-bottom: 20px;
        }

        .popup button1 {
            padding: 10px 20px;
            background-color: #0447a9;
            color: #fff;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            margin-left: 10px;
    margin-right: 10px;
        }
         .popup button2 {
            padding: 10px 20px;
            background-color: red;
            color: #fff;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            margin-left: 10px;
    margin-right: 10px;
        }
        
        /* Popup tetikleyici ve ikonun stilini ayarlayalım */
.popup-trigger {
  position: fixed;
  bottom: 20%;
  right: 20px;
  z-index: 9999;
}

.gift-icon {
  display: inline-block;
  width: 40px;
  height: 40px;

  background-image: url("gift-icon.png");
  background-size: cover;
}

/* Popup kutusunun stilini ayarlayalım */
.popupdraw {
  display: none;
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  background-color: #fff;
  padding: 20px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  z-index: 9999;
}
.gift-icon {
            display: inline-block;
            width: 45px;
            height: 45px;
            background-image: url('https://img.icons8.com/color/96/gift--v1.png');
            background-repeat: no-repeat;
            background-size: contain;
            cursor: pointer;
       
            font-weight: bold;
            font-size: 16px;
            color: #FFF;
           animation: bounce 0.5s infinite alternate;
            background-position: center;
            
            
        }
        @keyframes bounce {
  0% {
    transform: translateY(0); /* Başlangıç pozisyonu */
  }
  100% {
    transform: translateY(-15px); /* Bitiş pozisyonu */
  }
}
</style>
</head>
<body>
    <script>
        document.querySelector('.popup-trigger').addEventListener('click', function() {
  document.querySelector('.popup').style.display = 'block';
});

    </script>
 <div class="popup-container" id="popupContainer">
        <div class="popup">
            <h2><?php echo translate('USDT-ni çıxarmaq üçün'); ?></h2>
            <p><?php echo translate('Binance Global Tətbiqindən istifadə edərək investisiyalarınızı və vəsaitlərinizi geri götürün. Saytın pul kisəsinin ünvanı bölməsində Binance Pay ID nömrənizi daxil edin.'); ?></p>
              <a href="https://viyotrader.com/add-bank" target="_blank"><button1>Bağla</button1></a>
            <button2 onclick="closePopup()"><?php echo translate('Yaxın'); ?></button2>
        </div>
    </div>
     <script>
        function showPopup() {
            var lastPopupTime = localStorage.getItem("lastPopupTime");
            if (!lastPopupTime || (Date.now() - lastPopupTime) > 30 * 60 * 1000) {
                var popupContainer = document.getElementById("popupContainer");
                popupContainer.style.display = "block";
                localStorage.setItem("lastPopupTime", Date.now());
            }
        }

        function closePopup() {
            var popupContainer = document.getElementById("popupContainer");
            popupContainer.style.display = "none";
        }

        // Sayfa yüklendiğinde pop-up'ı göstermek için aşağıdaki satırı kullanın
        window.onload = showPopup;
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
                    
<select id="currency" name="currency" onchange="updateBalance()" style="height: 22px;
    width: 65px;
    max-width: 65px;
    background: rgba(22, 17, 41, 0.13);
    border-radius: 16px;
    box-shadow: 0 4px 30px rgb(0 0 0 / 10%);
    backdrop-filter: blur(4.5px);
    -webkit-backdrop-filter: blur(4.5px);
    border: none;">
    <option value="AZN">AZN</option>
    <option value="USDT">USDT</option>
</select>
 <a href="my-settings" class="headerButton">
                        <span class="btn btn-primary"><div id="result"></span></div>
                    </a>

    <?php
    // Kullanıcının bakiyesi (örnek değer)
    $user_balance = $user_balance;
    $price = $price;
    ?>
 <script>
    function updateBalance() {
  var selectedCurrency = document.getElementById("currency").value;
  var userBalance = <?php echo $user_balance; ?>;
  var conversionRate = 1 / 1.70; // Inverse of the conversion rate: 1 AZN = 1 / 1.70 USD
  var convertedBalance = selectedCurrency === "AZN" ? userBalance : userBalance * conversionRate;
  document.getElementById("result").innerHTML = convertedBalance.toFixed(2) + " " + selectedCurrency;
}


        // Sayfa yüklendiğinde bakiyeyi güncelle
        updateBalance();
    </script>
</div>

                </div>
            </div>
    <!-- Header End -->
    
    <!-- Preloader -->
    <div id="preloader" style="display: none;">
        <div class="spinner"></div>
    </div>
    <!-- Preloader end-->
    
   
    <!-- Deposit Action Sheet -->
      <?php  

                if ($_POST['new']) {
                    
                    $_SESSION['type']   = "banka";

                    $_SESSION['amount'] = htmlspecialchars($_POST['try']);

                    go('my-payment-request-details');

                }

                ?>
 <a href="my-settings" class="headerButton">
                        <span class="btn btn-primary"><?php echo $user_balance;?>AZN</span>
                    </a>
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
  
    <!-- Banner End -->
    
    <!-- Page Content -->
    <div class="page-content">
        
        <div class="content-inner pt-0">
            <div class="container fb">
                
                <br><br>
                
                <!-- Dashboard Area -->
                <div class="dashboard-area">
<div id="captioned-gallery">
	<figure class="slider">
		<figure>
			<img src="assets/img/foto1.jpg" alt>
			
		</figure>
		<figure>
			<img src="/assets/img/foto2.jpg" alt>
		
		</figure>
		<figure>
			<img src="assets/images/banner1.jpg" alt>
</figure>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
                    </div>
                    <!-- Features End -->
             
                  <!-- Wallet Footer -->
                <div class="wallet-footer" style="
    padding-top: 20px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
">
                    <div class="item" style="
    flex: 1;
    text-align: center;
">
                   <a href="my-payment-request" class="button" data-bs-toggle="modal" data-bs-target="#depositActionSheet">
                            <div class="icon-wrapper bg-danger" style="
    background: #6236FF;
    width: 48px;
    height: 48px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    color: #fff;
    font-size: 24px;
    margin-bottom: 14px;">
                               <i class="icon ion-md-arrow-round-down"></i>
                            </div>
                            <strong style="
    display: block;
    color: #fff;
    font-weight: 500;
    font-size: 11px;
    line-height: 1.2em;
"><?php echo translate('Doldurun'); ?></strong>
                        </a>
                    </div>
                    
                
                    <div class="item" style="
    flex: 1;
    text-align: center;
">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#withdrawActionSheet">
                            <div class="icon-wrapper" style="
    background: #6236FF;
    width: 48px;
    height: 48px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    color: #fff;
    font-size: 24px;
    margin-bottom: 14px;
">
                               <i class="icon ion-md-arrow-round-up"></i>
                            </div>
                            <strong style="
    display: block;
    color: #fff;
    font-weight: 500;
    font-size: 11px;
    line-height: 1.2em;
"><?php echo translate('Geri çəkilmə'); ?></strong>
                        </a>
                    </div>
                    <div class="item" style="
    flex: 1;
    text-align: center;
">
                        <a href="my-packs" style="
    display: block;
">
                            <div class="icon-wrapper bg-success" style="
    background: #6236FF;
    width: 48px;
    height: 48px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    color: #fff;
    font-size: 24px;
    margin-bottom: 14px;
">
                              <i class="icon ion-md-card"></i>
                            </div>
                            <strong style="
    display: block;
    color: #fff;
    font-weight: 500;
    font-size: 11px;
    line-height: 1.2em;
"><?php echo translate('Paketlərim'); ?></strong>
                        </a>
                    </div>
                    <div class="item" style="
    flex: 1;
    text-align: center;
">
                        <a href="my-team" style="
    display: block;
">
                            <div class="icon-wrapper bg-warning" style="background: #6236FF;width: 48px;height: 48px;display: inline-flex;align-items: center;justify-content: center;border-radius: 10px;color: #fff;font-size: 24px;margin-bottom: 14px;">
                             <i class="icon ion-md-contacts"></i>
                            </div>
                            <strong style="display: block;color: #fff;font-weight: 500;font-size: 11px;line-height: 1.2em;"><?php echo translate('Komandam'); ?></strong>
                        </a>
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
                                    \'<h5 class="modal-title" id="alertModalLabel">Warning</h5>\'+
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
            				var succesMessage = document.createElement("div");
            succesMessage.className = "succes-message";
            
            var succesIcon = document.createElement("i");
            succesIcon.className = "fas fa-check";
            
            var succesMessageText = document.createElement("span");
            succesMessageText.textContent = "'; echo translate('Withdrawal Successful'); echo '";
            
            succesMessage.appendChild(succesIcon);
            succesMessage.appendChild(succesMessageText);
            
            document.body.appendChild(succesMessage);
            
            setTimeout(function() {
                succesMessage.style.display = "none";
            }, 3000);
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
            				var errorMessage = document.createElement("div");
            errorMessage.className = "error-message";
            
            var errorIcon = document.createElement("i");
            errorIcon.className = "fas fa-exclamation-circle";
            
            var errorMessageText = document.createElement("span");
            errorMessageText.textContent = "'; echo translate('Insufficient Balance!'); echo '";
            
            errorMessage.appendChild(errorIcon);
            errorMessage.appendChild(errorMessageText);
            
            document.body.appendChild(errorMessage);
            
            setTimeout(function() {
                errorMessage.style.display = "none";
            }, 2000);
</script>';
                }
            }
        } else {
            // Kullanıcı payments tablosunda yer almıyor veya onaylı değilse uyarı mesajını göster
            echo '
            <script>
            				var errorMessage = document.createElement("div");
            errorMessage.className = "error-message";
            
            var errorIcon = document.createElement("i");
            errorIcon.className = "fas fa-exclamation-circle";
            
            var errorMessageText = document.createElement("span");
            errorMessageText.textContent = "'; echo translate('Please make an investment first!'); echo '";
            
            errorMessage.appendChild(errorIcon);
            errorMessage.appendChild(errorMessageText);
            
            document.body.appendChild(errorMessage);
            
            setTimeout(function() {
                errorMessage.style.display = "none";
            }, 2000);
</script>';
        }
    } else {
        // Kullanıcı repacks tablosunda yer almıyorsa uyarı mesajını göster
        echo '
         <script>
            				var errorMessage = document.createElement("div");
            errorMessage.className = "error-message";
            
            var errorIcon = document.createElement("i");
            errorIcon.className = "fas fa-exclamation-circle";
            
            var errorMessageText = document.createElement("span");
            errorMessageText.textContent = "'; echo translate('Please purchase a package!'); echo '";
            
            errorMessage.appendChild(errorIcon);
            errorMessage.appendChild(errorMessageText);
            
            document.body.appendChild(errorMessage);
            
            setTimeout(function() {
                errorMessage.style.display = "none";
            }, 2000);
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
                                       <input type="number" min="<?php echo $min_cek; ?>" class="form-control" name="try" placeholder="<?php echo translate('Minimum'); ?> <?php echo $min_cek; ?> AZN" required id="password">
                                    <h6><?php echo translate('bank vergi 15%'); ?></h6>
                                    </div>
                                </div>

                                <div class="form-group basic">
                                   <input type="submit" name="cekim" class="btn btn-primary btn-block btn-lg" value="<?php echo translate('Geri çəkilmək'); ?>">
                                </div>  	
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- * Withdraw Action Sheet -->

 <!-- * <a href="lottery2" class="popup-trigger">
    <i class="gift-icon">Lottery</i><div class="icon-inner"></div>
  </a>

  <!-- Yüzen popup içeriği -->
<!--  <div class="popupdraw">-->
  
 <!-- </div>-->
    
 
    <!-- marquee -->
   
<style>
.marquee {
  height: 25px;
  overflow: hidden;
  position: relative;
  justify-items: center;
    text-align: center;
    width: 100%;
    max-width: 100%;
}

.marquee span {
  display: block;
  position: absolute;
  bottom: 0;
  animation: marquee 3s ease-in-out 3s infinite;
  opacity: 0;
  justify-items: center;
    text-align: center;
    width: 100%;
    max-width: 100%;
}

@keyframes marquee {
  0% {
    bottom: 100%;
    opacity: 0;
  }
  10% {
    bottom: 0;
    opacity: 1;
  }
  90% {
    bottom: 0;
    opacity: 1;
  }
  100% {
    bottom: -100%;
    opacity: 0;
  }
}
</style>
<script>
window.addEventListener('DOMContentLoaded', function() {
  var marquee = document.querySelector('.marquee');
  
  function generateRandomText() {
    var characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    var characters2 = 'abcdefghijklmnoprstuyvzxqw';
    var randomChars = '';
    var randomChars2 = '';
    for (var i = 0; i < 1; i++) {
      randomChars += characters.charAt(Math.floor(Math.random() * characters.length));
    }
    for (var i = 0; i < 2; i++) {
      randomChars2 += characters2.charAt(Math.floor(Math.random() * characters2.length));
    }
    var randomAmount = Math.floor(Math.random() * 500) + 1;
    return randomChars + randomChars2 + '*** username made ' + randomAmount + '$ profit';
  }
  
  function updateMessage() {
    var randomText = generateRandomText();
    var span = document.createElement('span');
    span.innerText = randomText;
    marquee.appendChild(span);
    setTimeout(function() {
      marquee.removeChild(span);
    }, 6000);
  }
  
  setInterval(updateMessage, 3000);
});
</script>
<div class="lea" style="
    display: flex;
    padding-left: 5px;
    padding-right: 5px;
    border: 1px solid #161129;
    border-radius: 10px;
    margin: 5px;
    -webkit-box-shadow: 0px 0px 5px 0px rgb(22 17 41);
">
<ion-icon name="trophy" aria-hidden="true" style="
    font-size: 25px;
"></ion-icon>
<div  class="marquee"></div>
<ion-icon name="trophy" aria-hidden="true" style="
    font-size: 25px;
"></ion-icon>
</div>
<!-- marquee -->
    <!-- Page Content End-->
    <?php

include 'home2.php';

?>
<div class="appBottomMenu">
        <a href="home" class="item active">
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


    
</div>
<style>

@keyframes slidy {
0% { left: 0%; }
20% { left: 0%; }
25% { left: -100%; }
45% { left: -100%; }
50% { left: -200%; }
70% { left: -200%; }
75% { left: -300%; }
95% { left: -300%; }
100% { left: -400%; }
}
* {
  box-sizing: border-box;
}
body, figure { 
  margin: 0; 
  font-family: Istok Web, sans-serif;
  font-weight: 100;
  border-radius: 20px;
}
div#captioned-gallery { 
  width: 100%; overflow: hidden; 
  border-radius: 20px;
}
figure.slider { 
  position: relative; width: 500%;
  font-size: 0; animation: 30s slidy infinite; 
  border-radius: 20px;
}
figure.slider figure { 
  width: 20%; height: auto;
  display: inline-block;  position: inherit; 
  border-radius: 20px;
}
figure.slider img { width: 100%; height: 200px; }
figure.slider figure figcaption { 
  position: absolute; bottom: 0;
  color: #fff; width: 100%;
  font-size: 2rem; padding: .6rem; 
  border-radius: 20px;
}
.fb {
    padding-bottom: 25px;
}
</style>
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
     <br>
    <?php include 'partner.php';?>
    <br>
</body>
<?php require __DIR__ . '/footer.php'; ?>
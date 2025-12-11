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
<?php
// Veritabanı bağlantısı
$servername = "localhost";
$username = "viyo3383_db";
$password = "viyo3383_db";
$dbname = "viyo3383_klejagoitjrhfj";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Veritabanına bağlanırken hata oluştu: " . $conn->connect_error);
}

// Kullanıcının adını ve bakiyesini al
$kullaniciAdi = "$user_name"; // Örnek kullanıcı adı

// "repack" tablosunda kullanıcının olup olmadığını kontrol et
$sql = "SELECT COUNT(*) as count FROM repacks WHERE user = '$kullaniciAdi'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $userCount = $row["count"];
} else {
    echo ""; echo translate('Please Login'); echo "";
    $conn->close();
    exit;
}

if ($userCount > 0) {
    // Kullanıcının bakiyesini al
    $sql = "SELECT balance FROM users WHERE user = '$kullaniciAdi'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $bakiye = $row["balance"];
    } else {
        echo ""; echo translate('Please Login'); echo "";
        $conn->close();
        exit;
    }

    // Kullanıcının son ödül alma tarihini al
    $sql = "SELECT datetime_added FROM rewards WHERE user = '$kullaniciAdi' ORDER BY datetime_added DESC LIMIT 1";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $sonOdulTarihi = strtotime($row["datetime_added"]);
        $beklemeSuresi = 24 * 60 * 60; // 24 saatlik bekleme süresi (saniye cinsinden)
        $gecerliTarih = time() - $beklemeSuresi; // Geçerli tarih: Şu andan 24 saat önce
        if ($sonOdulTarihi > $gecerliTarih) {
            $kalanSure = $sonOdulTarihi + $beklemeSuresi - time();
        } else {
            $kalanSure = 0;
        }
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Bakiyeyi güncelle
        $hediyeMiktari = 0.04;
        $yeniBakiye = $bakiye + $hediyeMiktari;
        $sql = "UPDATE users SET balance = '$yeniBakiye' WHERE user = '$kullaniciAdi'";
        if ($conn->query($sql) === TRUE) {
            echo '<script>
                var succesMessage = document.createElement("div");
                succesMessage.className = "succes-message";

                var succesIcon = document.createElement("i");
                succesIcon.className = "fas fa-exclamation-circle";

                var succesMessageText = document.createElement("span");
                succesMessageText.textContent = "0.04 AZN '; echo translate('mükafat qazandınız'); echo '";

                succesMessage.appendChild(succesIcon);
                succesMessage.appendChild(succesMessageText);

                document.body.appendChild(succesMessage);

                setTimeout(function() {
                    succesMessage.style.display = "none";
                }, 3000);
            </script>';
            sgo('3','reward');

            // rewards tablosuna kullanıcının kaydını ekle
            $bugun = date("Y-m-d H:i:s");
            $sql = "INSERT INTO rewards (user, datetime_added) VALUES ('$kullaniciAdi', '$bugun')";
            if ($conn->query($sql) !== TRUE) {
                echo ""; echo translate('Rewards tablosunda hata oluştu:'); echo " " . $conn->error;
            }
        } else {
            echo ""; echo translate('Bakiye güncellenirken hata oluştu:'); echo " " . $conn->error;
        }
    }
} else {
    echo ' <script>
            var errorMessage = document.createElement("div");
            errorMessage.className = "error-message";
            
            var errorIcon = document.createElement("i");
            errorIcon.className = "fas fa-exclamation-circle";
            
            var errorMessageText = document.createElement("span");
            errorMessageText.textContent = "'; echo translate('To get Daily Rewards, you must first purchase packs!"'); echo ';
            
            errorMessage.appendChild(errorIcon);
            errorMessage.appendChild(errorMessageText);
            
            document.body.appendChild(errorMessage);
            
            setTimeout(function() {
                errorMessage.style.display = "none";
            }, 5000);</script>';
}

$conn->close();
?>


<!DOCTYPE html>
<html>
<head>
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
    <link rel="stylesheet" href="/rew.css">
    <link rel="manifest" href="__manifest.json">
    <link href="https://unpkg.com/ionicons@4.5.10-0/dist/css/ionicons.min.css" rel="stylesheet">
    
    <script>
        function hediyeKutusuTiklandi() {
            document.getElementById("hediyeForm").submit();
        }

        // Sayacı güncellemek için bir fonksiyon
        function updateCounter() {
            var counterElement = document.getElementById("counter");
            var remainingTime = parseInt(counterElement.getAttribute("data-remaining-time"));
            if (remainingTime > 0) {
                var hours = Math.floor(remainingTime / 3600);
                var minutes = Math.floor((remainingTime % 3600) / 60);
                var seconds = remainingTime % 60;
                counterElement.innerHTML = "<h4><?php echo translate('Növbəti mükafatı almaq üçün qalan vaxt'); ?> </h4> " + hours + " <?php echo translate('saat'); ?> " + minutes + " <?php echo translate('dəqiqə'); ?> " + seconds + " <?php echo translate('saniyə'); ?>";
                remainingTime--;
                counterElement.setAttribute("data-remaining-time", remainingTime);
                setTimeout(updateCounter, 1000); // 1 saniye sonra sayacı güncelle
            } else {
                counterElement.innerHTML = "<div class='box' onclick='hediyeKutusuTiklandi()'></div><h2><?php echo translate('Hədiyyə qutusu'); ?></h2> <h5><?php echo translate('Hədiyyə qutusuSiz hər gün ziyarət edərək verilən mükafatları toplaya bilərsiniz.'); ?></h5><p> <?php echo translate('Mükafatınızı almaq üçün hədiyyə qutusuna klikləyin.'); ?></p>";
            }
        }

        // Sayfa yüklendiğinde sayacı başlat
        window.onload = function() {
            var remainingTime = parseInt("<?php echo $kalanSure; ?>");
            var counterElement = document.getElementById("counter");
            counterElement.setAttribute("data-remaining-time", remainingTime);
            updateCounter();
        };
        
          $(function() {
  var body = $('#starshine'),
      template = $('.template.shine'),
      stars =  500,
      sparkle = 20;
  
    
  var size = 'small';
  var createStar = function() {
    template.clone().removeAttr('id').css({
      top: (Math.random() * 100) + '%',
      left: (Math.random() * 100) + '%',
      webkitAnimationDelay: (Math.random() * sparkle) + 's',
      mozAnimationDelay: (Math.random() * sparkle) + 's'
    }).addClass(size).appendTo(body);
  };
 
  for(var i = 0; i < stars; i++) {
    if(i % 2 === 0) {
      size = 'small';
    } else if(i % 3 === 0) {
      size = 'medium';
    } else {
      size = 'large';
    }
    
    createStar();
  }
});
    </script>
</head>
<body>
    <div id="loader">
        <img src="assets/img/bitcoin.png" alt="icon" class="loading-icon">
    </div>
<div id="starshine">
    <div class="template shine"></div>
</div>
      <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    <div class="container">
          <!-- Header start -->
     <div class="appHeader" style="background-color: #090a1a;">
                <div class="left">
                    <a href="#" class="headerButton">
                     <img style="width: 134px;" src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/84/Trader-logo.png/800px-Trader-logo.png">
                    </a>
                </div>
                <div class="pageTitle"></div>
                <div class="right">
                    
                        <?php include 'balance.php';?>
                  
                </div>
            </div>
    <!-- Header End -->
    <br> <br>
        <div id="counter" class="counter">
            <?php
            if ($kalanSure > 0) {
                echo "<h4>"; echo translate('Time remaining to receive reward'); echo " </h4>" . gmdate("H\sa i\d s\sn", $kalanSure);
            } else {
                echo "<div class='box' onclick='hediyeKutusuTiklandi()'></div><h2>"; echo translate('Hədiyyə qutusu'); echo "</h2><h5>"; echo translate('Siz hər gün ziyarət edərək verilən mükafatları toplaya bilərsiniz.'); echo "</h5><p>"; echo translate('Mükafatınızı almaq üçün hədiyyə qutusuna klikləyin.'); echo " </p>";
            }
            ?>
        </div>
        <form id="hediyeForm" method="POST" action="">
            <input type="hidden" name="hediyeTiklandi" value="1">
        </form>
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
                <strong><?php echo translate('Paketərim'); ?></strong>
            </div>
        </a>
        <a href="packets" class="item active">
            <div class="col">
                <i class="icon ion-md-cube" style="font-size: 50px;color: #bb3030;"></i>
                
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
    <script>
          $(function() {
  var body = $('#starshine'),
      template = $('.template.shine'),
      stars =  500,
      sparkle = 20;
  
    
  var size = 'small';
  var createStar = function() {
    template.clone().removeAttr('id').css({
      top: (Math.random() * 100) + '%',
      left: (Math.random() * 100) + '%',
      webkitAnimationDelay: (Math.random() * sparkle) + 's',
      mozAnimationDelay: (Math.random() * sparkle) + 's'
    }).addClass(size).appendTo(body);
  };
 
  for(var i = 0; i < stars; i++) {
    if(i % 2 === 0) {
      size = 'small';
    } else if(i % 3 === 0) {
      size = 'medium';
    } else {
      size = 'large';
    }
    
    createStar();
  }
});
    </script>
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
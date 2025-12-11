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
    <meta name="description" content="Viyotraderr">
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

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0px;
            margin-bottom: 40px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        #islemler {
            background-color: rgba(30, 31, 53, 0.8);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .islem {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .coin {
            font-weight: bold;
        }

        .fiyat {
            margin-left: 10px;
            margin-right: 10px;
        }

        .islem-tipi {
            padding: 5px 10px;
            color: #fff;
            border-radius: 3px;
        }

        .islem-tipi.buy {
            background-color: #2ecc71;
        }

        .islem-tipi.sell {
            background-color: #e74c3c;
        }
.loader-container {
            display: flex;
            align-items: center;
            justify-content: center;
            padding-top: 10px;
        }

        .progress-bar {
            width: 60%;
            height: 6px;
            background-color: #218d00;
            position: relative;
            overflow: hidden;
        }

        .progress-bar::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #db0909;
            animation: progress 2s linear infinite;
        }

        @keyframes progress {
            0% {
                transform: translateX(-100%);
            }
            50% {
                transform: translateX(100%);
            }
            100% {
                transform: translateX(-100%);
            }
        }

        .loader-text {
            margin-top: 0px;
            text-align: center;
            font-weight: bold;
            color: #666565;
        }

.nopacket
{
    text-align: center;
    padding: 20px;
    margin-top: 170px;
}

ion-icon {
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
      <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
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
                   <div class="list item-list recent-jobs-list">
    <?php  
    $sorgu_calistir = $spexcon->query("SELECT * FROM repacks WHERE user='".$user_name."' ");

    $found_packages = false; // İlk başta paket bulunmadığını belirtmek için false olarak başlatılır.

    foreach ($sorgu_calistir as $keys) {
        $paket_id   = $keys['paket_id'];
        $paket_date = $keys['tarih'];

        $arapacks = $spexcon->query("SELECT * FROM pakets WHERE id='".$paket_id."'");

        foreach ($arapacks as $pac) {
            $item_id    = htmlspecialchars($pac['id']);
            $item_name  = htmlspecialchars($pac['paket_name']);
            $item_logo  = htmlspecialchars($pac['paket_logo']);
            $item_bala  = htmlspecialchars($pac['paket_balance']);
            $item_ska   = htmlspecialchars($pac['paket_ska']);

            $gka        = $item_ska * 24;
            $mprofit    = $gka * 30;

            echo "
            <div class='gamfi-explore-content gamfi-previous-section pt-100 md-pt-14 pb-110 md-pb-0'>
                <div class='container'></div>
                <div class='tab-content' id='myTabContent'>
                    <div class='tab-pane fade show active' id='open-igo' role='tabpanel' aria-labelledby='home-tab'>
                        <div class='row align-items-center'>
                            <div class='col-lg-4 col-md-6'>
                                <div class='project-shape-item hover-shape-border'>
                                    <div class='project-item '>
                                        <div class='project-content'>
                                            <div class='project-header d-flex justify-content-between'>
                                                <div class='heading-title'>
                                                    <h3 class='mb-10'>$item_name</h3>
                                                </div>
                                                <div class='project-icon'>
                                                    <a href='#' class='item-media' data-bs-toggle='modal' data-bs-target='#actionSheetForm$item_id'>
                                                        <img width='48' height='48' src='$item_logo' alt='Project-Image' />
                                                    </a>
                                                </div>
                                            </div>
                                            <div class='project-media'>
                                                <ul class='project-listing'>
                                                    <li>"; echo translate('Saatlıq mənfəət'); echo " <span>$item_ska</span></li>
                                                    <li>"; echo translate('Gündəlik mənfəət'); echo " <span>$gka AZN</span></li>
                                                    <li>"; echo translate('Aylıq mənfəət'); echo " <span>$mprofit AZN</span></li>
                                                    <li>"; echo translate('İstifadə müddəti'); echo " <span>365 "; echo translate('gün'); echo "</span></li>
                                                    <li style='font-size: 17px;font-weight: bold;'>"; echo translate('Qiymət'); echo " <span>$item_bala AZN</span></li>
                                                    <li style='font-size: 17px; display: contents;font-weight: bold;'>
                                                     <a href='reward'>
                                                    "; echo translate('Hədiyyə qutusu klikləyin'); echo "<span><ion-icon size='large'></ion-icon></span>
                                                    </a>
                                                    </li> 
                                                </ul>
                                            </div>
                                            
                                          
                                        </div>
                                        <span class='border-shadow shadow-4'></span>
                                    </div>
                                    <span class='border-shadow shadow-4'></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class='loader-container'>
                        <div class='progress-bar'></div>
                    </div>
                    <div class='loader-text'>"; echo translate('Ticarət baş verir...'); echo "</div>
                    <div class='item' style='padding-bottom: 20px;'>
                        <table class='transaction-table'>
                            <tr>
                                <th>"; echo translate('Məbləğ'); echo "</th>
                                <th>"; echo translate('Vəziyyət'); echo "</th>
                                <th>"; echo translate('Tarix'); echo "</th>
                                <th>"; echo translate('Qiymət'); echo "</th>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            
            ";

            $found_packages = true; // En az bir paket bulunduğunda true olarak ayarlanır.
        }
    }

    if (!$found_packages) {
        echo "<div class='nopacket'>"; echo translate('The purchased package could not be found.'); echo "</div>
  


        
        "; // Paket bulunamadığında gösterilecek mesaj.
    }
    ?>
</div>

 
<script>
    function getCurrentDatetime() {
        var currentDatetime = new Date();
        var year = currentDatetime.getFullYear();
        var month = ('0' + (currentDatetime.getMonth() + 1)).slice(-2);
        var day = ('0' + currentDatetime.getDate()).slice(-2);
        var hours = ('0' + currentDatetime.getHours()).slice(-2);
        var minutes = ('0' + currentDatetime.getMinutes()).slice(-2);
        var seconds = ('0' + currentDatetime.getSeconds()).slice(-2);

        return year + '-' + month + '-' + day + ' ' + hours + ':' + minutes + ':' + seconds;
    }

    function generateRandomAmount() {
        return Math.floor(Math.random() * 1000) + 1;
    }

    function generateRandomPrice() {
        return (Math.floor(Math.random() * 91) + 10) / 10;
    }

    function generateRandomTransaction() {
        var type = Math.random() < 0.5 ? 'Buy' : 'Sell';
        var datetime = getCurrentDatetime();
        var amount = generateRandomAmount();
        var price = generateRandomPrice();

        return [amount, type, datetime, price + ' USDT'];
    }

    function displayRandomTransaction(tableId) {
        var transaction = generateRandomTransaction();
        var table = document.getElementById(tableId);
        var row = table.insertRow(1);
        for (var i = 0; i < transaction.length; i++) {
          var cell = row.insertCell(i);
          cell.innerHTML = transaction[i];
          if (transaction[1] === 'Buy') {
            cell.classList.add('buy');
          } else if (transaction[1] === 'Sell') {
            cell.classList.add('sell');
          }
        }
    }

    function initializeTransactionTables() {
        var transactionTables = document.getElementsByClassName('transaction-table');
        for (var i = 0; i < transactionTables.length; i++) {
          var tableId = 'transaction-table-' + (i + 1);
          transactionTables[i].id = tableId;
          displayRandomTransaction(tableId);
        }
    }

    setInterval(initializeTransactionTables, 5000);
  </script>

  <script>
    initializeTransactionTables();
  </script>



     
<style>
    table {
      border-collapse: collapse;
      width: 100%;
    }

    th, td {
      padding: 5px;
    text-align: center;
    border-bottom: 1px solid #ddd;
    font-size: 10px;
    }
     .buy {
      color: #03701a;
    }

    .sell {
      color: #9d1212;
    }

   
  </style>
 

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
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script>
        // Add to Home with 2 seconds delay.
        AddtoHome("2000", "once");
    </script>
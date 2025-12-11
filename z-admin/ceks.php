<?php 

require __DIR__ . '/../app/config.php';

if ($_SESSION['adminlogin']==true){}else{Header("Location:index.php");} 

?>
<!DOCTYPE html>
<html lang="zxx">
<head>

<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=yes" />
<title>Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
<link rel="icon" href="img/logo.png" type="image/png">

<link rel="stylesheet" href="css/bootstrap1.min.css" />

<link rel="stylesheet" href="vendors/themefy_icon/themify-icons.css" />

<link rel="stylesheet" href="vendors/niceselect/css/nice-select.css" />

<link rel="stylesheet" href="vendors/owl_carousel/css/owl.carousel.css" />

<link rel="stylesheet" href="vendors/gijgo/gijgo.min.css" />

<link rel="stylesheet" href="vendors/font_awesome/css/all.min.css" />
<link rel="stylesheet" href="vendors/tagsinput/tagsinput.css" />

<link rel="stylesheet" href="vendors/datepicker/date-picker.css" />

<link rel="stylesheet" href="vendors/scroll/scrollable.css" />

<link rel="stylesheet" href="vendors/datatable/css/jquery.dataTables.min.css" />
<link rel="stylesheet" href="vendors/datatable/css/responsive.dataTables.min.css" />
<link rel="stylesheet" href="vendors/datatable/css/buttons.dataTables.min.css" />

<link rel="stylesheet" href="vendors/text_editor/summernote-bs4.css" />

<link rel="stylesheet" href="vendors/morris/morris.css">

<link rel="stylesheet" href="vendors/material_icon/material-icons.css" />

<link rel="stylesheet" href="css/metisMenu.css">

<link rel="stylesheet" href="css/style1.css" />
<link rel="stylesheet" href="css/colors/default.css" id="colorSkinCSS">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>
<style>

body {
  font-family: Arial, sans-serif;
}
         /* GeniÅŸlik ayarlarÄ± */
         @media (max-width: 767px) {
         .table-responsive {
             display: block;
             width: 100%;
             overflow-x: auto;
         }
         table {
             width: 100%;
         }
         }
         /* Ortalama iÅŸlem */
         .container {
         margin: 0 auto;
         }
         /* Ã–zelleÅŸtirilmiÅŸ butonlar */
         .red-button {
         background-color: #FF4136;
         color: #fff;
         border-radius: 5px;
         border: none;
         cursor: pointer;
         font-weight: bold;
         padding: 10px 20px;
         margin-right: 10px;
         }
         .red-button:hover {
         background-color: #E4002B;
         }
         .green-button {
         background-color: #2ECC40;
         color: #fff;
         border-radius: 5px;
         border: none;
         cursor: pointer;
         font-weight: bold;
         padding: 10px 20px;
         margin-right: 10px;
         }
         .green-button:hover {
         background-color: #22A12E;
         }
         .orange-button {
         background-color: #FF851B;
         color: #fff;
         border-radius: 5px;
         border: none;
         cursor: pointer;
         font-weight: bold;
         padding: 10px 20px;
         margin-right: 10px;
         }
         .orange-button:hover {
         background-color: #D35F0C;
         }
         .button {
         background-color: green;
         color: #fff;
         border-radius: 5px;
         border: none;
         cursor: pointer;
         font-weight: bold;
         padding: 10px 20px;
         margin-right: 10px;
         }
         .re-button {
         background-color: red;
         color: #fff;
         border-radius: 5px;
         border: none;
         cursor: pointer;
         font-weight: bold;
         padding: 10px 20px;
         margin-right: 10px;
         }
         .col-12 col-lg-10
         {
             width: 100%;
         }
         h2{
           
  font-family: Arial, sans-serif;
}
         }
         td{
             padding-right: 11px;
         }
      </style>
<body style="background-color:orange;" class="crm_body_bg">



<?php require 'topbar.php'; ?>

<br><br><br>

<div class="container"style="
    width: 100%;
    max-width: 100%;
">
    <div class="up">
     <h4>Kullanıcı Paket iptali</h4>
    <form action="sil.php" method="post">
        <label for="kullanici_adlari">Silinecek Kullanıcı Adları (Virgülle Ayırarak Girin):</label><br>
        <input type="text" name="kullanici_adlari" id="kullanici_adlari"><br><br>
        <input class="button" type="submit" value="Sil">
    </form>
    </div>
 <div class="row my-3 justify-content-center">
    <div class="col-12">
    </div>
<!-- Kullanıcı finans geçmişi popup -->
<div id="finans-popup" style="display: block;text-align: center;width: 100%;margin: 0 auto;background: rgba(255,255,255,0.2);padding: 6px;border: 2px solid #fff;border-radius: 20px/50px;background-clip: padding-box;text-align: center;max-width: 100%;text-align: -webkit-center;">
    <table>
        <thead>
            <tr>
                
                <th>Kullanıcı</th>
                <th>Yatırım</th>
                <th>Durum</th>
            </tr>
        </thead>
        <tbody id="finans-gecmisi"></tbody>
    </table>
</div>
<!-- Kullanıcı finans geçmişi popup -->
<div id="ref-popup" style="display: none;
    text-align: center;">
    <h2>Yatırım Geçmişi</h2>
    <table>
        <thead>
            <tr>
                
                <th>Kullanıcı</th>
                <th>Yatırım</th>
                <th>Durum</th>
            </tr>
        </thead>
        <tbody id="ref"></tbody>
    </table>
</div>
      <h2 class="text-center">Cekim Talepleri</h2><br>
 <center>   <a href="cekimler.php" class="button">Onaylı Talepler</a>
   <a href="redcek.php" class="re-button">Redd Talepler</a></center>  
      <div class="table-responsive">
        <table class="table table-striped">
            
               
   </body>
</html>
 

   </body>
</html>
 

<thead>
<tr>
<th scope="col">ID</th>
<th scope="col">Kullanici adi</th>
<th scope="col">Miktar</th>
<th scope="col">Cüzdan</th>
<th scope="col">Kayitli Ag</th>
<th scope="col">Tarih</th>
<th scope="col">Finans</th>
<th scope="col">Onayla</th>
<th scope="col">Reddet</th>
<th scope="col">islem</th>
</tr>
</thead>
<tbody>
    
<?php  

$getdb = $spexcon->query("SELECT * FROM withdraw WHERE status='islem' ORDER BY id DESC");

foreach ($getdb as $key) {
    $id = $key['id'];
    $user = $key['user'];
    $amount = $key['amount'];
    $type = $key['type'];
    $status = $key['status'];
    $tarih = $key['tarih'];

    $asdas = $spexcon->query("SELECT * FROM users WHERE user='".$user."'");

    foreach ($asdas as $dg) {
        $bank_name = $dg['bank_name'];
        $bank_iban = $dg['bank_iban'];
    }

    echo "<tr>
        <td>$id</td>
        <td>$user</td>
        <td>$amount</td>
        <td>$type</td>
        <td>$bank_name</td>
        <td>$tarih</td>
        <td>
            <button class='green-button' onclick=\"showFinansPopup('$user')\">Geçmişi</button>
            <div id='finans-popup-$user' style='display: none;'>
                <h2>$user Kullanıcısının Ödeme Geçmişi</h2>
                <table>
                    <thead>
                        <tr>
                           
                            <th>Yatırım</th>
                            <th>Durum</th>
                        </tr>
                    </thead>
                    <tbody>";

    // Kullanıcının ödeme geçmişini al
    $getPayments = $spexcon->query("SELECT * FROM payments WHERE user='$user'");

    foreach ($getPayments as $payment) {
        $paymentId = $payment['id'];
        $paymentAmount = $payment['pay'];
        $paymentStatus = $payment['status'];

        echo "<tr>
               
                <td>$paymentAmount</td>
                <td>$paymentStatus</td>
              </tr>";
    }

    echo "</tbody>
                </table>
            </div>
        </td>
        
        <td>
            <form method='POST'>
                <input type='hidden' name='id' value='$id'>
                <input type='submit' class='green-button' name='onay' value='Onayla'>
            </form>
        </td>
        <td>
            <form method='POST'>
                <input type='hidden' name='id' value='$id'>
                <input type='hidden' name='amount' value='$amount'>
                <input type='hidden' name='user' value='$user'>
                <input type='submit' class='red-button' name='red' value='Reddet'>
            </form>
        </td>
        <td>
            <form method='POST'>
                <input type='hidden' name='id' value='$id'>
                <input type='submit' class='orange-button' name='islem' value='İşlem'>
            </form>
        </td>
    </tr>";
}


                    if ($_POST['onay']) {
                        $id = htmlspecialchars($_POST['id']);
                        $del = $spexcon->query("UPDATE withdraw set `status`='onay' WHERE id='".$id."'");
                        if ($del) {
                            echo "<script>alert('Onaylandı');</script>";
                            header("Location:ceks.php");
                        }
                    }

                    if ($_POST['red']) {
                        $id = htmlspecialchars($_POST['id']);
                        $amount = htmlspecialchars($_POST['amount']);
                        $user = htmlspecialchars($_POST['user']);
                        
                        $update = $spexcon->query("UPDATE users SET `balance`=balance+'".$amount."' WHERE user='".$user."'");
                        $del = $spexcon->query("UPDATE withdraw set `status`='red' WHERE id='".$id."'");
                        if ($del) {
                            header("Location:ceks.php");
                            echo "<script>alert('Reddedildi');</script>";
                        }
                    }

                    if ($_POST['islem']) {
                        $user = htmlspecialchars($_POST['user']);
                        $del = $spexcon->query("UPDATE withdraw set `status`='islem' WHERE id='".$user."'");
                        if ($del) {
                            header("Location:ceks.php");
                        }
                    }
?>




</tbody>

</table>
</div>
</div>

<br><br>


<script>
// Finans butonuna tıklanınca popup açılışı
function showFinansPopup(userId) {
    // AJAX isteği göndererek kullanıcının finans geçmişini al
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            var payments = JSON.parse(xhr.responseText);
            var tableBody = document.getElementById("finans-gecmisi");
            tableBody.innerHTML = ""; // Önceki içeriği temizle

            // Finans geçmişini popup içinde tablo olarak göster
            payments.forEach(function(payment) {
                var row = document.createElement("tr");
                
                var userCell = document.createElement("td");
                userCell.textContent = payment.user;
                row.appendChild(userCell);
                var payCell = document.createElement("td");
                payCell.textContent = payment.pay;
                row.appendChild(payCell);
                var statusCell = document.createElement("td");
                statusCell.textContent = payment.status;
                row.appendChild(statusCell);
                tableBody.appendChild(row);
            });

            // Popup'ı görünür hale getir
            document.getElementById("finans-popup").style.display = "block";
        }
    };
    xhr.open("GET", "get_user_payments.php?userId=" + userId, true); // Kullanıcının ödemelerini getiren bir PHP dosyasına yönlendirme
    xhr.send();
}
</script>


<div id="back-top" style="display: none;">
<a title="Go to Top" href="#">
<i class="ti-angle-up"></i>
</a>
</div>

<script src="js/jquery1-3.4.1.min.js"></script>

<script src="js/popper1.min.js"></script>

<script src="js/bootstrap1.min.js"></script>

<script src="js/metisMenu.js"></script>

<script src="vendors/count_up/jquery.waypoints.min.js"></script>

<script src="vendors/chartlist/Chart.min.js"></script>

<script src="vendors/count_up/jquery.counterup.min.js"></script>

<script src="vendors/niceselect/js/jquery.nice-select.min.js"></script>

<script src="vendors/owl_carousel/js/owl.carousel.min.js"></script>

<script src="vendors/datatable/js/jquery.dataTables.min.js"></script>
<script src="vendors/datatable/js/dataTables.responsive.min.js"></script>
<script src="vendors/datatable/js/dataTables.buttons.min.js"></script>
<script src="vendors/datatable/js/buttons.flash.min.js"></script>
<script src="vendors/datatable/js/jszip.min.js"></script>
<script src="vendors/datatable/js/pdfmake.min.js"></script>
<script src="vendors/datatable/js/vfs_fonts.js"></script>
<script src="vendors/datatable/js/buttons.html5.min.js"></script>
<script src="vendors/datatable/js/buttons.print.min.js"></script>
<script src="js/chart.min.js"></script>

<script src="vendors/progressbar/jquery.barfiller.js"></script>

<script src="vendors/tagsinput/tagsinput.js"></script>

<script src="vendors/text_editor/summernote-bs4.js"></script>
<script src="vendors/am_chart/amcharts.js"></script>

<script src="vendors/scroll/perfect-scrollbar.min.js"></script>
<script src="vendors/scroll/scrollable-custom.js"></script>
<script src="vendors/chart_am/core.js"></script>
<script src="vendors/chart_am/charts.js"></script>
<script src="vendors/chart_am/animated.js"></script>
<script src="vendors/chart_am/kelly.js"></script>
<script src="vendors/chart_am/chart-custom.js"></script>

<script src="js/custom.js"></script>
</body>

</html>

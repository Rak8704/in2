<?php 

require __DIR__ . '/../app/config.php';

if ($_SESSION['adminlogin']==true){}else{Header("Location:index.php");} 

?>
<!DOCTYPE html>
<html lang="zxx">
<head>

<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
<title>Admin</title>
<link rel="icon" href="img/logo.png" type="image/png">
<!-- CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>

<!-- Popper.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>

<!-- Bootstrap JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>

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
<style>
  /* Genişlik ayarları */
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
  
  /* Ortalama işlem */
  .container {
    margin: 0 auto;
  }
  .green-button {
         background-color: #2ECC40;
         color: #fff;
         border-radius: 5px;
         border: none;
         cursor: pointer;
         font-weight: bold;
         padding: 4px 16px;
         margin-right: 10px;
         }
         .green-button:hover {
         background-color: #22A12E;
         }
</style>
</head>
<body style="background-color:#eeecf5;" class="crm_body_bg">



<?php require 'topbar.php'; ?>

<br><br>

<div class="container">
    <div class="row my-3 justify-content-center">
        <div class="col-12 col-lg-10">
            <h2 class="text-center">Kullanıcı Kontrol</h2>
            <div class="table-responsive">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" placeholder="Kullanıcı adını girin" id="username-input">
                    <button class="btn btn-primary" type="button" onclick="searchByUsername()">Ara</button>
                </div>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Telefon</th>
                            <th>Bakiye</th>
                            <th>Ref Kodu</th>
                            <th>Sifre</th>
                            <th>Ref Olduğu</th>
                            <th>USDT Adresi</th>
                            <th>Ağ</th>
                            <th>IP</th>
                            <th>Kullanıcı İşlemleri</th>
                        </tr>
                    </thead>
                    <tbody id="user-table-body">
                        <?php
                        $sayfa = isset($_GET['sayfa']) ? $_GET['sayfa'] : 1;
                        $kullaniciSayisi = 30;
                        $offset = ($sayfa - 1) * $kullaniciSayisi;

                        $searchUsername = isset($_GET['username']) ? $_GET['username'] : '';
                        $searchQuery = $searchUsername ? "WHERE user LIKE '%$searchUsername%'" : '';

                        $getdb = $spexcon->query("SELECT * FROM users $searchQuery ORDER BY id DESC LIMIT $offset, $kullaniciSayisi");
                        $kullaniciSayisiDB = $spexcon->query("SELECT COUNT(*) FROM users $searchQuery")->fetch_row()[0];

                        while ($key = $getdb->fetch_assoc()) {
                            $id = $key['id'];
                            $user = $key['user'];
                            $phone = $key['phone'];
                            $balance = $key['balance'];
                            $ref_code = $key['ref_code'];
                            $pass = $key['pass'];
                            $ref_old = $key['ref_old'];
                            $bank_iban = $key['bank_iban'];
                            $bank_name = $key['bank_name'];
                            $bank_iban = $key['bank_iban'];
                            $ip = $key['ip'];

                            echo "<tr> 
                                        <td>$id</td>
                                        <td>$user</td>
                                        <td>$phone</td>
                                        <td>$balance</td>
                                        <td>$ref_code</td>
                                        <td>$pass</td>
                                        <td>$ref_old</td>
                                        <td>$bank_name</td>
                                        <td>$bank_iban</td>
                                        <td>$ip</td>
                                        <td> <a class='green-button' href='user-edit.php?user=$user'>Edit</a>
                                         </td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="pagination-container">
                <label for="sayfa-select">Sayfa:</label>
                <select id="sayfa-select" class="form-select" onchange="location = this.value;">
                    <?php
                    $sayfaSayisi = ceil($kullaniciSayisiDB / $kullaniciSayisi);
                    for ($i = 1; $i <= $sayfaSayisi; $i++) {
                        $selected = ($i == $sayfa) ? "selected" : "";
                        echo "<option value='?sayfa=$i&username=$searchUsername' $selected>$i</option>";
                    }
                    ?>
                </select>
            </div>

        </div>
    </div>
</div>

<script>
    function searchByUsername() {
        const username = document.getElementById('username-input').value.toLowerCase();
        const currentUrl = window.location.href;
        const url = new URL(currentUrl);
        url.searchParams.set('username', username);
        window.location.href = url.toString();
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

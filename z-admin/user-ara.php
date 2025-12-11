<?php
require __DIR__ . '/../app/config.php';

if ($_SESSION['adminlogin']==true){}else{Header("Location:index.php");}

// Arama sorgusu
if(isset($_GET['isim'])) {
  $search = $_GET['isim'];
  $query = "SELECT * FROM users WHERE user LIKE '%$search%' OR bank_iban LIKE '%$search%' ORDER BY id DESC";
} else {
  $query = "SELECT * FROM users ORDER BY id DESC";
}
?>
<!DOCTYPE html>
<html lang="zxx">
<head>

<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
<title>Admin</title>
<link rel="icon" href="img/logo.png" type="image/png">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
</style>
</head>
<body style="background-color:#eeecf5;" class="crm_body_bg">
<?php require 'topbar.php'; ?>
<br><br>
<div class="container">
  <div class="row my-3 justify-content-center">
    <div class="col-12 col-lg-10">
      <h2 class="text-center">Kullanıcılar</h2>
      <div class="form-group">
        <input type="text" id="isim" class="form-control" placeholder="İsim girin...">
       <button id="ara" class="btn btn-primary" type="button">Ara</button>
      </div>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th scope="col">ID</th>
              <th scope="col">User</th>
              <th scope="col">Cuzdan</th>
              <th scope="col">Bakiye</th>
              <th scope="col">Ref Kodu</th>
            </tr>
          </thead>
          <tbody id="user-list">
            <?php
              // Kullanıcıları listeleme işlemi
              $getdb = $spexcon->query($query);
              foreach ($getdb as $key) {
                $id = $key['id'];
                $user = $key['user'];
                $usdt = $key['usdt'];
                $ref_code = $key['ref_code'];
                $bank_iban = $key['bank_iban'];
                $balance = $key['balance'];
                echo "<tr> <td>$id</td><td>$user</td><td>$bank_iban</td><td>$balance</td><td>$ref_code</td>";
              }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
  $('#ara').click(function() {
    var search = $('#isim').val();
    $.ajax({
      url: 'user-ara-ajax.php',
      type: 'GET',
      data: {isim: search},
      success: function(response) {
        $('#user-list').html(response);
      }
    });
  });
</script>

</body>
</html>
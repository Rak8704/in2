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
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
<style>
    .table-responsive .btn-danger {
        background-color: #dc3545;
        border-color: #dc3545;
    }
    
    .table-responsive .btn-danger:hover {
        background-color: #c82333;
        border-color: #bd2130;
    }
</style>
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
            <h2 class="text-center">Satın Alınan Paketler</h2>
            <div class="table-responsive"><form method="POST">
    <div class="form-group">
        <label for="username">Kullanıcı Adı:</label>
        <input type="text" name="username" class="form-control" id="username" placeholder="Kullanıcı adını girin" required>
    </div>
    <button type="submit" class="btn btn-primary" style="
    margin: 5px;
">Filtrele</button>
</form>

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">User</th>
                            <th scope="col">Paket ID</th>
                            <th scope="col">Tarih</th>
                            <th scope="col">Sil</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($_POST['pid']) {
    $pid = htmlspecialchars($_POST['pid']);
    $del = $spexcon->query("DELETE FROM repacks WHERE id='".$pid."'");
    if ($del) {
        echo "<script>alert('Silindi');</script>";
        header("Refresh:1;url=packs.php");
    }
}


                        if (isset($_POST['username'])) {
                            $username = htmlspecialchars($_POST['username']);
                            $getdb = $spexcon->query("SELECT * FROM repacks WHERE user='".$username."' ORDER BY id DESC");

                            foreach ($getdb as $key) {
                                $id = $key['id'];
                                $user = $key['user'];
                                $paket_id = $key['paket_id'];
                                $tarih = $key['tarih'];

                                echo "<tr> <td>$id</td><td>$user</td><td>$paket_id</td><td>$tarih</td> <td><form method='POST'><input type='hidden' name='pid' value='$id'><input type='submit' class='btn btn-danger' value='Sil'></form></td>  </tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>




<div id="back-top" style="display: none;">
<a title="Go to Top" href="#">
<i class="ti-angle-up"></i>
</a>
</div>
</body>
</html>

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
      <h2 class="text-center">Tüm Paketler</h2>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th scope="col">ID</th>
              <th scope="col">İsim</th>
              <th scope="col">Logo</th>
              <th scope="col">Paket fiyat</th>
              <th scope="col">Saatlik Kazanç</th>
              <th scope="col">Sil</th>
            </tr>
          </thead>
          <tbody>

<?php  

if ($_POST['id']) {
    $id = htmlspecialchars($_POST['id']);
    $del = $spexcon->query("DELETE FROM pakets WHERE id='".$id."'");
    if ($del) {
        echo "<script>alert('Silindi');</script>";
        header("Refresh:1;url=paketler.php");
    }
}   

?>

<?php  

$getdb = $spexcon->query("SELECT * FROM pakets ORDER BY id DESC");

foreach ($getdb as $key) {
    
    $id=$key['id'];
    $paket_name=$key['paket_name'];
    $paket_desc=$key['paket_desc'];
    $paket_logo=$key['paket_logo'];
    $paket_balance=$key['paket_balance'];
    $paket_ska=$key['paket_ska'];
    $tarih=$key['tarih'];


    echo "<tr> <td>$id</td><td>$paket_name</td><td>$paket_logo</td><td>$paket_balance</td><td>$paket_ska</td><td><form method='POST'><input type='hidden' name='id' value='$id'><input type='submit' class='btn btn-danger' value='Sil'></form></td>  </tr>";

}


?>


</tbody>

</table>
</div>
</div>

<br>
<h3>Paket Oluştur</h3>
<br>

<?php  

if ($_POST['sub']) {
    
    $paket_name   = htmlspecialchars($_POST['paket_name']);
    $paket_logo   = htmlspecialchars($_POST['paket_logo']);
    $paket_balance  = htmlspecialchars($_POST['paket_balance']);
    $paket_ska = htmlspecialchars($_POST['paket_ska']);
    $paket_desc  = htmlspecialchars($_POST['paket_desc']);

 $azs = $spexcon->query("INSERT INTO `pakets`(`id`, `paket_name`, `paket_desc`, `paket_logo`, `paket_balance`, `paket_ska`) VALUES (NULL,'".$paket_name."','".$paket_desc."','".$paket_logo."','".$paket_balance."','".$paket_ska."')");

    if ($azs) {
        echo "<script>alert('OluÅŸturuldu');</script>";
        Header("Refresh:1;url=paketler.php");
        // code...

    }

}

?>

<form method="POST">
    
    <input type="text" class="form-control" name="paket_name" placeholder="Paket İsim" required><br>
    <input type="text" class="form-control" name="paket_logo" placeholder="Paket Logo Url" required><br>
    <input type="text" class="form-control" name="paket_balance" placeholder="Paket Fiyat" required><br>
    <input type="text" class="form-control" name="paket_ska" placeholder="Paket Kazanç" required><br>
    <input type="text" class="form-control" name="paket_desc" placeholder="Paket Dsc"><br>
    <input type="submit" class="btn btn-primary" name="sub" value="Oluştur">

</form>
</div>
<div id="back-top" style="display: none;">
<a title="Go to Top" href="#">
<i class="ti-angle-up"></i>
</a>
</div>
</body>
</html>
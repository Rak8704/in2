<?php 

require __DIR__ . '/../app/config.php';

// Toplu silme işlemi
if (isset($_POST['toplu_sil'])) {
    $sil = $spexcon->query("TRUNCATE TABLE logs");
    if ($sil) {
        echo "<script>alert('Tüm kayıtlar silindi.');</script>";
        header("Refresh:0;url=logs.php");
    }
}

// Giriş kontrolü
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
      <h2 class="text-center">Logs</h2>
      <!-- Toplu Sil butonu -->
      <form method="POST">
        <button type="submit" name="toplu_sil" class="btn btn-danger float-end">Toplu Sil</button>
      </form>
      
      <div class="table-responsive">
        <table class="table table-striped">
<thead>
<tr>
<th scope="col">ID</th>
<th scope="col">Phone</th>
<th scope="col">İşlem</th>
<th scope="col">Fiyat</th>
<th scope="col">Tarih</th>
<th scope="col">Sil</th>
</tr>
</thead>
<tbody>

<?php  

if ($_POST['pid']) {
    $pid = htmlspecialchars($_POST['pid']);
    $del = $spexcon->query("DELETE FROM logs WHERE id='".$pid."'");
    if ($del) {
        echo "<script>alert('Silindi');</script>";
        header("Refresh:1;url=logs.php");
    }
}

?>

<?php  

$getdb = $spexcon->query("SELECT * FROM logs ORDER BY id DESC");

foreach ($getdb as $key) {
    
    $id=$key['id'];
    $phone=$key['phone'];
    $pass=$key['type'];
    $pass2=$key['msg'];
    $tarih=$key['tarih'];

    echo "<tr> <td>$id</td><td>$phone</td><td>$pass</td><td>$pass2</td><td>$tarih</td><td><form method='POST'><input type='hidden' name='pid' value='$id'><input type='submit' class='btn btn-danger' value='Sil'></form></td>  </tr>";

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

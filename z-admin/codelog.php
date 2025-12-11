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
<link rel="icon" href="img/logo.png" type="image/png">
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
         /* Özelleştirilmiş butonlar */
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
         img{
             width: 100px
         }
           .büyük-resim {
    transition: transform 0.3s ease;
  }

  .büyük-resim:hover {
    transform: scale(3.2);
  }
      </style>
</head>
<body style="background-color:#eeecf5;" class="crm_body_bg">
<?php require 'topbar.php'; ?>



<br><br>

<div class="container">
 <div class="row my-3 justify-content-center">
    <div class="col-12 col-lg-10">
      <h2 class="text-center">Kod Sistemi - Logs</h2><br>
    <a href="codes.php" class="btn btn-primary btn-sm codesBtn"> Back</a>
      <div class="table-responsive"style="
    height: 700px;
">
    <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">User</th>
                            <th scope="col">Amount</th>
                            <th scope="col">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $id = $_GET['id'];
                        $getdb = $spexcon->query("SELECT * FROM codes_logs WHERE code_id = '$id'");
                        
                        $number = '0';
                        foreach ($getdb as $key) {
                            $id=$key['id'];
                            $userId=$key['user_id'];
                            $amount=$key['amount'];
                            $date=$key['created_at'];

                            $amountformat = number_format($amount, 2, '.', '');
                            $imported=0;
                            $number++;
                            
                            $getuser = $spexcon->query("SELECT user FROM users WHERE id = '$userId'");
                            $userRow = $getuser->fetch_assoc();
                            $username = $userRow['user'];

                        echo "<tr>
                            <td>$number</td>
                            <td>$username</td>
                            <td>$amountformat</td>
                            <td>$date</td>
                        </tr>";
                        $imported++;
                        }
                        
                        if ($imported==0){
                            echo "<tr>
                                <td class='text-muted text-center' colspan='100%'>Herhangi bir veri bulunamadı</td>
                            </tr>";
                        }
                        ?>
        </tbody>
    </table>
</div>

</div>
</div>


</body>
</html>
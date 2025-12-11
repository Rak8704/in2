<?php
require __DIR__ . '/../app/config.php';

if ($_SESSION['adminlogin']==true){}else{Header("Location:index.php");}

$isim = $_GET['isim'];

$getdb = $spexcon->query("SELECT * FROM users WHERE user LIKE '%$isim%' ORDER BY id DESC");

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
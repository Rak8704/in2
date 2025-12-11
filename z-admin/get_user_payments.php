<?php 

require __DIR__ . '/../app/config.php';

if ($_SESSION['adminlogin']==true){}else{Header("Location:index.php");} 



$userId = $_GET['userId'];

// Kullanıcının ödeme geçmişini "payments" tablosundan alın
$getPayments = $spexcon->query("SELECT * FROM payments WHERE user='".$userId."'");

$payments = array();
foreach ($getPayments as $payment) {
    $payments[] = array(
        'id' => $payment['id'],
        'user' => $payment['user'],
        'pay' => $payment['pay'],
        'status' => $payment['status']
    );
}

// Sonuçları JSON olarak döndür
echo json_encode($payments);
?>

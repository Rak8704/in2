
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#000000">
    <title>Bit Trader</title>
    <meta name="description" content="Bit Trader">
    <meta name="keywords"
        content="bootstrap, wallet, banking, fintech mobile template, cordova, phonegap, mobile, html, responsive" />
    <link rel="icon" type="image/png" href="assets/img/favicon.png" sizes="32x32">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/logo.png">
    <link rel="stylesheet" href="assets/css/style2.css">
    <link rel="manifest" href="__manifest.json">
    <link href="https://unpkg.com/ionicons@4.5.10-0/dist/css/ionicons.min.css" rel="stylesheet">
    
</head>
<?php
// Veritabanı bağlantısı için gerekli bilgileri ayarlayın
$servername = "localhost";
$username = "viyo3383_db";
$password = "viyo3383_db";
$dbname = "viyo3383_db";

// Veritabanına bağlanın
$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantıyı kontrol edin
if ($conn->connect_error) {
    die("Veritabanı bağlantısı başarısız oldu: " . $conn->connect_error);
}

// Formdan gelen kullanıcı adlarını alın
$kullaniciAdlari = $_POST['kullanici_adlari'];

// Kullanıcı adlarını virgüllerle ayırarak diziye yerleştirin
$kullaniciAdlariDizi = explode(',', $kullaniciAdlari);

// Kullanıcı adları için döngü oluşturarak silme işlemini gerçekleştirin
foreach ($kullaniciAdlariDizi as $kullaniciAdi) {
    $kullaniciAdi = trim($kullaniciAdi); // Boşlukları temizle

    $sql = "DELETE FROM repacks WHERE user = '$kullaniciAdi'";

    if ($conn->query($sql) === TRUE) {
        echo "Kullanıcı $kullaniciAdi başarıyla silindi.<br>";
        header("Location:ceks.php");
        
    } else {
        echo "Hata oluştu: " . $conn->error;
    }
}

// Veritabanı bağlantısını kapatın
$conn->close();
?>

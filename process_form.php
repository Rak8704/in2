<?php
    require_once('language.php');
?>
    <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #091b27;
      margin: 0;
      padding: 0;
    }

    .container {
      max-width: 400px;
      margin: 20px auto;
      background-color: #b3b3b3;
      padding: 20px;
      border-radius: 5px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }
p{
    color: white;
    font-weight: bold;
}
    h1 {
      font-size: 24px;
      text-align: center;
      margin-top: 0;
    }

    p {
      font-size: 18px;
      text-align: center;
      margin-bottom: 20px;
    }

    @media (max-width: 480px) {
      .container {
        max-width: 90%;
    margin: 22px;
    padding: 14px;
}
      }
    }
  </style>
<?php
// Veritabanı bağlantısı
$servername = "localhost";
$dbusername = "viyo3383_db";
$password = "viyo3383_db";
$dbname = "viyo3383_db";

// Form verilerini al
$walletAddress = $_POST['wallet_address'];
$investmentAmount = $_POST['investment_amount'];

// Dosya yüklemesi için gereken işlemler
$targetDirectory = "draw/";
$targetFile = $targetDirectory . basename($_FILES["payment_receipt"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

// Resim dosyasını hedef klasöre taşı
if (move_uploaded_file($_FILES["payment_receipt"]["tmp_name"], $targetFile)) {
    echo "";
} else {
    echo "";
}

// Kullanıcı adını al
$conn = new mysqli($servername, $dbusername, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Kullanıcı adını "users" tablosundan al
session_start();
if (!isset($_SESSION['username'])) {
    echo "User not found.";
    $conn->close();
    exit;
}

$username = $_SESSION['username'];
$sql = "SELECT user FROM users WHERE user='" . $username . "'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $username = $row["user"];
} else {
    echo "User not found.";
    $conn->close();
    exit;
}

// Veritabanına kaydet
$sql = "INSERT INTO deposit (user, pay, dekont_fotograf, status, tarih)
        VALUES ('$username', '$investmentAmount', '$targetFile', 'islem', NOW())";

if ($conn->query($sql) === TRUE) {
    echo "<div class='container'>
    <h1>Your Deposit Request Received</h1>
    <p>The transaction is in the approval process. Please wait.</p>
  </div>";

    // Telegram botuna mesaj göndermek için gereken değişkenler
    $botToken = "6122479509:AAHGqDOv4aEc0I3VEsuKBWL7Mi8NH3zCYsM";
    $chatID = "6297786386";
    $message = "$username Çekiliş için $investmentAmount $ ödedi  ";

    // Telegram botuna mesaj gönderen fonksiyon
    function sendTelegramMessage($botToken, $chatID, $message)
    {
        $url = "https://api.telegram.org/bot{$botToken}/sendMessage";
        $params = array(
            'chat_id' => $chatID,
            'text' => $message
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);

        return $response;
    }

    // İşlem başarılı olduğunda Telegram mesajını gönder
    $telegramResponse = sendTelegramMessage($botToken, $chatID, $message);
} else {
    echo "Data save error: " . $conn->error;
}

$conn->close();
?>


 <script>
    setTimeout(function() {
      window.location.href = "/home";
    }, 5000);
  </script>

     <?php require __DIR__ . '/header.php'; ?>
     <?php
    require_once('language.php');
?>
    <?php
session_start();

if (isset($_SESSION['username'])) {
  // Kullanıcı oturum açmıştır.
} else {
  header('Location: login.php');
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo translate('Deposit'); ?></title>
    <style>
        .form-container {
            max-width: 400px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .form-container h2 {
            text-align: center;
        }

        .form-container input[type="text"],
        .form-container input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .form-container input[type="submit"] {
            width: 100%;
            padding: 10px;
            border: none;
            background-color: #4CAF50;
            color: #fff;
            cursor: pointer;
            border-radius: 5px;
        }

        .form-container input[type="submit"]:hover {
            background-color: #45a049;
        }

        .error {
            color: red;
        }
        h6{
            color:#7e7e7e;
        }
        h2{
            color:#7e7e7e;
        }
        .copy-input
        {
            display: flex;
            align-items: center;
            flex-wrap: nowrap;
        }
        h5{
            color:red;
            text-align: center;
        }
        
        .copy{
            
    margin-left: -49px;
    width: 58px;
    padding: 10px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 10px;
    background-color: black;
    font-weight: 600;

        }
    </style>
</head>
<body>
      <?php
function qrCode($s, $w = 250, $h = 250){
	$u = 'https://chart.googleapis.com/chart?chs=%dx%d&cht=qr&chl=%s';
	$url = sprintf($u, $w, $h, $s);
  	return $url;
}
$qr = qrCode($bnk_usdt, 200, 200); 

?>
<?php
echo '  
    <script>
  function copyText() {
    var copyText = document.getElementById("wallet_address");
    copyText.select();
    copyText.setSelectionRange(0, 99999); 
    document.execCommand("copy"); 
    alert("'; echo translate('Wallet Copied:'); echo ' " + copyText.value);
  }
   function copyText1() {
    var copyText = document.getElementById("binanceid");
    copyText.select();
    copyText.setSelectionRange(0, 99999); 
    document.execCommand("copy"); 
    alert("'; echo translate('Wallet Copied:'); echo ' " + copyText.value);
  }
   function copyText2() {
    var copyText = document.getElementById("busd");
    copyText.select();
    copyText.setSelectionRange(0, 99999); 
    document.execCommand("copy"); 
    alert("'; echo translate('Wallet Copied:'); echo ' " + copyText.value);
  }
</script>
';

?>
<?php 
echo "
<script>
    // Set the date we're counting down to
    var countDownDate = new Date().getTime() + 1200000; // 20 dakika (20 * 60 * 1000)

    // Update the count down every 1 second
    var x = setInterval(function() {

        // Get the current time
        var now = new Date().getTime();

        // Find the distance between now and the count down date
        var distance = countDownDate - now;

        // Time calculations for days, hours, minutes and seconds
        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

        // Output the result in an element with id='countdown'
        document.getElementById('countdown').innerHTML = '"; echo translate('Remaining Time:'); echo " ' + minutes + ' : ' + seconds + '  ';

        // If the count down is finished, write some text
        if (distance < 0) {
            clearInterval(x);
            document.getElementById('countdown').innerHTML = ' "; echo translate('Times up!!'); echo "';
        }
    }, 1000);
</script>
";
?>
    <div class="form-container">
        <h2>30 AZN <?php echo translate('mükafat üçün qoşulma depoziti'); ?></h2>
        <center><img src="<?=$qr?>">
<div id="countdown"></div></center>
        <form method="POST" action="process_form.php" enctype="multipart/form-data">
            <label for="wallet_address"></label>
            <h6><?php echo $bnk_name; ?></h6>
           <div class="copy-input">
  <input type="text" id="wallet_address" name="wallet_address" value="<?php echo $bnk_usdt; ?>" readonly required>
  <div class="copy">
  <span class="copy-icon" onclick="copyText()"><?php echo translate('Copy'); ?></span>
  
</div>
</div>
 <h6>Binance ID</h6>
<div class="copy-input">
  <input type="text" id="binanceid" name="binanceid" value="56551955" readonly required>
  <div class="copy">
  <span class="copy-icon" onclick="copyText1()"><?php echo translate('Copy'); ?></span>
  
</div>
</div>
<h6>BUSD / BEP20</h6>
<div class="copy-input">
  <input type="text" id="busd" name="busd" value="0x22577de16d92e9004f13159fe0c2c88f8c948321" readonly required>
  <div class="copy">
  <span class="copy-icon" onclick="copyText2()"><?php echo translate('Copy'); ?></span>
  
</div>
</div>

            
            <label for="investment_amount"><?php echo translate('Amount:'); ?></label>
            <div class="copy-input">
            <input type="text" id="investment_amount" name="investment_amount" value="5" readonly required style="font-weight: 700;">
             <div class="copy">
  <span class="copy-icon">USDT</span>
</div></div>
            <label for="payment_receipt"><?php echo translate('Receipt Photo:'); ?></label>
            <input type="file" id="payment_receipt" name="payment_receipt" required>
            
            <input type="submit" value="<?php echo translate('Pay Now'); ?>">
        </form>
        <br>
        <h2 style="color: darkgreen;font-weight: bold;">$10,000 <?php echo translate('Reward'); ?></h2>
        <h5><?php echo translate('Lottery Conditions:'); ?></h5>
     
        <h6><?php echo translate('*To participate in the lottery, you must make a deposit of $ 5.00.'); ?></h6>
        <br>
        <h6><?php echo translate('*Please upload real receipt.'); ?></h6>
        <br>
        <h6><?php echo translate('*Users who send fake receipts will be blocked.'); ?></h6>
        <br>
        <h6><?php echo translate('*Lottery End Date (End Time 30.07.2023 UTC 20:00)'); ?><br><?php echo translate('Results will be announced on 01.08.2023 UTC 20:00.'); ?></h6>
    </div>
</body>
</html>



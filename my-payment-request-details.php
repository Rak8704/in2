<?php require __DIR__ . '/header.php'; ?>
<?php
    require_once('language.php');
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.15/dist/sweetalert2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.15/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.15/dist/sweetalert2.min.css" />
  <meta charset="UTF-8">

 <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    <style>
  .custom-swal-icon {
    font-size: 30px;
    margin-right: 10px;
    color: #4caf50;
  }

  .custom-swal-title {
    font-size: 20px;
    font-weight: bold;
    color: #4caf50;
  }
</style>
 <div class="appHeader" style="background-color: #090a1a;display: flex;
    flex-direction: row;
    justify-content: space-between;
    align-items: center;">
                <div class="left">
                    <a href="#" class="headerButton">
                     <img style="width: 134px;" src="assets/img/logo.png">
                    </a>
                </div>
                <div class="pageTitle"></div>
                <div class="right">
                    


<select id="currency" name="currency" onchange="updateBalance()" style="height: 22px;
    width: 65px;
    max-width: 65px;
    background: rgba(22, 17, 41, 0.13);
    border-radius: 16px;
    box-shadow: 0 4px 30px rgb(0 0 0 / 10%);
    backdrop-filter: blur(4.5px);
    -webkit-backdrop-filter: blur(4.5px);
    border: none;">
    <option value="AZN">AZN</option>
    <option value="USDT">USDT</option>
</select>
 <a href="my-settings" class="headerButton">
                        <span class="btn btn-primary"style="
    padding: 5px;
    margin: 5px;
"><div id="result"></span></div>
                    </a>

    <?php
    // KullanÄ±cÄ±nÄ±n bakiyesi (Ã¶rnek deÄŸer)
    $user_balance = $user_balance;
    $priceusdt = $priceusdt;
    ?>
 <script>
        function updateBalance() {
            var selectedCurrency = document.getElementById("currency").value;
            var userBalance = <?php echo $user_balance; ?>;
            var convertedBalance = selectedCurrency === "â‚º" ? userBalance * (24.5) : userBalance;
            document.getElementById("result").innerHTML = convertedBalance.toFixed(2) + " " + selectedCurrency;
        }

        // Sayfa yÃ¼klendiÄŸinde bakiyeyi gÃ¼ncelle
        updateBalance();
    </script>
                  
                </div>
            </div>
    

<?php  

            $type         = $_SESSION['type'];
            $amount       = $_SESSION['amount'];
            $fb_trace_id  = "FB-".mt_rand(1000000000000,99999999999999);
            $_SESSION['FB_TRACE_ID']   = "$fb_trace_id";
            $_SESSION['FB_TRACE_TYPE'] = "$type";
            $usdtamount   = floor(($amount / 20)*100)/100; ;

            if($type=="banka"){$pay="$amount";}

            if($type=="" || $amount==""){ header("Location:my-settings"); }
        
?>

        <div class="main-container container">
      <br>
            <div class="row mb-2">
                <?php 
                if ($type=="banka") {
                ?>
                <div class="col-12 col-md-6 ">


<center><img src="<?=$qr?>">
<div id="countdown"></div></center>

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

        // Output the result in an element with id="countdown"
        document.getElementById("countdown").innerHTML = "<?php echo translate('Ödəniş üçün qalan vaxt:'); ?> " + minutes + " : " + seconds + "  ";
        // If the count down is finished, write some text
        if (distance < 0) {
            clearInterval(x);
            document.getElementById("countdown").innerHTML = "<?php echo translate('Times up!!'); ?>";
        }
    }, 1000);
</script>
           <br>
                      <div class="row mb-3">
                    <div class="col align-self-center">
                        <h5 class="mb-0">M10 <?php echo translate('hesab nömrəsi'); ?> (AZN)</h5>
                    </div>
                    <div class="col-auto pe-3">
                        <a href="#" onclick="copy1();" class="link text-color-theme"><svg fill="none" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="
    color: green;
    border: 2px solid;
    border-radius: 50%;
    padding: 2px;
    width: 30px;
    height: 30px;"">
    <path d="M12.1221 15.436L12.1221 3.39502" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
    <path d="M15.0381 12.5083L12.1221 15.4363L9.20609 12.5083" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
    <path d="M16.7551 8.12793H17.6881C19.7231 8.12793 21.3721 9.77693 21.3721 11.8129V16.6969C21.3721 18.7269 19.7271 20.3719 17.6971 20.3719L6.55707 20.3719C4.52207 20.3719 2.87207 18.7219 2.87207 16.6869V11.8019C2.87207 9.77293 4.51807 8.12793 6.54707 8.12793L7.48907 8.12793" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
  </svg></a>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="form-group mb-3">
                            <input type="text" id="trc20" class="form-control is-valid" disabled id="couponcode" placeholder="network" style="border: 1px solid #4242429c;font-weight: 600;"
                                value="<?php echo 773284604; ?>">
                        </div>
                    </div>
                </div>
      <br>
          
                <div class="row mb-3">
                    <div class="col align-self-center">
                        <h5 class="mb-0">TRC20/1 USDT=1.7 AZN (USDT)</h5>
                    </div>
                    <div class="col-auto pe-3">
                        <a href="#" onclick="copy3();" class="link text-color-theme"><svg fill="none" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"style="color: green;border: 2px solid;border-radius: 50%;padding: 2px;width: 30px;height: 30px;">
    <path d="M12.1221 15.436L12.1221 3.39502" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
    <path d="M15.0381 12.5083L12.1221 15.4363L9.20609 12.5083" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
    <path d="M16.7551 8.12793H17.6881C19.7231 8.12793 21.3721 9.77693 21.3721 11.8129V16.6969C21.3721 18.7269 19.7271 20.3719 17.6971 20.3719L6.55707 20.3719C4.52207 20.3719 2.87207 18.7219 2.87207 16.6869V11.8019C2.87207 9.77293 4.51807 8.12793 6.54707 8.12793L7.48907 8.12793" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
  </svg></a>
                    </div>
                </div>
                
                <div class="row mb-2">
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="form-group mb-3">
                            <input type="text" id="binanceid" class="form-control is-valid" disabled id="couponcode" placeholder="USDT" style="border: 1px solid #4242429c;font-weight: 600;padding-left: 14px;padding-right: 27px;"
                                 value="TMJypA9je5dgCbgTzJpD1rcLmdbQ1Szdnx">
                        </div>
                    </div>
                    
                </div>


                <script>
                    

function copy1(elemanID) {
  var cop = document.createElement("div");
  cop.setAttribute("contentEditable", true);
  cop.innerHTML = document.getElementById('trc20').value;
  cop.setAttribute("onfocus", "document.execCommand('selectAll',false,null)"); 
  document.body.appendChild(cop);
  cop.focus();
  document.execCommand("copy");
  document.body.removeChild(cop);

  Swal.fire({
    title: '<i class="custom-swal-icon fas fa-check-circle"></i><span class="custom-swal-title"><?php echo translate('Copied'); ?></span>',
    icon: 'success',
    showConfirmButton: false,
    timer: 1000,
    timerProgressBar: true
  });
}


function copy2(elemanID) {
  var cop = document.createElement("div");
  cop.setAttribute("contentEditable", true);
  cop.innerHTML = document.getElementById('reflink').value;
  cop.setAttribute("onfocus", "document.execCommand('selectAll',false,null)"); 
  document.body.appendChild(cop);
  cop.focus();
  document.execCommand("copy");
  document.body.removeChild(cop);

  Swal.fire({
    title: '<i class="custom-swal-icon fas fa-check-circle"></i><span class="custom-swal-title"><?php echo translate('Copied'); ?></span>',
    icon: 'success',
    showConfirmButton: false,
    timer: 1000,
    timerProgressBar: true
  });
}

function copy3(elemanID) {
  var cop = document.createElement("div");
  cop.setAttribute("contentEditable", true);
  cop.innerHTML = document.getElementById('binanceid').value;
  cop.setAttribute("onfocus", "document.execCommand('selectAll',false,null)"); 
  document.body.appendChild(cop);
  cop.focus();
  document.execCommand("copy");
  document.body.removeChild(cop);

  Swal.fire({
    title: '<i class="custom-swal-icon fas fa-check-circle"></i><span class="custom-swal-title"><?php echo translate('Copied'); ?></span>',
    icon: 'success',
    showConfirmButton: false,
    timer: 1000,
    timerProgressBar: true
  });
}




                </script>

                </div>

                <?php  

                } 

                ?>

            </div>

            <?php  

            if ($_POST['www']) {
                    
    // Dosya yÃ¼klemesi iÃ§in gereken iÅŸlemler
$targetDirectory = "upload/";
$targetFile = $targetDirectory . basename($_FILES["payment_receipt"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($targetFile,PATHINFO_EXTENSION));

$supportedformats = array("image/jpeg", "image/jpg", "image/png");
if (in_array($_FILES['payment_receipt']['type'], $supportedformats)) {
} else {
                         echo '<script>
        var warnmodal = \'<div class="modal fade" id="warnmodal" tabindex="-1" role="dialog" aria-labelledby="warnModalLabel" aria-hidden="true">\'+
                            \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                                \'<div class="modal-content">\'+
                                    \'<div class="modal-header">\'+
                                        \'<h5 class="modal-title" id="warnModalLabel">'; echo translate('Error'); echo '</h5>\'+
                                        \'\'+
                                            \'\'+
                                        \'</button>\'+
                                    \'</div>\'+
                                    \'<div class="modal-body">\'+
                                            \'<span>'; echo translate('Geçersiz Dosya Formatı!'); echo '</span>\'+
                                            \'<br>\'+
                                            \'<br>\'+
                                            \'<button id="refPage" class="btn btn-primary btn-block btn-lg">'; echo translate('Yeniden Yükle'); echo '</button>\'+
                                    \'</div>\'+
                                    \'\'+
                                    \'</div>\'+
                                \'</div>\'+
                            \'</div>\'+
                        \'</div>\';
        $("body").append(warnmodal);
        $("#warnmodal").modal("show");
        $("#refPage").on("click", function() {
            location.href = window.location.href;
        });

    </script>';
    return;
}


// Resim dosyasÄ±nÄ± hedef klasÃ¶re taÅŸÄ±
if (move_uploaded_file($_FILES["payment_receipt"]["tmp_name"], $targetFile)) {
    echo "The file has been uploaded successfully.";
} else {
    echo "File upload error.";
}

                $AddPaymetnsBank = $spexcon->query("INSERT INTO `payments`(`id`, `user`, `pay`, `status`, `type`, `dekont`, `address2`, `tarih`, `fb_trace_id`) VALUES (NULL,'".$user_name."','".$pay."','islem','".$type."','".$targetFile."','NULL',current_timestamp(),'".$fb_trace_id."')");

                if ($AddPaymetnsBank) {
                    
                     echo '<script>
        var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
                            \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                                \'<div class="modal-content">\'+
                                    \'<div class="modal-header">\'+
                                        \'<h5 class="modal-title" id="alertModalLabel">'; echo translate('Successful'); echo '</h5>\'+
                                        \'\'+
                                            \'\'+
                                        \'</button>\'+
                                    \'</div>\'+
                                    \'<div class="modal-body">\'+
                                            \'<span>'; echo translate('Your Investment Transaction Has Been Successfully Performed!'); echo '</span>\'+
                                    \'</div>\'+
                                    \'\'+
                                    \'</div>\'+
                                \'</div>\'+
                            \'</div>\'+
                        \'</div>\';
        $("body").append(alertModal);
        $("#alertModal").modal("show");
    </script>';
  

// Telegram botunuzun API anahtarÄ±nÄ± buraya girin
$telegramApiKey = "6205705640:AAGxLKkMp2v1R8CDVdDiAJbC7nh6Lu-cbTI";

// AlÄ±cÄ±nÄ±n Telegram kullanÄ±cÄ± adÄ±nÄ± buraya girin
$telegramUsername = "6297786386";

// GÃ¶nderilecek mesajÄ± buraya girin
$message = "$user_name $pay USDT YatÄ±rÄ±m talebiniz var.";

// Telegram botu API URL'sini oluşturun
$url = "https://api.telegram.org/bot".$telegramApiKey."/sendMessage?chat_id=".$telegramUsername."&text=".urlencode($message);

// HTTP isteÄŸi yapÄ±n
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
curl_close($ch);

// Ana sayfaya yönlendirin
 sgo('1','my-settings');

                } else {

                    zalert('','error !','error');

                }

            }

            ?>

            <form method="POST" enctype="multipart/form-data">
            <h5> <?php echo translate('Ödəniş sübutu'); ?> </h6>
  <div class="row h-100 mb-4"style="
    background-color: #0c0a10;
    border-radius: 20px;
    width: 100%;
    padding: 10px;
    margin-left: 0px;
    margin-right: 5px;
    border: 1px solid #4242429c;
">
        <div class="col-12 d-grid">
            <input type="file" name="payment_receipt" required>
        </div>
    </div>
            <div class="row h-100 mb-4">
                <div class="col-12 d-grid">
                    <input type="submit" name="www" class="btn btn-primary btn-rounded shadow-sm" value="<?php echo translate('Təqdim edin'); ?>">
                </div>
            </div>
            </form>

        </div>
    


    </main>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.15/dist/sweetalert2.min.js"></script>



<?php require __DIR__ . '/footer.php'; ?>
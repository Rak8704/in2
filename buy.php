
<?php require __DIR__ . '/header.php'; ?>
<?php
    require_once('language.php');
?>
    <?php  

    $item_ids = htmlspecialchars($_GET['item']);

    if($item_ids==""){header("Location:home");}

    $bak = $spexcon->query("SELECT * FROM pakets WHERE id='".$item_ids."'");
    if (mysqli_num_rows($bak)<1) {
        header("Location:home");
    }

    foreach ($bak as $key) {
        
        $paket_isim    = htmlspecialchars($key['paket_name']);
        $paket_desc    = htmlspecialchars($key['paket_desc']);
        $paket_logo    = htmlspecialchars($key['paket_logo']);
        $paket_balance = htmlspecialchars($key['paket_balance']);
        $paket_ska     = htmlspecialchars($key['paket_ska']);

    }

    $gka = $paket_ska * 24 ;

    $hka = $gka * 7 ;

    $aka = $gka * 30 ;

    ?>
<html>
<head>
  
    <!-- Bootstrap kütüphanesi -->
  
</head>
<body>
 
    </div>

    <!-- jQuery ve Bootstrap kütüphaneleri -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>

    <?php
        // Uyarı mesajı göstermek için kod
    ?>
</body>
</html>
<div class="page-wraper">
    
    <!-- Preloader -->
    <div id="preloader" style="display: none;">
        <div class="spinner"></div>
    </div>
    <!-- Preloader end-->
    
    <!-- Header -->
    <header class="header">
        <div class="main-bar">
            <div class="container">
                <div class="header-content">
                    <div class="left-content">
                        <a href="home" class="">
                            <svg width="18" height="18" viewBox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9.03033 0.46967C9.2966 0.735936 9.3208 1.1526 9.10295 1.44621L9.03033 1.53033L2.561 8L9.03033 14.4697C9.2966 14.7359 9.3208 15.1526 9.10295 15.4462L9.03033 15.5303C8.76406 15.7966 8.3474 15.8208 8.05379 15.6029L7.96967 15.5303L0.96967 8.53033C0.703403 8.26406 0.679197 7.8474 0.897052 7.55379L0.96967 7.46967L7.96967 0.46967C8.26256 0.176777 8.73744 0.176777 9.03033 0.46967Z" fill="#a19fa8"></path>
                            </svg>
                        </a>
                    </div>
                    <div class="mid-content">
                        <h5 class="mb-0">Buy Package</h5>
                    </div>
                    <div class="right-content">
                        
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- Header End -->
        
    <!-- Page Content -->
    <div class="page-content bottom-content">
        <div class="content-body">
            <div class="container"> 
                <div class="overlay-black-light">
                    <center><img src="<?php echo $paket_logo; ?>" class="fluid-img" width="150" alt=""></center>
                </div>
                <br>
                <div class="border-bottom">
                    
                     
                            <h4 class="title" style="color: white; text-align: center;"><?php echo $paket_isim; ?></h4>
                        
                    </div>
                </div>
                <div class="border-bottom">
                    <div class="align-items-center" style="color: white; text-align: center;">
                       
                        <div class="ms-3">
                            <br>
                            <span class="align-items-center" style="color: grey; text-align: center;">Saatlik</span>
                            <h6 class="mb-0" style="color: white; text-align: center;"><?php echo $paket_ska; ?> TRX</h6>
                        </div>
                    </div>
                     <div class="align-items-center">
                       <br>
                        <div class="ms-3">
                            <span class="d-block mb-2 light-text" style="color: grey; text-align: center;">Günlük</span>
                            <h6 class="mb-0" style="color: white; text-align: center;"><?php echo $gka; ?> TRX</h6>
                        </div>
                    </div>
                    <div class="align-items-center">
                       <br>
                        <div class="ms-3" style="color: white; text-align: center;">
                            <span class="d-block mb-2 light-text" style="color: grey; text-align: center;">Haftalık</span>
                            <h6 class="mb-0" style="color: white; text-align: center;"><?php echo $hka; ?> TRX</h6>
                        </div>
                    </div>
                    <div class="align-items-center" style="color: white; text-align: center;">
                        <br>
                        <div class="ms-3">
                            <span class="align-items-center" style="color: grey; text-align: center;">Aylık</span>
                            <h6 class="mb-0" style="color: white; text-align: center;"><?php echo $aka; ?> TRX</h6>
                            <br>
                        </div>
                    </div>
                </div>
                <br>
                <form method="POST">
                 <div class="footer-btn d-flex align-items-center">
                <input type="submit" name="buy" class="btn mt-2 btn-primary w-100 btn-rounded" value="SATIN AL">
            </form>
            </div>
            </div>    
        </div>
    </div>


    
</div>



    

<?php  


            if ($_POST['buy']) {
            
                if ($user_balance>=$paket_balance) {

                    $buysinsert = $spexcon->query(" INSERT INTO `repacks`(`id`, `paket_id`, `user`, `tarih`) VALUES (NULL,'".$item_ids."','".$user_name."',current_timestamp()) ");

                    $edbugsschd = $spexcon->query(" UPDATE users SET `balance`=balance-'".$paket_balance."' WHERE user='".$user_name."' ");

                    $insertusx1 = $spexcon->query("INSERT INTO `logs`(`id`, `user`, `type`, `amount`, `tarih`) VALUES (NULL,'".$user_name."','Paket Satın Alım','".$paket_balance."',current_timestamp())");

                    if ($buysinsert) {
                       
                         echo '<script>
        var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
                            \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                                \'<div class="modal-content">\'+
                                    \'<div class="modal-header">\'+
                                        \'<h5 class="modal-title" id="alertModalLabel">İşlem Başarılı</h5>\'+
                                        \'\'+
                                            \'\'+
                                        \'</button>\'+
                                    \'</div>\'+
                                    \'<div class="modal-body">\'+
                                        \'<p>Satın alma işlemi başarıyla gerçekleşti!</p>\'+
                                    \'</div>\'+
                                    \'\'+
                                    \'</div>\'+
                                \'</div>\'+
                            \'</div>\'+
                        \'</div>\';
        $("body").append(alertModal);
        $("#alertModal").modal("show");
    </script>';
sgo('2', 'home');

                    } else {

                         echo '<script>
        var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
                            \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                                \'<div class="modal-content">\'+
                                    \'<div class="modal-header">\'+
                                        \'<h4 class="modal-title" id="alertModalLabel">Hata</h4>\'+
                                        \'\'+
                                            \'\'+
                                        \'</button>\'+
                                    \'</div>\'+
                                    \'<div class="modal-body">\'+
                                        \'<p>Yetersiz Bakiye!</p>\'+
                                    \'</div>\'+
                                    \'\'+
                                    \'</div>\'+
                                \'</div>\'+
                            \'</div>\'+
                        \'</div>\';
        $("body").append(alertModal);
        $("#alertModal").modal("show");
    </script>';
sgo('1', 'packets');
                        
                    }
                                 
                } else {
 echo '<script>
        var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
                            \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                                \'<div class="modal-content">\'+
                                    \'<div class="modal-header">\'+
                                        \'<h4 class="modal-title" id="alertModalLabel">Hata</h4>\'+
                                        \'\'+
                                            \'\'+
                                        \'</button>\'+
                                    \'</div>\'+
                                    \'<div class="modal-body">\'+
                                        \'<p>Yetersiz Bakiye!</p>\'+
                                    \'</div>\'+
                                    \'\'+
                                    \'</div>\'+
                                \'</div>\'+
                            \'</div>\'+
                        \'</div>\';
        $("body").append(alertModal);
        $("#alertModal").modal("show");
    </script>';
sgo('1', 'packets');
                    
                }
                

            }


?>

          


    <br><br>

<?php require __DIR__ . '/footer.php'; ?>
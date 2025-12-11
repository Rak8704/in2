<?php require __DIR__ . '/header.php'; ?>
<?php
    require_once('language.php');
?>

<header class="header transparent">
        <div class="main-bar">
            <div class="container">
                <div class="header-content">
                    <div class="left-content">
                        <a href="my-settings" class="">
                            <svg width="18" height="18" viewBox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9.03033 0.46967C9.2966 0.735936 9.3208 1.1526 9.10295 1.44621L9.03033 1.53033L2.561 8L9.03033 14.4697C9.2966 14.7359 9.3208 15.1526 9.10295 15.4462L9.03033 15.5303C8.76406 15.7966 8.3474 15.8208 8.05379 15.6029L7.96967 15.5303L0.96967 8.53033C0.703403 8.26406 0.679197 7.8474 0.897052 7.55379L0.96967 7.46967L7.96967 0.46967C8.26256 0.176777 8.73744 0.176777 9.03033 0.46967Z" fill="#a19fa8"></path>
                            </svg>
                        </a>
                    </div>
                    <div class="mid-content">
                        <h5><?php echo translate('Parolun yenilənməsi'); ?></h5>
                    </div>
                    <div class="right-content">
                    </div>
                </div>
            </div>
        </div>
    </header>
    <br>
    <br>

    <?php 

    if ($_POST) {

        $pass1 = htmlspecialchars($_POST['newpass1']);
        $pass2 = htmlspecialchars($_POST['newpass2']);

        if ($pass1==$pass2) {
            $ups = $spexcon->query("UPDATE users SET pass='".$pass1."' WHERE user='".$user_name."' ");
            if ($ups) {
                zalert('<script>
        var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
                            \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                                \'<div class="modal-content">\'+
                                    \'<div class="modal-header">\'+
                                        \'<h5 class="modal-title" id="alertModalLabel">'. translate('Successful') .'</h5>\'+
                                        \'\'+
                                            \'\'+
                                        \'</button>\'+
                                    \'</div>\'+
                                    \'<div class="modal-body">\'+
                                        \'<p>'. translate('Your password has been updated!') .'</p>\'+
                                    \'</div>\'+
                                    \'\'+
                                    \'</div>\'+
                                \'</div>\'+
                            \'</div>\'+
                        \'</div>\';
        $("body").append(alertModal);
        $("#alertModal").modal("show");
    </script>');
                sgo('1','my-settings');
            }
        } else {
            zalert('Hata', translate('Passwords entered do not match'),'error');
        }
       
    }


    ?>

<br><br>
    <form method="POST">
        
        <div class="container">
            
            <div class="basic-form">

                     
                                    <div class="mb-3 form-input">
                                        <span class="input-icon">
                                           <i class="fa fa-lock"></i>
                                        </span>
                                        <input type="password" class="form-control" placeholder="<?php echo translate('yeni parol'); ?>" required name="newpass1">
                                    </div>

                                     <div class="mb-3 form-input">
                                        <span class="input-icon">
                                           <i class="fa fa-lock"></i>
                                        </span>
                                        <input type="password" class="form-control" placeholder="<?php echo translate('yeni parolun təkrarı'); ?>" required name="newpass2">
                                    </div>
                                  
                                    <button type="submit" class="btn btn-primary btn-block btn-lg"><?php echo translate('Yeniləyin'); ?></button>

                           
            </div>

        </div>

    </form>
                

                    
<?php require __DIR__ . '/footer.php'; ?>
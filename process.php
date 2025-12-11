<?php
    require_once('language.php');
?>
 <?php require __DIR__ . '/header.php'; 
 ini_set('display_errors', 1);
error_reporting(E_ALL);
?>
 
<?php
if (isset($_POST['buy'])) {
    $item_id = $_POST['item_id'];
    $paket_balance = $_POST['paket_balance'];
    
    if ($user_balance >= $paket_balance) {
        $buysinsert = $spexcon->query("INSERT INTO `repacks`(`id`, `paket_id`, `user`, `tarih`) VALUES (NULL,'".$item_id."','".$user_name."',current_timestamp()) ");
        $edbugsschd = $spexcon->query("UPDATE users SET `balance`=balance-'".$paket_balance."' WHERE user='".$user_name."' ");
        $insertusx1 = $spexcon->query("INSERT INTO `logs`(`id`, `user`, `type`, `amount`, `tarih`) VALUES (NULL,'".$user_name."','Paket Satın Alım','".$paket_balance."',current_timestamp())");
        
        if ($buysinsert) {
            echo '<script>
            var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
            \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
            \'<div class="modal-content">\'+
            \'<div class="modal-header">\'+
            \'<h4 class="modal-title" id="alertModalLabel" style="font-weight:200;" >'; echo translate('İşlem Başarılı'); echo '</h4>\'+
            \'\'+
            \'\'+
            \'</button>\'+
            \'</div>\'+
            \'<div class="modal-body">\'+
            \'<p>'; echo translate('Satın alma işlemi başarıyla gerçekleşti!'); echo '</p>\'+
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
        } else {
            echo '<script>
            var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
            \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
            \'<div class="modal-content">\'+
            \'<div class="modal-header">\'+
            \'<h4 class="modal-title" id="alertModalLabel" style="font-weight:200;">'; echo translate('Hata'); echo '</h4>\'+
            \'\'+
            \'\'+
            \'</button>\'+
            \'</div>\'+
            \'<div class="modal-body">\'+
            \'<p>'; echo translate('Yetersiz Bakiye!'); echo '</p>\'+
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
        \'<h4 class="modal-title" id="alertModalLabel" style="font-weight:200;">'; echo translate('Hata'); echo '</h4>\'+
        \'\'+
        \'\'+
        \'</button>\'+
        \'</div>\'+
        \'<div class="modal-body">\'+
        \'<p>'; echo translate('Yetersiz Bakiye!'); echo '</p>\'+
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

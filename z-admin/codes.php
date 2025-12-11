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
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.min.js" integrity="sha512-3dZ9wIrMMij8rOH7X3kLfXAzwtcHpuYpEgQg1OA4QAob1e81H8ntUQmQm3pBudqIoySO5j0tHN4ENzA6+n2r4w==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js" integrity="sha512-3gJwYpMe3QewGELv8k/BX9vcqhryRdzRMxVfq6ngyWXwo03GFEzjsUm8Q7RZcHPHksttq7/GFoxjCVUjkjvPdw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js" integrity="sha512-F636MAkMAhtTplahL9F6KmTfxTmYcAcjcCkyu0f0voT3N/6vzAuJ4Num55a0gEJ+hRLHhdz3vDvZpf6kqgEa5w==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-toggle/2.2.2/css/bootstrap-toggle.css" integrity="sha512-9tISBnhZjiw7MV4a1gbemtB9tmPcoJ7ahj8QWIc0daBCdvlKjEA48oLlo6zALYm3037tPYYulT0YQyJIJJoyMQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
         
         .btn-default {
             background-color: white;
         }
         .toggle-on.btn, .toggle-off.btn {
             display: flex;
             align-items: center;
             justify-content: center;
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
      <h2 class="text-center">Kod Sistemi</h2><br>
          <button id="newCode" class="btn btn-primary btn-sm codesBtn" data-id="0" data-act="Add" data-bs-toggle="modal" data-bs-target="#codesModal"><i class="las la-plus"></i> Add New</button>
       <!--<center>   <a href="onaylicekilis.php" class="button">Aktif Kodlar</a>
   <a href="redyatirimlar.php" class="re-button">Aktif Olmayan Kodlar</a> 
      <a href="redyatirimlar.php" class="orange-button">Biten Kodlar</a></center>  -->
      <div class="table-responsive"style="
    height: 700px;
">
    <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">Code</th>
                            <th scope="col">Limit</th>
                            <th scope="col">Used</th>
                            <th scope="col">Amount</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $getdb = $spexcon->query("SELECT * FROM codes ORDER BY id DESC");
                        
                        foreach ($getdb as $key) {
                            $id=$key['id'];
                            $code=$key['code'];
                            $limit=$key['limit'];
                            $used=$key['used'];
                            $amount=$key['amount'];
                            $status=$key['status'];
            
                            $amountformat = number_format($amount, 2, '.', '');
                            $imported=0;

      /*          
    foreach ($code->sortByDesc(function($code) {
        if ($code->status == 1 && $code->lımıt != $code->used) {
            return 2; // Active olanlar
        } elseif ($code->status == 0) {
            return 1; // Inactive olanlar
        } else {
            return 0; // Empty olanlar
        }
    }) as $code) 
    */
                          echo "<tr>
                            <td data-label='Code'>$code</td>
                            <td data-label='Limit'>$limit</td>
                            <td data-label='Used' class='font-weight-bold'>$used</td>

                            <td data-label='Amount'>$amountformat</td>

                            <td data-label='Status'>" .
                                ($status == 1 ? "<span class='badge rounded-pill text-bg-success'>Active</span>" : "<span class='badge rounded-pill text-bg-danger'>Inactive</span>") .
                                ($limit == $used ? "<span class='badge rounded-pill text-bg-warning mt-1'>Empty</span>" : "") . "
                            </td>

                            <td data-label='Action' class='d-flex'>
                                <button class='btn btn-primary btn-sm codesBtn m-1' data-id='$id' data-code_name='$code' data-code_limit='$limit' data-code_amount='$amountformat' data-status='$status' data-act='Edit'>
                                    <i class='la la-pencil'></i> Edit
                                </button>
                                
                                <a href='./codelog.php?id=$id'>
                                  <button class='btn btn-warning btn-sm logBtn m-1'>
                                    <i class='la la-archive'></i> Log
                                </button>
                                </a>" .
                                
                                ($status == 1 ?
                                    "<form method='POST' class='d-flex m-1'>
                                        <input type='hidden' name='id' value='$id'>
                                        <input type='submit' name='disable' value='disable' class='btn btn-sm btn-danger ms-1 confirmationBtn' data-question='Are you sure to disable this code?'>
                                    </form>"
                                :
                                    "<form method='POST' class='d-flex m-1'>
                                        <input type='hidden' name='id' value='$id'>
                                        <input type='submit' name='enable' value='enable' class='btn btn-sm btn-success ms-1 confirmationBtn' data-question='Are you sure to enable this code?'>
                                    </form>"). "
                            </td>
                        </tr>";
                        $imported++;
                        }
                        
                        if ($imported==0){
                            echo "<tr>
                                <td class='text-muted text-center' colspan='100%'>Herhangi bir veri bulunamadı</td>
                            </tr>";
                             exit;
                        }
                        ?>
        </tbody>
    </table>
</div>

</div>
</div>



<div class="modal fade" id="codesModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title"><span class="act"></span>Special Code System</h5>
            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                x
            </button>
            </div>
            <form method='POST'>
                <input type="hidden" name="id">
                <input type="hidden" name="action">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="code_name">Code</label>
                        <input type="text" class="form-control" name="code_name" placeholder="Code" required>
                    </div>
                    <div class="form-group">
                        <label for="code_limit">Limit</label>
                        <input type="number" class="form-control" name="code_limit" placeholder="Code Ad Limit" required>
                    </div>
                    <div class="form-group">
                        <label for="code_amount">Amount</label>
                        <div class="input-group">
                            <input type="text" class="form-control has-append" name="code_amount" placeholder="Price of code" required>
                            <div class="input-group-text">AZ</div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <input type="checkbox" data-width="100%" data-height="50" data-onstyle="success" data-offstyle="danger" data-bs-toggle="toggle" data-on="Enable" data-off="Disable" name="status">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary w-100">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>




<br><br>
<div id="back-top" style="display: none;">
<a title="Go to Top" href="#">
<i class="ti-angle-up"></i>
</a>
</div>

<script>
        // program to generate random strings

        // declare all characters
        const characters ='ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';

        function generateString(length) {
            let result = '';
            const charactersLength = characters.length;
            for ( let i = 0; i < length; i++ ) {
                result += characters.charAt(Math.floor(Math.random() * charactersLength));
            }

            return result;
        }

        $(document).ready(function() {
            $('#newCode').click(function() {
                $('input[name=code_name]').val(generateString(40));
            });
        });
    </script>
<script>
    (function($){
        "use strict";
        $('.codesBtn').on('click', function() {
            var modal = $('#codesModal');
            modal.find('.act').text($(this).data('act'));
            modal.find('input[name=id]').val($(this).data('id'));
            modal.find('input[name=action]').val($(this).data('act'));
            modal.find('input[name=code_name]').val($(this).data('code_name'));
            modal.find('input[name=code_limit]').val($(this).data('code_limit'));
            modal.find('input[name=code_amount]').val($(this).data('code_amount'));
            modal.find('input[name=status]').bootstrapToggle($(this).data('status') == 1 ? 'on' : 'off');
            if($(this).data('id') == 0){
                modal.find('form')[0].reset();
            }
            modal.modal('show');
        });
    })(jQuery);
</script>
</body>
</html>

<?php 

if ($_POST['disable']) {
    $codeId = htmlspecialchars($_POST['id']);

    $disable =  $spexcon->query("UPDATE codes set `status`='2' WHERE id='".$codeId."'");
    if ($disable) {
        echo "<script>alert('Status Disable olarak güncellendi.');</script>";
        header("Refresh:1;url=codes.php");
    }
}  

if ($_POST['enable']) {
    $codeId = htmlspecialchars($_POST['id']);

    $enable =  $spexcon->query("UPDATE codes set `status`='1' WHERE id='".$codeId."'");
    if ($enable) {
        echo "<script>alert('Status Enable olarak güncellendi.');</script>";
        header("Refresh:1;url=codes.php");
    }
}  

if (htmlspecialchars($_POST['action']) == 'Add') {
    $Code = htmlspecialchars($_POST['code_name']);
    $CodeLimit = htmlspecialchars($_POST['code_limit']);
    $CodeAmount = htmlspecialchars($_POST['code_amount']);

    if (isset($_POST["status"]) && $_POST["status"] == "on") {
        $Status = "1";
    } else {
        $Status = "2";
    }
    
    $addnew =  $spexcon->query("INSERT INTO `codes`(`code`, `limit`, `amount`, `status`) VALUES ('".$Code."','".$CodeLimit."','".$CodeAmount."','".$Status."')");
    if ($addnew) {
        echo "<script>alert('Yeni kod başarıyla eklendi.');</script>";
        header("Refresh:1;url=codes.php");
    }
}

if (htmlspecialchars($_POST['action']) == 'Edit') {
    $id = htmlspecialchars($_POST['id']);
    $Code = htmlspecialchars($_POST['code_name']);
    $CodeLimit = htmlspecialchars($_POST['code_limit']);
    $CodeAmount = htmlspecialchars($_POST['code_amount']);

    if (isset($_POST["status"]) && $_POST["status"] == "on") {
        $Status = "1";
    } else {
        $Status = "2";
    }
    
    $editcode =  $spexcon->query("UPDATE codes set `code`='$Code', `limit`='$CodeLimit', `amount`='$CodeAmount', `status`='$Status' WHERE id='".$id."'");
    if ($editcode) {
        echo "<script>alert('Kod başarıyla düzenlendi.');</script>";
        header("Refresh:1;url=codes.php");
    }
}


?>
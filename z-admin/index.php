<?php
require __DIR__ . '/../app/config.php';

$error_message = '';

if ($_POST) {
    $user = htmlspecialchars($_POST['user']);
    $pass = htmlspecialchars($_POST['pass']);

    $get  = $spexcon->query("SELECT * FROM admin WHERE admin_user='$user'");

    $num_rows = $get->num_rows; // sorgudan dönen sonuç sayısı

    if ($num_rows == 1) { // sorgudan sadece 1 sonuç dönerse
        foreach ($get as $key) {
            $dbuser = $key['admin_user'];
            $dbpass = $key['admin_pass'];
        }

        if ($user==$dbuser && $pass==$dbpass) {
            $_SESSION['adminlogin'] = true ;
            Header("Location:dashboard.php");
        } else {
            $error_message = 'Kullanıcı adı veya şifre hatalı.';
        }
    } else { // sorgudan sonuç dönmediyse
        $error_message = 'Kullanıcı adı veya şifre hatalı.';
    }
}
?>

<!DOCTYPE html>
<html lang="zxx">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Admin</title>
    <link rel="icon" href="img/logo.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.0/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.0/js/bootstrap.min.js"></script>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="login_form_inner">
                    <?php if ($error_message != ''): ?>
                        <p class="text-danger"><?php echo $error_message; ?></p>
                    <?php endif; ?>

                    <form action="" method="post">
                        <h3>Giriş Yap</h3>
                        <div class="form-group">
                            <input type="text" class="form-control" name="user" placeholder="Kullanıcı Adı" required>
                        </div>
                        <div class="form-group">
                            <input type="password" class="form-control" name="pass" placeholder="Şifre" required>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-block btn-primary">Giriş Yap</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
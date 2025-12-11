<?php require __DIR__ . '/app/config.php';
date_default_timezone_set('Asia/Baku');?>
<!DOCTYPE html>
<html lang="en">
   <body> 
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="<?php echo $base_desc; ?>">
    <meta name="author" content="SeX">
    <title>Viyotrder</title>
    <link rel="icon" href="<?php echo $base_logo; ?>" type="image/png">
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Racing+Sans+One&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
     <link href="https://unpkg.com/ionicons@4.5.10-0/dist/css/ionicons.min.css"
    <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-4G8G1YQ9YZ"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-4G8G1YQ9YZ');
</script>
    
</head>
  <?php 
  date_default_timezone_set('Asia/Baku');
    $username = $_SESSION['username'];

    $stmt = $spexcon->prepare("SELECT * FROM users WHERE user=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        $user_id        = $row['id'];
        $user_name      = $row['user'];
        $user_phone     = $row['phone'];
        $user_pass      = $row['pass'];
        $user_code      = $row['code'];
        $user_balancex  = $row['balance'];
        $user_balance   = floor($user_balancex * 100) / 100;
        $user_ref_code  = $row['ref_code'];
        $user_ref_old   = $row['ref_old'];
        $user_ref_top   = $row['ref_top'];
        $user_ip        = $row['ip'];
        $user_usdt      = $row['usdt'];
        $user_bank_iban = $row['bank_iban'];
        $user_bank_name = $row['bank_name'];
        $user_reg_date  = $row['reg_date'];

        $link = $web."/register?refcode=$user_ref_code";
    }

    $stmt->close();
?>

<script src="https://unpkg.com/ionicons@4.5.10-0/dist/ionicons.js"></script>
    <!-- JavaScripts -->
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper('.swiper-container', {
            slidesPerView: 'auto',
            spaceBetween: 30,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });
    </script>
</body>
</html>
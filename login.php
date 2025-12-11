<?php
    require_once('language.php');
?>
<!doctype html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1, viewport-fit=cover" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#000000">
    <title>Viyotrader</title>
    <meta name="description" content="Viyotrader">
    <meta name="keywords" content="bootstrap, wallet, banking, fintech mobile template, cordova, phonegap, mobile, html, responsive" />
    <link rel="icon" type="image/png" href="assets/img/favicon.png" sizes="32x32">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/logo.png">
    <link rel="stylesheet" href="assets/css/style2.css">
    <link rel="manifest" href="__manifest.json">
    <style>
        body {
  background: radial-gradient(ellipse at bottom, #1B2735 0%, #090A0F 100%);
  margin: 0;
  overflow: hidden;
}

        .modal-title {
    color: #cdcdcd;
    font-weight: 600;
    font-size: 20px;
}
.modal-body{
        text-align: center;
        font-weight: 600;
        padding: 5px;
}
.modal-content{
    background: rgb(11 9 23 / 48%);
    box-shadow: 0 8px 32px 0 rgb(31 38 135 / 37%);
    backdrop-filter: blur( 1.5px );
    -webkit-backdrop-filter: blur( 2.5px );
    border-radius: 10px;
    border: 1px solid rgb(84 84 84 / 18%);
}
    .modal .modal-dialog .modal-content
    {
    background: rgb(11 9 23 / 48%);
    box-shadow: 0 8px 32px 0 rgb(31 38 135 / 37%);
    backdrop-filter: blur( 1.5px );
    -webkit-backdrop-filter: blur( 2.5px );
    border-radius: 10px;
    border: 1px solid rgb(84 84 84 / 18%);
}
    </style>
</head>
   <!-- loader -->
    <div id="loader">
        <img src="assets/img/bitcoin.png" alt="icon" class="loading-icon">
    </div>
    <!-- * loader -->
<canvas style="z-index: -1200;position: absolute;"></canvas>
<script>
    // canvas setup
const canvas = document.querySelector('canvas');
canvas.width = window.innerWidth;
canvas.height = window.innerHeight;
const ctx = canvas.getContext('2d');

// watch for browser resizing, reinitialize stars
window.addEventListener('resize', function() {
  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;
  init();
});


function Star(x, y, width, speed) {
  this.x = x;
  this.y = y;
  this.width = width;
  this.speed = speed;
  this.color = "#fff";
  
  this.draw = function() {
    ctx.fillStyle = this.color;
    ctx.fillRect(this.x, this.y, width, width);
  }

  this.update = () => {
    // check bounds
    if (this.x + this.width > innerWidth) {
      this.x = 0;
    }
    this.x += this.speed;

    this.draw();
  }
}

// Star dimensions and speed
const stars = {
  nearStar : {
    width : 3,
    speed : 0.2
  },
  midStar : {
    width : 2,
    speed : 0.1
  },
  farStar : {
    width : 1,
    speed : 0.025
  }
};

let starArray = [];

// clear starArray and generate 3 layers of stars randomly
function init() {

  starArray = [];
  // nearest stars
  for (let i=0; i < 50; ++i) {
    const x = Math.random() * (innerWidth - stars.nearStar.width);
    const y = Math.random() * (innerHeight - stars.nearStar.width);
    starArray.push(new Star(x, y, stars.nearStar.width, stars.nearStar.speed));
  }

  // mid-distance stars
  for (let i=0; i < 100; ++i) {
    const x = Math.random() * (innerWidth - stars.midStar.width);
    const y = Math.random() * (innerHeight - stars.midStar.width);
    starArray.push(new Star(x, y, stars.midStar.width, stars.midStar.speed));
  }

  // farthest stars
  for (let i=0; i < 350; ++i) {
    const x = Math.random() * (innerWidth - stars.farStar.width);
    const y = Math.random() * (innerHeight - stars.farStar.width);
    starArray.push(new Star(x, y, stars.farStar.width, stars.farStar.speed));
  }
}

// loop to call update function on each star
function animate() {
  requestAnimationFrame(animate);
  ctx.clearRect(0, 0, innerWidth, innerHeight);

  for (var star of starArray) {
    star.update();
  }
}

init();
animate();
</script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
<?php require __DIR__ . '/app/header.php'; ?>
    <?php  


    if ($_POST['login']) {

        $username = htmlspecialchars($_POST['user']);
        $password = htmlspecialchars($_POST['pass']);


        $tara1   = $spexcon->query("SELECT * FROM users WHERE user='".$username."' ");
        $numrow1 = mysqli_num_rows($tara1);

        $tara2   = $spexcon->query("SELECT * FROM users WHERE user='".$username."' AND pass='".$password."' ");
        $numrow2 = mysqli_num_rows($tara2);

        if ($numrow1==0) {

            zalert('', translate('Yanlış hesab adı'),'error');
            
        } else {

            if ($numrow2==0) {

                zalert('', translate('Yanlış parol'),'error');

            } else {

                $_SESSION['userlogin'] = true ;

                $_SESSION['username']  = "$username";

                echo('<script>
        var alertModal = \'<div class="modal fade" id="alertModal" tabindex="-1" role="dialog" aria-labelledby="alertModalLabel" aria-hidden="true">\'+
                            \'<div class="modal-dialog modal-dialog-centered" role="document">\'+
                                \'<div class="modal-content">\'+
                                    \'<div class="modal-header">\'+
                                        \'<h5 class="modal-title" id="alertModalLabel">'. translate('Uğurlu') .'</h5>\'+
                                    \'</div>\'+
                                    \'<div class="modal-body">\'+
                                        \'<p>'. translate('Uğurla daxil oldu!') .'</p>\'+
                                    \'</div>\'+
                                    \'</div>\'+
                                \'</div>\'+
                            \'</div>\'+
                        \'</div>\';
        $("body").append(alertModal);
        $("#alertModal").modal("show");
    </script>');

                sgo('1','home');

            }

        }

    }


    ?>
    
<body>

 

  

    <!-- App Capsule -->
    <div id="appCapsule">

        <div class="section mt-2 text-center">
          <br> <br><br> <h1 style="color: white; font-size:40px;"><?php echo translate('Daxil ol'); ?></h1>
       
        </div>
        <div class="section mb-5 p-2">

         <form class="" method="POST">
                <div class="card" style="
    background: rgba(22, 17, 41, 0.26);
    border-radius: 16px;
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(3.1px);
    -webkit-backdrop-filter: blur(4.1px);
">
                    <div class="card-body pb-1">
                        <div class="form-group basic">
                            <div class="input-wrapper">
                                <label class="label" for="user"><?php echo translate('Hesab adı'); ?></label>
                                <input type="text" class="form-control" name="user" placeholder="<?php echo translate('hesab adını daxil edin'); ?>" style="
    color: white;
">
                                <i class="clear-input">
                                    <ion-icon name="close-circle"></ion-icon>
                                </i>
                            </div>
                        </div>

                        <div class="form-group basic">
                            <div class="input-wrapper">
                                <label class="label" for="password1"><?php echo translate('Parol'); ?></label>
                                <input type="password" class="form-control" autocomplete="off"
                                    placeholder="<?php echo translate('parolu daxil edin'); ?>" name="pass" style="
    color: white;
">
                                <i class="clear-input">
                                    <ion-icon name="close-circle"></ion-icon>
                                </i>
                            </div>
                        </div>
                    </div>
                </div>


               
                     
                    </div>
                    <div></div>
                </div>

                <div class="form-button-group  transparent">
                  <input type="submit" name="login" class="btn" value="<?php echo translate('Daxil Ol'); ?>"style="
    border-color: #6236ff30 !important;
    color: #FFFFFF !important;
    text-align: center;
    height: 52px;
    padding: 3px 25px;
    font-size: 17px;
    max-width: 100%;
    width: 100%;
    margin: 10px;
    background: rgba(98, 54, 255, 0.21);
    border-radius: 16px;
    backdrop-filter: blur(2.4px);

">
 <a href="register" type="submit" class="btn" value="<?php echo translate('Qeydiyyat'); ?>"style="
    max-width: 100%;
    border-color: #42b13536;
    color: #FFFFFF;
    text-align: center;
    height: 52px;
    padding: 25px;
    font-size: 17px;
    width: 100%;
    margin: 20px;
    background: rgba(66, 177, 53, 0.21);
    border-radius: 16px;
    backdrop-filter: blur(2.4px);
}

"><?php echo translate('Qeydiyyat'); ?></a>
                </div>

            </form>
        </div>

    </div>
    <!-- * App Capsule -->



    <!-- ========= JS Files =========  -->
    <!-- Bootstrap -->
    <script src="assets/js/lib/bootstrap.bundle.min.js"></script>
    <!-- Ionicons -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
    <!-- Splide -->
    <script src="assets/js/plugins/splide/splide.min.js"></script>
    <!-- Base Js File -->
    <script src="assets/js/base.js"></script>


</body>

</html>
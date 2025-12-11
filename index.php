<?php  

ob_start();
session_start();
error_reporting(0);

if ($_SESSION['userlogin']==true) {
	header("Location:home");
} else {
	header("Location:login");
}

?>
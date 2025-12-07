<?php
include_once('../../navbar.php');
include_once('../../controller/authController.php');
$auth = new AuthController();
$auth->logout();

header("Location: login.php");
exit;
?>

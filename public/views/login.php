<?php
include_once('../../navbar.php');
include_once('../../controller/authController.php');
$auth = new AuthController();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $qutid = trim($_POST['qutid']);
    $password = trim($_POST['password']);

    if ($auth->login($qutid, $password)) {
        if($_SESSION['user_type']==2){
        header("Location: " . rtrim($directory, '/') . "/index.php");
        exit;
        }
        elseif($_SESSION['user_type']==1){
            header("Location: " . rtrim($directory, '/') . "/index.php");
            exit; 
        }

    } else {
        $error = "Incorrect QUT ID or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo rtrim($directory, '/'); ?>/public/css/login.css">
    <title>QUTBA- Login</title>
</head>
<body>
    <div class="login_form">
        <img src="<?php echo rtrim($directory, '/'); ?>/public/resources/logo.jpg" class="card-img-top" alt="...">
        <h1>Welcome Back!</h1>    
        <form method="POST" action="">
            <input type="text" name='qutid' placeholder="Enter your QUT ID" required><br>
            <input type="password" name='password' placeholder="Enter your password" required><br>
            <button type="submit">Login</button>
        </form>
        <p>Not a member of QUTBA yet?<a href="<?php echo rtrim($directory, '/'); ?>/public/views/register.php"> Register Now!</a></p>
    </div>

</body>
</html>
<?php
include_once('../../navbar.php');
include_once('../../controller/authController.php');
$auth = new AuthController();

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name     = $_POST['name'];
    $contact  = $_POST['contact'];
    $qut_id   = $_POST['qutid'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $result = $auth->register($name, $contact, $qut_id, $email, $password);

    if ($result === true) {
        header("Location: login.php?registered=".$name);
        exit;
    } else {
        $message = $result;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo rtrim($directory, '/'); ?>/public/css/login.css">
    <title>QUTBA- Register</title>
</head>
<body>
    <div class="login_form">
        <img src="<?php echo rtrim($directory, '/'); ?>/public/resources/logo.jpg" class="card-img-top" alt="...">
        <h1>Welcome To QUTBA!</h1>    
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Enter your full name" required><br>
            <input type="text" name="contact" placeholder="Enter your contact number"  maxlength="10" pattern="\d{10}" title="Please enter a 10-digit phone number" required><br>
            <input type="text" name="qutid" placeholder="Enter your QUT ID" required><br>
            <input type="email" name="email" placeholder="Enter your email address" required><br>
            <input type="password" name="password" placeholder="Enter your password" required><br>
            <input type="hidden" name="user_type" value="2">
            <button type="submit">Register</button>
        </form>
        <?php if(!empty($message)): ?>
            <p style="color:red;"><?php echo $message; ?></p>
        <?php endif; ?>
        <p>Already a member of QUTBA?<a href="<?php echo rtrim($directory, '/'); ?>/public/views/login.php"> Login Now!</a></p>
    </div>

</body>
</html>
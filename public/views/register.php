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
            <div class="terms">
                <input type="checkbox" class='check' id="agree" required>
                <label for="agree">
                    I agree to the 
                    <a href="#" onclick="openTerms(event)">Terms & Conditions</a>
                </label>
            </div>
            <button type="submit">Register</button>
        </form>
        <?php if(!empty($message)): ?>
            <p style="color:red;"><?php echo $message; ?></p>
        <?php endif; ?>
        <p>Already a member of QUTBA?<a href="<?php echo rtrim($directory, '/'); ?>/public/views/login.php"> Login Now!</a></p>
    </div>
<!-- Terms & Conditions Modal -->
<div id="termsModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeTerms()">&times;</span>
        <h2>Terms & Conditions</h2>
        <p>
            By registering with QUTBA, you agree to provide accurate information
            and use the platform responsibly. Any misuse, false data, or violation
            of university policies may result in account suspension.
        </p>
        <p>
            Your personal information will be handled securely and will not be
            shared without consent, except where required by law or university rules.
        </p>
        <button onclick="closeTerms()">I Understand</button>
    </div>
</div>
<script>
function openTerms(e) {
    e.preventDefault();
    document.getElementById("termsModal").style.display = "block";
}

function closeTerms() {
    document.getElementById("termsModal").style.display = "none";
}
</script>

</body>
</html>
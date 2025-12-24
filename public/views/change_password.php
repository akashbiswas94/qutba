<?php
session_start();
include_once('../../navbar.php');
include_once('../../controller/authController.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$task = new AuthController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $result = $task->changePassword(
        $_SESSION['user_id'],
        $_POST['current_password'],
        $_POST['new_password'],
        $_POST['confirm_password']
    );

    if ($result === true) {
        echo "<script>alert('Password changed successfully'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('$result');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password - QUTBA</title>
</head>
<body>

<div class="container my-5">
    <h3 class="mb-4">Change Password</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="new_password"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="confirm_password"
                           class="form-control" required>
                </div>

                <button class="btn btn-danger">Update Password</button>
                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>

            </form>

        </div>
    </div>
</div>

</body>
</html>

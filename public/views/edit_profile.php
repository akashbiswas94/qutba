<?php
session_start();
include_once('../../navbar.php');
include_once('../../controller/authController.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$task = new AuthController();
$user = $task->getMemberById($_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $updated = $task->updateOwnProfile(
        $_SESSION['user_id'],
        $_POST['full_name'],
        $_POST['contact']
    );

    if ($updated) {
        echo "<script>alert('Profile updated successfully'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Failed to update profile');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile - QUTBA</title>
</head>
<body>

<div class="container my-5">
    <h3 class="mb-4">Edit Profile</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name"
                           class="form-control"
                           value="<?= htmlspecialchars($user['full_name']) ?>"
                           required>
                </div>
                <div class="mb-3">
                    <label class="form-label">QUT ID (cannot be changed)</label>
                    <input type="email" class="form-control"
                           value="<?= htmlspecialchars($user['qut_id']) ?>"
                           disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email (cannot be changed)</label>
                    <input type="email" class="form-control"
                           value="<?= htmlspecialchars($user['email']) ?>"
                           disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">Contact</label>
                    <input type="text" name="contact"
                           class="form-control"
                           value="<?= htmlspecialchars($user['contact']) ?>">
                </div>

                <button class="btn btn-success">Save Changes</button>
                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>

            </form>

        </div>
    </div>
</div>

</body>
</html>

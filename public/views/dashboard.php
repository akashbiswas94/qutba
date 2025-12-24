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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Dashboard - QUTBA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        .profile-card img {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border-radius: 50%;
        }
        .badge-status {
            font-size: 0.85rem;
        }
    </style>
</head>

<body>

<div class="container my-5">

    <h3 class="mb-4">My Profile</h3>

    <div class="row g-4">

        <!-- LEFT: PROFILE SUMMARY -->
        <div class="col-md-4">
            <div class="card shadow-sm text-center profile-card">
                <div class="card-body">

                    <img src="<?= rtrim($directory,'/') ?>/public/resources/user_images/<?= $user['profile_picture'] ?? 'default.png' ?>">

                    <h5 class="mt-3"><?= htmlspecialchars($user['full_name']) ?></h5>

                    <p class="text-muted mb-1"><?= htmlspecialchars($user['email']) ?></p>

                    <span class="badge bg-secondary badge-status">
                        <?= $user['user_type'] == 1 ? 'Admin' : 'Member' ?>
                    </span>

                    <br><br>

                    <span class="badge <?= $user['status'] == 2 ? 'bg-success' : 'bg-warning' ?>">
                        <?= $user['status'] == 2 ? 'Approved' : 'Pending' ?>
                    </span>

                </div>
            </div>
        </div>

        <!-- RIGHT: PROFILE DETAILS -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    Profile Information
                </div>

                <div class="card-body">

                    <form method="POST" action="">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control"
                                   value="<?= htmlspecialchars($user['full_name']) ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">QUT ID</label>
                            <input type="email" class="form-control"
                                   value="<?= htmlspecialchars($user['qut_id']) ?>" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control"
                                   value="<?= htmlspecialchars($user['email']) ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Contact</label>
                            <input type="text" class="form-control"
                                   value="<?= htmlspecialchars($user['contact']) ?>" disabled>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Member Since</label>
                            <input type="text" class="form-control"
                                   value="<?= date('d M Y', strtotime($user['created_at'])) ?>" disabled>
                        </div>

                        <a href="edit_profile.php" class="btn btn-primary btn-sm">Edit Profile</a>
                        <a href="change_password.php" class="btn btn-outline-danger btn-sm ms-2">
                            Change Password
                        </a>

                    </form>

                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>

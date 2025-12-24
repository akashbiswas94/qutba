<?php
session_start();
include_once('../../navbar.php');
include_once('../../controller/taskController.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$task = new TaskController();
$events = $task->getMyRegisteredEvents($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Events - QUTBA</title>
    <link rel="stylesheet" href="<?= rtrim($directory, '/') ?>/public/css/events.css">
</head>
<body>

<div class="container my-5">
    <h3 class="mb-4">My Registered Events</h3>

    <?php if (empty($events)): ?>
        <div class="alert alert-info">
            You have not registered for any events yet.
        </div>
    <?php else: ?>

        <div class="row g-4">
            <?php foreach ($events as $event): 
                $imagePath = rtrim($directory, '/') .
                    "/public/resources/event_images/" .
                    $event['title'] . "/" .
                    $event['banner_image'];
            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm h-100">

                        <img src="<?= $imagePath ?>"
                             class="card-img-top"
                             alt="<?= htmlspecialchars($event['title']) ?>">

                        <div class="card-body">
                            <h5 class="card-title">
                                <?= htmlspecialchars($event['title']) ?>
                            </h5>

                            <p class="card-text small">
                                <?= htmlspecialchars($event['description']) ?>
                            </p>

                            <p class="mb-1">
                                <strong>Date:</strong> <?= $event['event_date'] ?>
                            </p>

                            <p class="mb-1">
                                <strong>Time:</strong> <?= $event['event_time'] ?>
                            </p>

                            <p class="mb-1">
                                <strong>Location:</strong> <?= htmlspecialchars($event['location']) ?>
                            </p>

                            <p class="mb-1">
                                <strong>Attendees:</strong> <?= $event['attendees'] ?>
                            </p>

                            <p class="text-muted small">
                                Registered on <?= date('d M Y', strtotime($event['registered_at'])) ?>
                            </p>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>
</div>

</body>
</html>

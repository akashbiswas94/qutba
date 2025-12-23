<?php
include_once('../../controller/taskController.php');
include_once('../../navbar.php');

$event = new TaskController();

if (!isset($_GET['event_id'])) {
    die('Invalid event');
}

$eventData = $event->getEventsById($_GET['event_id']);

if (!$eventData) {
    die('Event not found');
}

$bannerPath = rtrim($directory, '/') . "/public/resources/event_images/"
            . $eventData['title'] . "/"
            . $eventData['banner_image'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($eventData['title']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo rtrim($directory, '/'); ?>/public/css/events.css">
</head>
<body>

<div class="container my-5">

    <div class="row g-4">

        <!-- LEFT SIDE : EVENT DETAILS -->
        <div class="col-lg-7">

            <div class="card shadow-sm">
                <img src="<?= $bannerPath ?>" class="card-img-top" alt="Event Banner" style=" width: 300px !important; height: 300px !important;">

                <div class="card-body">
                    <h2><?= htmlspecialchars($eventData['title']) ?></h2>

                    <p class="text-muted mb-2">
                        <strong>Date:</strong>
                        <?= date('l, d F Y', strtotime($eventData['event_date'])) ?>
                        |
                        <strong>Time:</strong>
                        <?= date('g:i A', strtotime($eventData['event_time'])) ?>
                    </p>

                    <p>
                        <strong>Location:</strong>
                        <?= htmlspecialchars($eventData['location']) ?>
                    </p>

                    <hr>

                    <p>
                        <?= nl2br(htmlspecialchars($eventData['description'])) ?>
                    </p>
                </div>
            </div>

        </div>

        <!-- RIGHT SIDE : REGISTRATION -->
        <div class="col-lg-5">

            <div class="card shadow-sm sticky-top" style="top: 100px;">
                <div class="card-body">

                    <h4 class="mb-3">Event Registration</h4>

                    <?php if (isset($_SESSION['user_id'])): ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">
                                    Number of Attendees
                                </label>
                                <input type="number"
                                       name="attendees"
                                       class="form-control"
                                       min="1"
                                       max="10"
                                       required>
                            </div>

                            <button type="submit" class="btn btn-success w-100">
                                Register for Event
                            </button>
                        </form>

                    <?php else: ?>

                        <p class="text-muted">
                            Please sign in to register for this event.
                        </p>

                        <a href="<?= rtrim($directory,'/') ?>/public/views/login.php"
                           class="btn btn-primary w-100">
                            Sign In to Register
                        </a>

                    <?php endif; ?>

                </div>
            </div>

        </div>

    </div>

</div>

</body>
</html>

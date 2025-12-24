<?php

include_once('../../controller/taskController.php');
include_once('../../navbar.php');

$event= new TaskController();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $result = $event->addEvent(
        $_POST['title'],
        $_POST['description'],
        $_POST['date'],
        $_POST['time'],
        $_POST['location'],
        $_FILES['banner']
    );

    if ($result === true) {
        echo "<script>alert('Event Added Successfully!');</script>";
    } else {
        echo "<script>alert('$result');</script>";
    }
}

if(isset($_GET['command']) && $_GET['command']=='Delete'){
    $id= $_GET['event_id'];
    $result= $event->deleteEvent($id);
        if ($result === true) {
        echo "<script>alert('Event Deleted Successfully!');</script>";
    } else {
        echo "<script>alert('$result');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo rtrim($directory, '/'); ?>/public/css/events.css">
    <title>QUTBA- Events</title>
</head>
<body>
    <div class="event_banner">
        <h1>“Upcoming Events & Activities”</h1>
        <p>Stay connected. Celebrate culture. Build community.</p>
    </div>
    <div class='event_content'>
        <?php 
        if(isset($_SESSION['user_type']) && $_SESSION['user_type']=='1'){
        ?>
        <div class="add_events">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addEventModal">
                Add Event
            </button>
        </div>
            <!-- Add Event Modal -->
        <div class="modal fade" id="addEventModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
            
            <div class="modal-header">
                <h5 class="modal-title">Add New Event</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="modal-body">

                <div class="mb-3">
                    <label class="form-label">Event Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Event Description</label>
                    <textarea name="description" class="form-control" rows="4" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Time</label>
                    <input type="time" name="time" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Event Banner (Image)</label>
                    <input type="file" name="banner" accept="image/*" class="form-control" required>
                </div>

                </div>

                <div class="modal-footer">
                <button type="submit" class="btn btn-success">Save Event</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>

            </div>
        </div>
        </div>

        <?php
        }
        ?>
        <?php
            $allEvents = $event->getAllEvents();
            if (!empty($allEvents)) {
                foreach ($allEvents as $row) {
                    $imagePath = rtrim($directory, '/') . "/public/resources/event_images/" . $row['title'] . "/" . $row['banner_image'];
            ?>
                    <div class="event_card">
                        <img src="<?= $imagePath ?>" alt="Event Banner">

                        <h3><?= $row['title'] ?></h3>
                        <p><strong>Date:</strong> <?= $row['event_date'] ?></p>
                        <p><strong>Time:</strong> <?= $row['event_time'] ?></p>
                        <p><strong>Location:</strong> <?= $row['location'] ?></p>
                        <?php
                        if(isset($_SESSION['user_type']) && $_SESSION['user_type']=='1'){
                        ?>
                        <a href="">Edit</a><a href="<?php echo rtrim($directory, '/'); ?>/public/views/events.php?event_id=<?= $row['sl'] ?>&&command=Delete">Delete</a>
                        <?php
                        }
                        else{
                            ?>
                            <a href="<?php echo rtrim($directory, '/'); ?>/public/views/event_registration.php?event_id=<?= $row['sl'] ?>">Register</a>";
                        <?php
                        }
                        ?>
                    </div>
            <?php
                }
            } else {
                echo "<p>No events available.</p>";
            }
            ?>
    </div>
</body>
</html>
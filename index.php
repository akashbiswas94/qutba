<?php
include_once('controller/taskController.php');
include_once('navbar.php');
$event= new TaskController();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo rtrim($directory, '/'); ?>/public/css/index.css">
    <link rel="stylesheet" href="<?php echo rtrim($directory, '/'); ?>/public/css/events.css">
    <title>QUTBA</title>
</head>
<body>
    <div class="home" style="background-image: url('<?php echo rtrim($directory, '/'); ?>/public/resources/home.jpg')">
        <div class="home_text">
           <h1> QUT Bangladeshi Association</h1>
           <p>Connecting Bangladeshi Students at QUT</p>
        </div>
    </div>
    <div class="welcome fade-in">
        <div class="content_welcome">
            <h1>Welcome to QUTBA</h1>
            <p>Established in 2013, the Queensland University of Technology Bangladeshi Association (QUTBA) seeks to actively facilitate 
                the relationship between Bangladeshi students and alumni of the university. Serving over 320 members, QUTBA is one of the 
                largest societies of QUT, providing our members with the social and mental support they need to thrive at university and in 
                the professional world. The association has a prestigious history of hosting cultural events and career networking events, 
                celebrating national days of Bangladesh, and promoting Bangladeshi culture.</p>
        </div>
        <div class="content_welcome">
            <img src="<?php echo rtrim($directory, '/'); ?>/public/resources/logo.jpg">
        </div>
    </div>
    <div class="events">
        <h1>Theres Always Something Happening at QUTBA</h1>
        <div class="event_content">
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
                        <a href="">Edit</a><a href="">Delete</a>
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
    </div>
    <script>
    window.addEventListener("scroll", function () {
        let elements = document.querySelectorAll(".fade-in");

        elements.forEach(function (el) {
            let windowHeight = window.innerHeight;
            let elementTop = el.getBoundingClientRect().top;
            let trigger = 150;

            if (elementTop < windowHeight - trigger) {
                el.classList.add("active");
            }
        });
    });
</script>
</body>
</html>
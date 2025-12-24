<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
 $directory = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http")
             . "://".$_SERVER['HTTP_HOST']."/qutba";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    
    <link rel="icon" type="image/x-icon" href="<?php echo $directory; ?>/public/resources/logo.ico">
    <link rel="stylesheet" href="<?= $directory ?>/public/css/navbar.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flag-icons@6.6.6/css/flag-icons.min.css">

</head>
<body>
  <nav class="navbar navbar-expand-lg shadow-sm navbar-dark">
  <div class="container">

    <!-- Logo / Brand -->
    <a class="navbar-brand fw-bold" href="<?php echo rtrim($directory, '/'); ?>/index.php">
      <img src="<?= $directory ?>/public/resources/logo.jpg" alt="" width="35" class="me-2">
      
    </a>

    <!-- Mobile Toggle Button -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#qutbaNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Links -->
    <div class="collapse navbar-collapse" id="qutbaNavbar">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        
          <?php if(empty($_SESSION)){ ?>
            <li class="nav-item">
              <a class="nav-link active" href="<?php echo rtrim($directory, '/'); ?>/index.php">Home</a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="<?php echo rtrim($directory, '/'); ?>/public/views/about_us.php">About Us</a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="<?php echo rtrim($directory, '/'); ?>/public/views/events.php">Events</a>
            </li>

            <!-- Dropdown -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="resourcesDropdown" role="button" data-bs-toggle="dropdown">
                Resources
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="<?php echo rtrim($directory, '/'); ?>/public/views/faq.php">FAQ</a></li>
                <li><a class="dropdown-item" href="<?php echo rtrim($directory, '/'); ?>/public/views/support_service.php">Support Services</a></li>
              </ul>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="<?php echo rtrim($directory, '/'); ?>/public/views/gallery.php">Gallery</a>
            </li>

            <li class="nav-item">
              <a class="nav-link" href="#">Contact</a>
            </li>
            <a class="nav-link" href="<?php echo rtrim($directory, '/'); ?>/public/views/login.php">Profile</a>
          <?php }
          else{ 
            if($_SESSION['user_type']=='1'){
              ?>
              <li class="nav-item">
                <a class="nav-link active" href="<?php echo rtrim($directory, '/'); ?>/index.php">Home</a>
              </li>
              <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="resourcesDropdown" role="button" data-bs-toggle="dropdown">
                Admin Tools
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="<?php echo rtrim($directory, '/'); ?>/public/views/events.php">Events</a></li>
                <li><a class="dropdown-item" href="<?php echo rtrim($directory, '/'); ?>/public/views/member.php">Committee & Members</a></li>
                <li><a class="dropdown-item" href="#">Reports</a></li>
                <li><a class="dropdown-item" href="<?php echo rtrim($directory, '/'); ?>/public/views/gallery.php">Gallery Management</a></li>
                <li><a class="dropdown-item" href="<?php echo rtrim($directory, '/'); ?>/public/views/faq.php">Add FAQ</a></li>
                <li><a class="dropdown-item" href="#">Payments</a></li>
              </ul>
            </li>
              <li class="nav-item">
              <a class="nav-link" href="<?php echo rtrim($directory, '/'); ?>/public/views/dashboard.php"><?php echo $_SESSION['user_name']; ?></a>
              </li>
              <li class="nav-item">
              <a class="nav-link" href="<?php echo rtrim($directory, '/'); ?>/public/views/logout.php">Logout</a>
              </li>
              <?php
            }
            else{
              ?>
              <li class="nav-item">
                <a class="nav-link active" href="<?php echo rtrim($directory, '/'); ?>/index.php">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="<?php echo rtrim($directory, '/'); ?>/public/views/events.php">Events</a>
              </li>            
              <li class="nav-item">
                <a class="nav-link" href="<?php echo rtrim($directory, '/'); ?>/public/views/gallery.php">Gallery</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="<?php echo rtrim($directory, '/'); ?>/public/views/my_events.php">My Events</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Notifications</a>
              </li>
              <li class="nav-item">
              <a class="nav-link" href="<?php echo rtrim($directory, '/'); ?>/public/views/dashboard.php"><?php echo $_SESSION['user_name']; ?></a>
              </li>
              <li class="nav-item">
              <a class="nav-link" href="<?php echo rtrim($directory, '/'); ?>/public/views/logout.php">Logout</a>
              </li>
              <?php
            }
          }
            ?>
        
          
        </li>
        <li class="nav-item d-flex align-items-center">
            <div class="form-check form-switch ms-3">
                <input class="form-check-input" type="checkbox" id="langToggle">
                <label class="form-check-label" for="langToggle">ENG</label>
            </div>
        </li>

            <script>
            const toggle = document.getElementById("langToggle");
            const label = document.querySelector(".form-check-label");

            toggle.addEventListener("change", () => {
                label.textContent = toggle.checked ? "বাংলা" : "ENG";
            });
            </script>


      </ul>
    </div>

  </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
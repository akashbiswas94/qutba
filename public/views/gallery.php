<?php
session_start();
include_once '../../controller/taskController.php';
include_once('../../navbar.php');
$gallery = new TaskController();

/* ===================== HANDLE UPLOAD ===================== */
if (
    isset($_POST['upload_gallery']) &&
    isset($_SESSION['user_type']) &&
    $_SESSION['user_type'] == 1
) {
    $gallery->uploadGalleryImage($_POST, $_FILES['image']);
}

/* ===================== FETCH EVENTS ===================== */
$events = $gallery->getAllEvents();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Event Gallery</title>
    <link rel="stylesheet" href="<?php echo rtrim($directory, '/'); ?>/public/css/gallery.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container my-5">

    <h2 class="text-center mb-4">Event Gallery</h2>

    <!-- ===================== ADMIN UPLOAD ===================== -->
    <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 1): ?>
    <div class="card mb-5 shadow-sm">
        <div class="card-header">
            Upload Event Photos
        </div>

        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="row g-3">

                    <div class="col-md-5">
                        <select name="event_id" class="form-select" required>
                            <option value="">Select Event</option>

                            <?php
                            $eventList = $gallery->getAllEvents();
                            foreach ($eventList as $e):
                            ?>
                                <option value="<?= $e['sl']; ?>">
                                    <?= htmlspecialchars($e['title']); ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-5">
                        <input type="file" name="image[]" class="form-control" accept="image/*" multiple
                            required>
                    </div>

                    <div class="col-md-2 d-grid">
                        <button class="btn" name="upload_gallery">
                            Upload
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>
<?php endif; ?>


<!-- ===================== PUBLIC GALLERY ===================== -->

    <?php foreach ($events as $event): ?>

    <?php
        $images = $gallery->getGalleryByEvent($event['sl']);
        $collapseId = 'eventGallery' . $event['sl'];
        $coverImage = !empty($images) ? $images[0]['image_path'] : 'default.jpg';
    ?>

    <div class="card mb-4 shadow-sm">

        <!-- ===== Event Header (Clickable) ===== -->
        <div class="card-header p-0">
            <button
                class="btn w-100 text-start p-0"
                data-bs-toggle="collapse"
                data-bs-target="#<?= $collapseId ?>"
                aria-expanded="false">

                <div class="d-flex align-items-center">

                    <img src="../uploads/gallery/<?= htmlspecialchars($coverImage) ?>"
                         class="rounded-start"
                         style="width:120px;height:80px;object-fit:cover;">

                    <div class="p-3">
                        <h5 class="mb-1">
                            <?= htmlspecialchars($event['title']); ?>
                        </h5>
                        <small class="text-muted">
                            Click to view photos
                        </small>
                    </div>

                </div>
            </button>
        </div>

        <!-- ===== Collapsible Gallery ===== -->
        <div id="<?= $collapseId ?>" class="collapse">
            <div class="card-body">
                <div class="row g-3">

                    <?php if (empty($images)): ?>
                        <p class="text-muted">No photos available.</p>
                    <?php else: ?>
                        <?php foreach ($images as $img): ?>
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="card shadow-sm">
                                    <img
                                        src="../uploads/gallery/<?= htmlspecialchars($img['image_path']); ?>"
                                        class="img-fluid rounded"
                                        alt="Event image"
                                        style="cursor: zoom-in;"
                                        onclick="openLightbox(this.src)">
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                </div>
            </div>
        </div>

    </div>

    <?php endforeach; ?>


</div>
<div id="lightbox" onclick="closeLightbox()">
    <img id="lightbox-img">
</div>
<script>
function openLightbox(src) {
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox').style.display = 'flex';
}

function closeLightbox() {
    document.getElementById('lightbox').style.display = 'none';
}
</script>

</body>
</html>

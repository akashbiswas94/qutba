<?php
session_start();
include_once('../../navbar.php');
include_once('../../controller/taskController.php');

$members = new TaskController();

/* ---------- UPDATE MEMBER (ADMIN ONLY) ---------- */
if (
    isset($_POST['update_member']) &&
    isset($_SESSION['user_type']) &&
    $_SESSION['user_type'] == '1'
) {
    $members->updateMember(
        $_POST['member_id'],
        $_POST['full_name'],
        $_POST['email'],
        $_POST['contact'],
        $_POST['status'],
        $_POST['user_type']
    );

    header("Location: member.php");
    exit;
}

/* ---------- FETCH AND SORT MEMBERS ---------- */
$allMembers = $members->getAllMembers();

$approvedMembers = [];
$pendingMembers = [];

if (!empty($allMembers)) {
    foreach ($allMembers as $member) {
        if ($member['status'] == '2') {
            $approvedMembers[] = $member; // Status 2 is Approved
        } else {
            $pendingMembers[] = $member; // Status 1 is Pending (or any other value)
        }
    }
}

// NOTE: Ensure $directory is defined (e.g., in navbar.php or manually here)
// Example if defined manually: $directory = dirname(__DIR__, 2);
if (!isset($directory)) {
    // Fallback definition for $directory if it's not in the includes
    $directory = '../../'; 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QUTBA Members</title>
    <link rel="stylesheet" href="<?php echo rtrim($directory, '/'); ?>/public/css/member.css">
    </head>
<body>

<?php
// Function to render a single member card (to avoid code duplication)
function renderMemberCard($row, $directory) {
    $imagePath = rtrim($directory, '/') . "/public/resources/user_images/" . $row['profile_picture'];

    $statusText  = $row['status'] == 2 ? 'Approved' : 'Pending';
    $statusClass = $row['status'] == 2 ? 'success' : 'warning';
    $roleText    = $row['user_type'] == 1 ? 'Admin' : 'Member';
    ?>
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card h-100 text-center shadow-sm">

            <img class="card-img-top"
                 src="<?= htmlspecialchars($imagePath) ?>"
                 alt="<?= htmlspecialchars($row['full_name']) ?>">

            <div class="card-body">
                <h5 class="card-title">
                    <?= htmlspecialchars($row['full_name']) ?>
                </h5>

                <span class="badge bg-<?= $statusClass ?> mb-2">
                    <?= $statusText ?>
                </span>

                <p class="card-text">
                    Role: <?= $roleText ?>
                </p>

                <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == '1') { ?>
                    <a href="javascript:void(0)" class="btn btn-sm editMemberBtn edit"
                       data-id="<?= (int)$row['qut_id'] ?>"
                       data-name="<?= htmlspecialchars($row['full_name'], ENT_QUOTES, 'UTF-8') ?>"
                       data-email="<?= htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') ?>"
                       data-contact="<?= htmlspecialchars($row['contact'], ENT_QUOTES, 'UTF-8') ?>"
                       data-status="<?= (int)$row['status'] ?>"
                       data-user_type="<?= (int)$row['user_type'] ?>"
                       data-bs-toggle="modal"
                       data-bs-target="#editMemberModal">
                       Edit Profile
                    </a>


                    <a href="remove_member.php?id=<?= $row['qut_id'] ?>" class="btn btn-danger btn-sm remove"
                       onclick="return confirm('Remove this member permanently?');">
                       Remove
                    </a>
                <?php } ?>
            </div>
        </div>
    </div>
    <?php
}
?>

<div class="container my-5">
    
    <h3 class="mb-4">✅ Approved Members (<?= count($approvedMembers) ?>)</h3>
    <div class="row team justify-content-start mb-5">
        <?php if (!empty($approvedMembers)) {
            foreach ($approvedMembers as $row) {
                renderMemberCard($row, $directory);
            }
        } else {
            echo "<p class='text-center w-100'>No approved members found.</p>";
        } ?>
    </div>
    
    <hr>
    
    <h3 class="mb-4 text-warning">⏳ Pending Members (<?= count($pendingMembers) ?>)</h3>
    <div class="row team justify-content-start">
        <?php if (!empty($pendingMembers)) {
            foreach ($pendingMembers as $row) {
                renderMemberCard($row, $directory);
            }
        } else {
            echo "<p class='text-center w-100'>No pending members found.</p>";
        } ?>
    </div>

</div>

<div class="modal fade" id="editMemberModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Member</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <input type="hidden" name="member_id" id="member_id">

                    <div class="mb-3">
                        <label>Full Name</label>
                        <input type="text" class="form-control" name="full_name" id="full_name" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" id="email" required>
                    </div>

                    <div class="mb-3">
                        <label>Contact</label>
                        <input type="text" class="form-control" name="contact" id="contact" required>
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select class="form-select" name="status" id="status">
                            <option value="1">Pending</option>
                            <option value="2">Approved</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>User Role</label>
                        <select class="form-select" name="user_type" id="user_type">
                            <option value="2">Member</option>
                            <option value="1">Admin</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" name="update_member" class="btn btn-success">
                        Save Changes
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.editMemberBtn').forEach(btn => {
    btn.addEventListener('click', function () {
        document.getElementById('member_id').value = this.dataset.id;
        document.getElementById('full_name').value = this.dataset.name;
        document.getElementById('email').value = this.dataset.email;
        document.getElementById('contact').value = this.dataset.contact;
        document.getElementById('status').value = this.dataset.status;
        document.getElementById('user_type').value = this.dataset.user_type;
    });
});
</script>

</body>
</html>
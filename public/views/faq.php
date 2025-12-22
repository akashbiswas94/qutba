<?php
session_start();
include_once('../../navbar.php');
include_once('../../controller/taskController.php');

$faq = new TaskController();

/* ADD FAQ (ADMIN ONLY) */
if (
    isset($_POST['add_faq']) &&
    isset($_SESSION['user_type']) &&
    $_SESSION['user_type'] == 1
) {
    $faq->addFaq($_POST['question'], $_POST['answer']);
    header("Location: faq.php");
    exit;
}

$allFaqs = $faq->getAllFaqs();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo rtrim($directory, '/'); ?>/public/css/faq.css">
    <title>FAQ- QUTBA</title>
</head>
<body>
    <div class='box_faq'>
        <h1>Quick Answers to Common Questions</h1>
        <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 1) { ?>
            <div class="text-end mb-3">
                <button class="btn" data-bs-toggle="modal" data-bs-target="#addFaqModal">
                    Add FAQ
                </button>
            </div>
        <?php } ?>

        <div class="accordion" id="faqAccordion">

        <?php if (!empty($allFaqs)) {
            foreach ($allFaqs as $index => $row) {
                $collapseId = "collapse" . $row['sl'];
                $headingId  = "heading" . $row['sl'];
        ?>

        <div class="accordion-item">
            <h2 class="accordion-header" id="<?= $headingId ?>">
                <button class="accordion-button <?= $index !== 0 ? 'collapsed' : '' ?>"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#<?= $collapseId ?>">
                    <?= htmlspecialchars($row['question']) ?>
                </button>
            </h2>

            <div id="<?= $collapseId ?>"
                class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>"
                data-bs-parent="#faqAccordion">
                <div class="accordion-body">
                    <?= nl2br(htmlspecialchars($row['answer'])) ?>
                </div>
            </div>
        </div>

        <?php } } else { ?>
            <p class="text-center">No FAQs available.</p>
        <?php } ?>
        </div>
    </div>
    <div class="modal fade" id="addFaqModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Add FAQ</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <div class="mb-3">
                            <label>Question</label>
                            <input type="text" name="question" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Answer</label>
                            <textarea name="answer" class="form-control" rows="4" required></textarea>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="submit" name="add_faq" class="btn btn-success">
                            Save
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancel
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

</body>
</html>
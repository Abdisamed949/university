<?php
require_once "db.php";

$conn->query("CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(180) NOT NULL,
    testimonial_text TEXT NOT NULL,
    rank_text VARCHAR(255) DEFAULT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$item = null;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT id, student_name, testimonial_text, rank_text, image_path, created_at FROM testimonials WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$pageTitle = $item ? $item["student_name"] . " - Admas University" : "Testimonial Not Found - Admas University";
require_once "includes/header.php";
?>

<section class="about-banner">
    <div class="container position-relative">
        <a href="index.html#testimonials" class="back-link"><i class="bi bi-arrow-left"></i> Back to Testimonials</a>
        <?php if ($item): ?>
            <h1 class="about-banner-title"><?php echo htmlspecialchars($item["student_name"]); ?></h1>
            <?php if (!empty($item["rank_text"])): ?>
                <p class="about-banner-body"><?php echo htmlspecialchars($item["rank_text"]); ?></p>
            <?php endif; ?>
        <?php else: ?>
            <h1 class="about-banner-title">Testimonial Not Found</h1>
        <?php endif; ?>
    </div>
</section>

<section class="py-5">
    <div class="container text-center" style="max-width: 760px;">
        <?php if ($item): ?>
            <?php if (!empty($item["image_path"])): ?>
                <img src="<?php echo htmlspecialchars($item["image_path"]); ?>" class="leader-photo mb-4" alt="<?php echo htmlspecialchars($item["student_name"]); ?>" />
            <?php endif; ?>
            <div class="detail-body fst-italic">&ldquo;<?php echo nl2br(htmlspecialchars($item["testimonial_text"])); ?>&rdquo;</div>
        <?php else: ?>
            <div class="alert alert-secondary mb-0">This testimonial could not be found. It may have been removed.</div>
        <?php endif; ?>
    </div>
</section>

<?php require_once "includes/footer.php"; ?>

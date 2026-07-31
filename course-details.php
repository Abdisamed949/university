<?php
require_once "db.php";

$conn->query("CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    short_description VARCHAR(255) DEFAULT NULL,
    detail_text TEXT DEFAULT NULL,
    icon_class VARCHAR(80) DEFAULT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$item = null;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT id, title, short_description, detail_text, icon_class, image_path, created_at FROM courses WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$pageTitle = $item ? $item["title"] . " - Admas University" : "Program Not Found - Admas University";
require_once "includes/header.php";
?>

<section class="about-banner">
    <div class="container position-relative">
        <a href="index.html#programs" class="back-link"><i class="bi bi-arrow-left"></i> Back to Programs</a>
        <?php if ($item): ?>
            <h1 class="about-banner-title d-flex align-items-center gap-3">
                <span class="detail-heading-icon"><i class="<?php echo htmlspecialchars($item["icon_class"] ?: "bi bi-mortarboard"); ?>"></i></span>
                <?php echo htmlspecialchars($item["title"]); ?>
            </h1>
            <?php if (!empty($item["short_description"])): ?>
                <p class="about-banner-body"><?php echo htmlspecialchars($item["short_description"]); ?></p>
            <?php endif; ?>
        <?php else: ?>
            <h1 class="about-banner-title">Program Not Found</h1>
        <?php endif; ?>
    </div>
</section>

<section class="py-5">
    <div class="container" style="max-width: 860px;">
        <?php if ($item): ?>
            <?php if (!empty($item["image_path"])): ?>
                <img src="<?php echo htmlspecialchars($item["image_path"]); ?>" class="img-fluid rounded-4 shadow-sm w-100 mb-4" style="max-height:360px;object-fit:cover;" alt="<?php echo htmlspecialchars($item["title"]); ?>" />
            <?php endif; ?>
            <?php if (!empty($item["detail_text"])): ?>
                <h4 class="about-block-title"><i class="bi bi-journal-text"></i>Program Overview</h4>
                <p class="detail-body"><?php echo nl2br(htmlspecialchars($item["detail_text"])); ?></p>
            <?php else: ?>
                <p class="text-muted">No further details added yet.</p>
            <?php endif; ?>
            <a href="index.html#admissions" class="btn btn-primary mt-3">Apply to this Program</a>
        <?php else: ?>
            <div class="alert alert-secondary mb-0">This program could not be found. It may have been removed.</div>
        <?php endif; ?>
    </div>
</section>

<?php require_once "includes/footer.php"; ?>

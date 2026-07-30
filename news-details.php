<?php
require_once "db.php";

$conn->query("CREATE TABLE IF NOT EXISTS news_announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    body TEXT NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$item = null;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT id, title, body, image_path, created_at FROM news_announcements WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$pageTitle = $item ? $item["title"] . " - Admas University" : "News Not Found - Admas University";
require_once "includes/header.php";
?>

<section class="about-banner">
    <div class="container position-relative">
        <a href="index.html#news" class="back-link"><i class="bi bi-arrow-left"></i> Back to News</a>
        <?php if ($item): ?>
            <h1 class="about-banner-title"><?php echo htmlspecialchars($item["title"]); ?></h1>
            <p class="about-banner-body"><i class="bi bi-calendar3 me-1"></i> <?php echo htmlspecialchars($item["created_at"]); ?></p>
        <?php else: ?>
            <h1 class="about-banner-title">News Not Found</h1>
        <?php endif; ?>
    </div>
</section>

<section class="py-5">
    <div class="container" style="max-width: 860px;">
        <?php if ($item): ?>
            <?php if (!empty($item["image_path"])): ?>
                <img src="<?php echo htmlspecialchars($item["image_path"]); ?>" class="img-fluid rounded-4 shadow-sm w-100 mb-4" style="max-height:420px;object-fit:cover;" alt="<?php echo htmlspecialchars($item["title"]); ?>" />
            <?php endif; ?>
            <div class="detail-body"><?php echo nl2br(htmlspecialchars($item["body"])); ?></div>
        <?php else: ?>
            <div class="alert alert-secondary mb-0">This news item could not be found. It may have been removed.</div>
        <?php endif; ?>
    </div>
</section>

<?php require_once "includes/footer.php"; ?>

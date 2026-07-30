<?php
require_once "db.php";

$conn->query("CREATE TABLE IF NOT EXISTS staff_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    specialization VARCHAR(200) NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$item = null;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT id, full_name, specialization, image_path, created_at FROM staff_members WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$pageTitle = $item ? $item["full_name"] . " - Admas University" : "Staff Not Found - Admas University";
require_once "includes/header.php";
?>

<section class="about-banner">
    <div class="container position-relative">
        <a href="index.html#teachers" class="back-link"><i class="bi bi-arrow-left"></i> Back to Teachers</a>
        <?php if ($item): ?>
            <h1 class="about-banner-title"><?php echo htmlspecialchars($item["full_name"]); ?></h1>
            <p class="about-banner-body"><?php echo htmlspecialchars($item["specialization"]); ?></p>
        <?php else: ?>
            <h1 class="about-banner-title">Staff Not Found</h1>
        <?php endif; ?>
    </div>
</section>

<section class="py-5">
    <div class="container text-center" style="max-width: 640px;">
        <?php if ($item): ?>
            <?php if (!empty($item["image_path"])): ?>
                <img src="<?php echo htmlspecialchars($item["image_path"]); ?>" class="leader-photo mb-4" style="width:180px;height:180px;" alt="<?php echo htmlspecialchars($item["full_name"]); ?>" />
            <?php endif; ?>
            <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($item["full_name"]); ?></h4>
            <div class="accent-line mx-auto mb-3"></div>
            <p class="text-muted"><?php echo htmlspecialchars($item["specialization"]); ?></p>
        <?php else: ?>
            <div class="alert alert-secondary mb-0">This staff profile could not be found. It may have been removed.</div>
        <?php endif; ?>
    </div>
</section>

<?php require_once "includes/footer.php"; ?>

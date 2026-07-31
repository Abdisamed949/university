<?php
require_once "db.php";

$conn->query("CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(180) NOT NULL,
    icon_class VARCHAR(80) DEFAULT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    faculties_text TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$item = null;
if ($id > 0) {
    $stmt = $conn->prepare("SELECT id, name, icon_class, image_path, faculties_text, created_at FROM departments WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$faculties = [];
if ($item && !empty($item["faculties_text"])) {
    $lines = preg_split("/\r\n|\r|\n/", $item["faculties_text"]);
    $faculties = array_values(array_filter(array_map("trim", $lines), fn($v) => $v !== ""));
}

$pageTitle = $item ? $item["name"] . " - Admas University" : "Faculty Not Found - Admas University";
require_once "includes/header.php";
?>

<section class="about-banner">
    <div class="container position-relative">
        <a href="index.html#programs" class="back-link"><i class="bi bi-arrow-left"></i> Back to Faculty</a>
        <?php if ($item): ?>
            <h1 class="about-banner-title d-flex align-items-center gap-3">
                <span class="detail-heading-icon"><i class="<?php echo htmlspecialchars($item["icon_class"] ?: "bi bi-mortarboard"); ?>"></i></span>
                <?php echo htmlspecialchars($item["name"]); ?>
            </h1>
        <?php else: ?>
            <h1 class="about-banner-title">Faculty Not Found</h1>
        <?php endif; ?>
    </div>
</section>

<section class="py-5">
    <div class="container" style="max-width: 860px;">
        <?php if ($item): ?>
            <?php if (!empty($item["image_path"])): ?>
                <img src="<?php echo htmlspecialchars($item["image_path"]); ?>" class="img-fluid rounded-4 shadow-sm w-100 mb-4" style="max-height:360px;object-fit:cover;" alt="<?php echo htmlspecialchars($item["name"]); ?>" />
            <?php else: ?>
                <div class="dept-icon-badge mb-4"><i class="<?php echo htmlspecialchars($item["icon_class"] ?: "bi bi-building"); ?>"></i></div>
            <?php endif; ?>
            <h4 class="about-block-title"><i class="bi bi-collection"></i>Faculties &amp; Programs</h4>
            <?php if ($faculties): ?>
                <ul class="department-list">
                    <?php foreach ($faculties as $f): ?>
                        <li><?php echo htmlspecialchars($f); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-muted">No faculties added yet.</p>
            <?php endif; ?>
            <a href="index.html#admissions" class="btn btn-primary mt-3">Apply to this Faculty</a>
        <?php else: ?>
            <div class="alert alert-secondary mb-0">This faculty could not be found. It may have been removed.</div>
        <?php endif; ?>
    </div>
</section>

<?php require_once "includes/footer.php"; ?>

<?php
require_once "db.php";

$conn->query("CREATE TABLE IF NOT EXISTS staff_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    specialization VARCHAR(200) NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$staff = [];
$result = $conn->query("SELECT id, full_name, specialization, image_path FROM staff_members ORDER BY id DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $staff[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Teachers / Staff - Admas University</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous"
    />
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Teachers / Staff Page</h1>
            <a href="index.html" class="btn btn-outline-primary">Back to Home</a>
        </div>

        <div class="row g-4">
            <?php if (count($staff) === 0): ?>
                <div class="col-12">
                    <div class="alert alert-secondary mb-0">No teachers or staff have been added yet. Admin can add them from admin panel.</div>
                </div>
            <?php else: ?>
                <?php foreach ($staff as $member): ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="card border-0 shadow-sm h-100">
                            <?php if (!empty($member["image_path"])): ?>
                                <img src="<?php echo htmlspecialchars($member["image_path"]); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($member["full_name"]); ?>" style="height: 230px; object-fit: cover;" />
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title mb-1"><?php echo htmlspecialchars($member["full_name"]); ?></h5>
                                <p class="text-muted mb-0 small"><?php echo htmlspecialchars($member["specialization"]); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

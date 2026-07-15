<?php
require_once "db.php";

header("Content-Type: application/json; charset=UTF-8");

$conn->query("CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(180) NOT NULL,
    testimonial_text TEXT NOT NULL,
    rank_text VARCHAR(255) DEFAULT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$items = [];
$result = $conn->query("SELECT id, student_name, testimonial_text, rank_text, image_path, created_at FROM testimonials ORDER BY id DESC LIMIT 12");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
}

$conn->close();
echo json_encode($items);
?>

<?php
require_once "db.php";

header("Content-Type: application/json; charset=UTF-8");

$conn->query("CREATE TABLE IF NOT EXISTS faq_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question VARCHAR(255) NOT NULL,
    answer TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$items = [];
$result = $conn->query("SELECT id, question, answer FROM faq_items ORDER BY id ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
}

$conn->close();
echo json_encode($items);
?>

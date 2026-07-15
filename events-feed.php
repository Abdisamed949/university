<?php
require_once "db.php";

header("Content-Type: application/json; charset=UTF-8");

$conn->query("CREATE TABLE IF NOT EXISTS event_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    body TEXT NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    video_url VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$items = [];
$result = $conn->query("SELECT id, title, body, image_path, video_url, created_at FROM event_posts ORDER BY id DESC LIMIT 12");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
}

$conn->close();
echo json_encode($items);
?>

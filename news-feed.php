<?php
require_once "db.php";

header("Content-Type: application/json; charset=UTF-8");

$createTableSql = "CREATE TABLE IF NOT EXISTS news_announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    body TEXT NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (!$conn->query($createTableSql)) {
    http_response_code(500);
    echo json_encode(["error" => "Failed to prepare news table"]);
    exit();
}

$news = [];
$result = $conn->query("SELECT id, title, body, image_path, created_at FROM news_announcements ORDER BY id DESC LIMIT 12");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $news[] = $row;
    }
}

$conn->close();
echo json_encode($news);
?>

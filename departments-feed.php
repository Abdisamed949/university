<?php
require_once "db.php";

header("Content-Type: application/json; charset=UTF-8");

$conn->query("CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(180) NOT NULL,
    icon_class VARCHAR(80) DEFAULT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    faculties_text TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$items = [];
$result = $conn->query("SELECT id, name, icon_class, image_path, faculties_text, created_at FROM departments ORDER BY id DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $row["faculties"] = [];
        if (!empty($row["faculties_text"])) {
            $lines = preg_split("/\\r\\n|\\r|\\n/", $row["faculties_text"]);
            $row["faculties"] = array_values(array_filter(array_map("trim", $lines), fn($v) => $v !== ""));
        }
        $items[] = $row;
    }
}

$conn->close();
echo json_encode($items);
?>

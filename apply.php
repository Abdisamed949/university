<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html#admissions");
    exit();
}

$name = trim($_POST["name"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$program = trim($_POST["program"] ?? "");

if ($name === "" || $phone === "" || $program === "") {
    header("Location: index.html?apply=error#admissions");
    exit();
}

$createTableSql = "CREATE TABLE IF NOT EXISTS admission_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(60) NOT NULL,
    program VARCHAR(150) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (!$conn->query($createTableSql)) {
    header("Location: index.html?apply=error#admissions");
    exit();
}

$stmt = $conn->prepare("INSERT INTO admission_applications (name, phone, program, status) VALUES (?, ?, ?, 'pending')");
if (!$stmt) {
    header("Location: index.html?apply=error#admissions");
    exit();
}

$stmt->bind_param("sss", $name, $phone, $program);
$ok = $stmt->execute();

$stmt->close();
$conn->close();

header("Location: index.html?apply=" . ($ok ? "success" : "error") . "#admissions");
exit();
?>

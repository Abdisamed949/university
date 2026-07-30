<?php
require_once "db.php";

header("Content-Type: application/json; charset=UTF-8");

$conn->query("CREATE TABLE IF NOT EXISTS home_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hero_title VARCHAR(255) DEFAULT NULL,
    hero_subtitle TEXT DEFAULT NULL,
    hero_button_text VARCHAR(120) DEFAULT NULL,
    hero_button_link VARCHAR(255) DEFAULT NULL,
    hero_image_path VARCHAR(255) DEFAULT NULL,
    about_title VARCHAR(255) DEFAULT NULL,
    about_body TEXT DEFAULT NULL,
    about_video_url VARCHAR(500) DEFAULT NULL,
    leader_name VARCHAR(255) DEFAULT NULL,
    leader_title VARCHAR(255) DEFAULT NULL,
    leader_bio TEXT DEFAULT NULL,
    leader_image_path VARCHAR(255) DEFAULT NULL,
    contact_address VARCHAR(255) DEFAULT NULL,
    contact_email VARCHAR(255) DEFAULT NULL,
    contact_phone VARCHAR(50) DEFAULT NULL,
    social_facebook VARCHAR(300) DEFAULT NULL,
    social_twitter VARCHAR(300) DEFAULT NULL,
    social_instagram VARCHAR(300) DEFAULT NULL,
    footer_about_text TEXT DEFAULT NULL,
    footer_copyright_text VARCHAR(255) DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");
$conn->query("ALTER TABLE home_settings
    ADD COLUMN IF NOT EXISTS contact_address VARCHAR(255) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS contact_email VARCHAR(255) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS contact_phone VARCHAR(50) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS social_facebook VARCHAR(300) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS social_twitter VARCHAR(300) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS social_instagram VARCHAR(300) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS footer_about_text TEXT DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS footer_copyright_text VARCHAR(255) DEFAULT NULL");

$data = null;
$result = $conn->query("SELECT * FROM home_settings ORDER BY id DESC LIMIT 1");
if ($result) {
    $data = $result->fetch_assoc();
}

$conn->close();
echo json_encode($data);
?>

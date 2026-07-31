<?php
session_start();
require_once "db.php";

$messages = [];
$newsItems = [];
$staffItems = [];
$admissionsItems = [];
$aboutItems = [];
$eventItems = [];
$testimonialItems = [];
$courseItems = [];
$galleryItems = [];
$faqItems = [];
$downloadItems = [];
$departmentItems = [];
$homeSettings = null;
$errorMessage = "";
$flashMessage = "";
$editingNewsId = 0;
$editingStaffId = 0;
$editingTestimonialId = 0;
$editingCourseId = 0;
$editingFaqId = 0;
$editingDepartmentId = 0;
$studentsList = [];
$recentGrades = [];
$recentAttendance = [];

$conn->query("CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$conn->query("CREATE TABLE IF NOT EXISTS news_announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    body TEXT NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$conn->query("CREATE TABLE IF NOT EXISTS staff_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    specialization VARCHAR(200) NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$conn->query("CREATE TABLE IF NOT EXISTS admission_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(60) NOT NULL,
    program VARCHAR(150) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$conn->query("CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) UNIQUE NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    program VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$conn->query("CREATE TABLE IF NOT EXISTS student_attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL,
    semester VARCHAR(40) NOT NULL,
    course VARCHAR(150) NOT NULL,
    attended INT NOT NULL DEFAULT 0,
    total INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$conn->query("CREATE TABLE IF NOT EXISTS student_grades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL,
    semester VARCHAR(40) NOT NULL,
    course VARCHAR(150) NOT NULL,
    grade VARCHAR(10) NOT NULL,
    score DECIMAL(5,2) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$conn->query("CREATE TABLE IF NOT EXISTS about_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    body TEXT NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    video_url VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$conn->query("CREATE TABLE IF NOT EXISTS event_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    body TEXT NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    video_url VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$conn->query("CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(180) NOT NULL,
    testimonial_text TEXT NOT NULL,
    rank_text VARCHAR(255) DEFAULT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$conn->query("CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    short_description VARCHAR(255) DEFAULT NULL,
    detail_text TEXT DEFAULT NULL,
    icon_class VARCHAR(80) DEFAULT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$conn->query("CREATE TABLE IF NOT EXISTS gallery_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    caption VARCHAR(255) DEFAULT NULL,
    image_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$conn->query("CREATE TABLE IF NOT EXISTS faq_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question VARCHAR(255) NOT NULL,
    answer TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$conn->query("CREATE TABLE IF NOT EXISTS downloads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_ext VARCHAR(10) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$conn->query("CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(180) NOT NULL,
    icon_class VARCHAR(80) DEFAULT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    faculties_text TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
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

$adminUser = "admin";
$adminPassHash = password_hash("admin123", PASSWORD_DEFAULT);
$seedAdminSql = "INSERT INTO admin_users (username, password_hash)
    SELECT ?, ?
    WHERE NOT EXISTS (SELECT 1 FROM admin_users WHERE username = ?)";
$seedStmt = $conn->prepare($seedAdminSql);
if ($seedStmt) {
    $seedStmt->bind_param("sss", $adminUser, $adminPassHash, $adminUser);
    $seedStmt->execute();
    $seedStmt->close();
}

$seedTestimonials = $conn->query("SELECT COUNT(*) AS total FROM testimonials");
$totalTestimonials = $seedTestimonials ? (int) (($seedTestimonials->fetch_assoc()["total"] ?? 0)) : 0;
if ($totalTestimonials === 0) {
    $seedSql = $conn->prepare("INSERT INTO testimonials (student_name, testimonial_text, rank_text, image_path) VALUES (?, ?, ?, ?)");
    if ($seedSql) {
        $seedRows = [
            ["Deko Mohamed Ali", "Ranked 1st in the Faculty of Business Administration, Semester 4.", "Senior Student - Business Administration", "assets/c__Users_Jamal_AppData_Roaming_Cursor_User_workspaceStorage_empty-window_images_657732782_1551245710342367_4159005583300630125_n-69df97e8-6318-42b0-8af7-6057c6794bc9.png"],
            ["Muno Hassan Abdirisak", "Ranked 1st in the Faculty of Social Sciences, Semester 7.", "Senior Student - Social Sciences", "assets/c__Users_Jamal_AppData_Roaming_Cursor_User_workspaceStorage_empty-window_images_658119505_1549580877175517_9115522912666703602_n-ea623660-ab4a-43f6-99bf-55e05e2a2f90.png"],
            ["Abdullahi Mohamed Abdullahi", "Ranked 1st in the Faculty of Computer Sciences, Semester 7.", "Senior Student - Computer Science", "assets/c__Users_Jamal_AppData_Roaming_Cursor_User_workspaceStorage_empty-window_images_656664465_1549797853820486_1356689312749345785_n-a0227c41-e1c4-4719-a34f-7195ee7971e3.png"],
            ["Hamda Abdulkadir Mohamed", "Ranked 1st in the Faculty of Health Sciences, Semester 7.", "Senior Student - Health Sciences", "assets/c__Users_Jamal_AppData_Roaming_Cursor_User_workspaceStorage_empty-window_images_657904986_1550433517090253_5029225825582172397_n-b1085a67-ba6d-4f3c-8f66-1cd1df6c166c.png"]
        ];
        foreach ($seedRows as $row) {
            $seedSql->bind_param("ssss", $row[0], $row[1], $row[2], $row[3]);
            $seedSql->execute();
        }
        $seedSql->close();
    }
}

$seedDepartments = $conn->query("SELECT COUNT(*) AS total FROM departments");
$totalDepartments = $seedDepartments ? (int) (($seedDepartments->fetch_assoc()["total"] ?? 0)) : 0;
if ($totalDepartments < 5) {
    $existingNames = [];
    $existingResult = $conn->query("SELECT name FROM departments");
    if ($existingResult) {
        while ($r = $existingResult->fetch_assoc()) {
            $existingNames[strtolower(trim($r["name"] ?? ""))] = true;
        }
    }

    $seedSql = $conn->prepare("INSERT INTO departments (name, icon_class, image_path, faculties_text) VALUES (?, ?, ?, ?)");
    if ($seedSql) {
        $seedRows = [
            ["Informatics", "bi bi-pc-display-horizontal", null, "Software Engineering\nComputer Networks\nData Science\nCyber Security"],
            ["Health Science", "bi bi-heart-pulse", null, "Nursing\nPublic Health\nLaboratory\nMidwifery"],
            ["Business and Finance", "bi bi-cash-coin", null, "Financial Accounting\nAuditing\nTaxation\nBanking"],
            ["Social Work", "bi bi-people-fill", null, "Public Administration\nInternational Relations\nSociology\nDevelopment Studies"],
            ["Education", "bi bi-journal-bookmark-fill", null, "English\nMathematics\nSocial Studies\nEducational Leadership"],
        ];
        foreach ($seedRows as $row) {
            $key = strtolower(trim($row[0]));
            if (isset($existingNames[$key])) {
                continue;
            }
            $seedSql->bind_param("ssss", $row[0], $row[1], $row[2], $row[3]);
            $seedSql->execute();
        }
        $seedSql->close();
    }
}

function uploadImage(string $fileKey, string $folder): ?string
{
    if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]["error"] !== UPLOAD_ERR_OK) {
        return null;
    }

    $tmpName = $_FILES[$fileKey]["tmp_name"];
    $originalName = basename($_FILES[$fileKey]["name"]);
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowed = ["jpg", "jpeg", "png", "webp", "gif"];

    if (!in_array($ext, $allowed, true)) {
        return null;
    }

    $uploadDir = __DIR__ . "/assets/images/" . $folder;
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $newName = $folder . "_" . time() . "_" . mt_rand(1000, 9999) . "." . $ext;
    $targetPath = $uploadDir . "/" . $newName;
    if (move_uploaded_file($tmpName, $targetPath)) {
        return "assets/images/" . $folder . "/" . $newName;
    }

    return null;
}

function uploadDocument(string $fileKey): ?string
{
    if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]["error"] !== UPLOAD_ERR_OK) {
        return null;
    }

    $tmpName = $_FILES[$fileKey]["tmp_name"];
    $originalName = basename($_FILES[$fileKey]["name"]);
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowed = ["pdf", "doc", "docx", "xls", "xlsx", "ppt", "pptx"];

    if (!in_array($ext, $allowed, true)) {
        return null;
    }

    $uploadDir = __DIR__ . "/assets/documents";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $newName = "doc_" . time() . "_" . mt_rand(1000, 9999) . "." . $ext;
    $targetPath = $uploadDir . "/" . $newName;
    if (move_uploaded_file($tmpName, $targetPath)) {
        return "assets/documents/" . $newName;
    }

    return null;
}

function sanitizeUrl(?string $url): ?string
{
    $url = trim((string) ($url ?? ""));
    if ($url === "") {
        return null;
    }
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return null;
    }
    return $url;
}

if (isset($_GET["logout"])) {
    $_SESSION = [];
    session_destroy();
    header("Location: admin.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["admin_login"])) {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    $stmt = $conn->prepare("SELECT id, username, password_hash FROM admin_users WHERE username = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        if ($user && password_verify($password, $user["password_hash"])) {
            $_SESSION["admin_logged_in"] = true;
            $_SESSION["admin_username"] = $user["username"];
            header("Location: admin.php");
            exit();
        }
    }
    $errorMessage = "Invalid admin username or password.";
}

$isLoggedIn = !empty($_SESSION["admin_logged_in"]);

if ($isLoggedIn && $_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["create_news"])) {
        $title = trim($_POST["title"] ?? "");
        $body = trim($_POST["body"] ?? "");
        if ($title === "" || $body === "") {
            $errorMessage = "Title and content are required for news.";
        } else {
            $imagePath = uploadImage("image", "news");
            $stmtNews = $conn->prepare("INSERT INTO news_announcements (title, body, image_path) VALUES (?, ?, ?)");
            if ($stmtNews) {
                $stmtNews->bind_param("sss", $title, $body, $imagePath);
                $stmtNews->execute();
                $stmtNews->close();
                $flashMessage = "News item added successfully.";
            }
        }
    }

    if (isset($_POST["delete_news"])) {
        $newsId = (int) ($_POST["news_id"] ?? 0);
        if ($newsId > 0) {
            $stmtDelete = $conn->prepare("DELETE FROM news_announcements WHERE id = ?");
            if ($stmtDelete) {
                $stmtDelete->bind_param("i", $newsId);
                $stmtDelete->execute();
                $stmtDelete->close();
                $flashMessage = "News item deleted.";
            }
        }
    }

    if (isset($_POST["start_edit_news"])) {
        $editingNewsId = (int) ($_POST["news_id"] ?? 0);
    }

    if (isset($_POST["save_edit_news"])) {
        $newsId = (int) ($_POST["news_id"] ?? 0);
        $title = trim($_POST["title"] ?? "");
        $body = trim($_POST["body"] ?? "");
        $newImagePath = uploadImage("image", "news");

        if ($newsId > 0 && $title !== "" && $body !== "") {
            if ($newImagePath) {
                $stmtUpdate = $conn->prepare("UPDATE news_announcements SET title = ?, body = ?, image_path = ? WHERE id = ?");
                if ($stmtUpdate) {
                    $stmtUpdate->bind_param("sssi", $title, $body, $newImagePath, $newsId);
                    $stmtUpdate->execute();
                    $stmtUpdate->close();
                }
            } else {
                $stmtUpdate = $conn->prepare("UPDATE news_announcements SET title = ?, body = ? WHERE id = ?");
                if ($stmtUpdate) {
                    $stmtUpdate->bind_param("ssi", $title, $body, $newsId);
                    $stmtUpdate->execute();
                    $stmtUpdate->close();
                }
            }
            $flashMessage = "News item updated.";
        }
    }

    if (isset($_POST["create_staff"])) {
        $fullName = trim($_POST["full_name"] ?? "");
        $specialization = trim($_POST["specialization"] ?? "");
        if ($fullName === "" || $specialization === "") {
            $errorMessage = "Staff name and specialization are required.";
        } else {
            $imagePath = uploadImage("staff_image", "staff");
            $stmtStaff = $conn->prepare("INSERT INTO staff_members (full_name, specialization, image_path) VALUES (?, ?, ?)");
            if ($stmtStaff) {
                $stmtStaff->bind_param("sss", $fullName, $specialization, $imagePath);
                $stmtStaff->execute();
                $stmtStaff->close();
                $flashMessage = "Staff member added successfully.";
            }
        }
    }

    if (isset($_POST["delete_staff"])) {
        $staffId = (int) ($_POST["staff_id"] ?? 0);
        if ($staffId > 0) {
            $stmtDeleteStaff = $conn->prepare("DELETE FROM staff_members WHERE id = ?");
            if ($stmtDeleteStaff) {
                $stmtDeleteStaff->bind_param("i", $staffId);
                $stmtDeleteStaff->execute();
                $stmtDeleteStaff->close();
                $flashMessage = "Staff member deleted.";
            }
        }
    }

    if (isset($_POST["start_edit_staff"])) {
        $editingStaffId = (int) ($_POST["staff_id"] ?? 0);
    }

    if (isset($_POST["save_edit_staff"])) {
        $staffId = (int) ($_POST["staff_id"] ?? 0);
        $fullName = trim($_POST["full_name"] ?? "");
        $specialization = trim($_POST["specialization"] ?? "");
        $newImagePath = uploadImage("staff_image", "staff");
        if ($staffId > 0 && $fullName !== "" && $specialization !== "") {
            if ($newImagePath) {
                $stmt = $conn->prepare("UPDATE staff_members SET full_name = ?, specialization = ?, image_path = ? WHERE id = ?");
                if ($stmt) {
                    $stmt->bind_param("sssi", $fullName, $specialization, $newImagePath, $staffId);
                    $stmt->execute();
                    $stmt->close();
                }
            } else {
                $stmt = $conn->prepare("UPDATE staff_members SET full_name = ?, specialization = ? WHERE id = ?");
                if ($stmt) {
                    $stmt->bind_param("ssi", $fullName, $specialization, $staffId);
                    $stmt->execute();
                    $stmt->close();
                }
            }
            $flashMessage = "Staff member updated.";
        }
    }

    if (isset($_POST["update_admission_status"])) {
        $admissionId = (int) ($_POST["admission_id"] ?? 0);
        $status = trim($_POST["status"] ?? "pending");
        $allowedStatus = ["pending", "accepted", "rejected"];
        if ($admissionId > 0 && in_array($status, $allowedStatus, true)) {
            $stmtAdmission = $conn->prepare("UPDATE admission_applications SET status = ? WHERE id = ?");
            if ($stmtAdmission) {
                $stmtAdmission->bind_param("si", $status, $admissionId);
                $stmtAdmission->execute();
                $stmtAdmission->close();
                $flashMessage = "Admission status updated.";
            }
        }
    }

    if (isset($_POST["create_about"])) {
        $title = trim($_POST["about_title"] ?? "");
        $body = trim($_POST["about_body"] ?? "");
        $videoUrl = sanitizeUrl($_POST["about_video_url"] ?? null);

        if ($title === "" || $body === "") {
            $errorMessage = "About title and content are required.";
        } else {
            $imagePath = uploadImage("about_image", "about");
            $stmt = $conn->prepare("INSERT INTO about_posts (title, body, image_path, video_url) VALUES (?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("ssss", $title, $body, $imagePath, $videoUrl);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "About post added successfully.";
            }
        }
    }

    if (isset($_POST["delete_about"])) {
        $aboutId = (int) ($_POST["about_id"] ?? 0);
        if ($aboutId > 0) {
            $stmt = $conn->prepare("DELETE FROM about_posts WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("i", $aboutId);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "About post deleted.";
            }
        }
    }

    if (isset($_POST["create_event"])) {
        $title = trim($_POST["event_title"] ?? "");
        $body = trim($_POST["event_body"] ?? "");
        $videoUrl = sanitizeUrl($_POST["event_video_url"] ?? null);

        if ($title === "" || $body === "") {
            $errorMessage = "Event title and content are required.";
        } else {
            $imagePath = uploadImage("event_image", "events");
            $stmt = $conn->prepare("INSERT INTO event_posts (title, body, image_path, video_url) VALUES (?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("ssss", $title, $body, $imagePath, $videoUrl);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "Event post added successfully.";
            }
        }
    }

    if (isset($_POST["delete_event"])) {
        $eventId = (int) ($_POST["event_id"] ?? 0);
        if ($eventId > 0) {
            $stmt = $conn->prepare("DELETE FROM event_posts WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("i", $eventId);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "Event post deleted.";
            }
        }
    }

    if (isset($_POST["save_home_settings"])) {
        $heroTitle = trim($_POST["hero_title"] ?? "");
        $heroSubtitle = trim($_POST["hero_subtitle"] ?? "");
        $heroButtonText = trim($_POST["hero_button_text"] ?? "");
        $heroButtonLink = trim($_POST["hero_button_link"] ?? "");
        $aboutTitle = trim($_POST["about_title_main"] ?? "");
        $aboutBody = trim($_POST["about_body_main"] ?? "");
        $aboutVideoUrl = sanitizeUrl($_POST["about_video_url_main"] ?? null);
        $leaderName = trim($_POST["leader_name"] ?? "");
        $leaderTitle = trim($_POST["leader_title"] ?? "");
        $leaderBio = trim($_POST["leader_bio"] ?? "");
        $contactAddress = trim($_POST["contact_address"] ?? "");
        $contactEmail = trim($_POST["contact_email"] ?? "");
        $contactPhone = trim($_POST["contact_phone"] ?? "");
        $socialFacebook = sanitizeUrl($_POST["social_facebook"] ?? null);
        $socialTwitter = sanitizeUrl($_POST["social_twitter"] ?? null);
        $socialInstagram = sanitizeUrl($_POST["social_instagram"] ?? null);
        $footerAboutText = trim($_POST["footer_about_text"] ?? "");
        $footerCopyrightText = trim($_POST["footer_copyright_text"] ?? "");

        $heroImagePath = uploadImage("hero_image", "branding");
        $leaderImagePath = uploadImage("leader_image", "about");

        $existing = $conn->query("SELECT * FROM home_settings ORDER BY id DESC LIMIT 1");
        $existingRow = $existing ? $existing->fetch_assoc() : null;
        $settingsId = $existingRow ? (int) $existingRow["id"] : 0;

        if ($heroImagePath === null && $existingRow && !empty($existingRow["hero_image_path"])) {
            $heroImagePath = $existingRow["hero_image_path"];
        }
        if ($leaderImagePath === null && $existingRow && !empty($existingRow["leader_image_path"])) {
            $leaderImagePath = $existingRow["leader_image_path"];
        }

        if ($settingsId > 0) {
            $stmt = $conn->prepare("UPDATE home_settings SET hero_title = ?, hero_subtitle = ?, hero_button_text = ?, hero_button_link = ?, hero_image_path = ?, about_title = ?, about_body = ?, about_video_url = ?, leader_name = ?, leader_title = ?, leader_bio = ?, leader_image_path = ?, contact_address = ?, contact_email = ?, contact_phone = ?, social_facebook = ?, social_twitter = ?, social_instagram = ?, footer_about_text = ?, footer_copyright_text = ? WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param(
                    "ssssssssssssssssssssi",
                    $heroTitle,
                    $heroSubtitle,
                    $heroButtonText,
                    $heroButtonLink,
                    $heroImagePath,
                    $aboutTitle,
                    $aboutBody,
                    $aboutVideoUrl,
                    $leaderName,
                    $leaderTitle,
                    $leaderBio,
                    $leaderImagePath,
                    $contactAddress,
                    $contactEmail,
                    $contactPhone,
                    $socialFacebook,
                    $socialTwitter,
                    $socialInstagram,
                    $footerAboutText,
                    $footerCopyrightText,
                    $settingsId
                );
                $stmt->execute();
                $stmt->close();
            }
        } else {
            $stmt = $conn->prepare("INSERT INTO home_settings (hero_title, hero_subtitle, hero_button_text, hero_button_link, hero_image_path, about_title, about_body, about_video_url, leader_name, leader_title, leader_bio, leader_image_path, contact_address, contact_email, contact_phone, social_facebook, social_twitter, social_instagram, footer_about_text, footer_copyright_text) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param(
                    "ssssssssssssssssssss",
                    $heroTitle,
                    $heroSubtitle,
                    $heroButtonText,
                    $heroButtonLink,
                    $heroImagePath,
                    $aboutTitle,
                    $aboutBody,
                    $aboutVideoUrl,
                    $leaderName,
                    $leaderTitle,
                    $leaderBio,
                    $leaderImagePath,
                    $contactAddress,
                    $contactEmail,
                    $contactPhone,
                    $socialFacebook,
                    $socialTwitter,
                    $socialInstagram,
                    $footerAboutText,
                    $footerCopyrightText
                );
                $stmt->execute();
                $stmt->close();
            }
        }
        $flashMessage = "Home/About settings saved successfully.";
    }

    if (isset($_POST["create_course"])) {
        $title = trim($_POST["course_title"] ?? "");
        $short = trim($_POST["course_short"] ?? "");
        $detail = trim($_POST["course_detail"] ?? "");
        $iconClass = trim($_POST["course_icon_class"] ?? "");
        $imagePath = uploadImage("course_image", "courses");
        if ($title === "") {
            $errorMessage = "Course title is required.";
        } else {
            $stmt = $conn->prepare("INSERT INTO courses (title, short_description, detail_text, icon_class, image_path) VALUES (?, ?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("sssss", $title, $short, $detail, $iconClass, $imagePath);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "Course added successfully.";
            }
        }
    }

    if (isset($_POST["create_department"])) {
        $name = trim($_POST["dept_name"] ?? "");
        $iconClass = trim($_POST["dept_icon_class"] ?? "");
        $facultiesText = trim($_POST["dept_faculties"] ?? "");
        $imagePath = uploadImage("dept_image", "departments");
        if ($name === "") {
            $errorMessage = "Department name is required.";
        } else {
            $stmt = $conn->prepare("INSERT INTO departments (name, icon_class, image_path, faculties_text) VALUES (?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("ssss", $name, $iconClass, $imagePath, $facultiesText);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "Department added successfully.";
            }
        }
    }

    if (isset($_POST["create_student"])) {
        $studentId = trim($_POST["student_id"] ?? "");
        $fullName = trim($_POST["student_full_name"] ?? "");
        $program = trim($_POST["student_program"] ?? "");
        $password = trim($_POST["student_password"] ?? "");
        if ($studentId === "" || $fullName === "" || $program === "" || $password === "") {
            $errorMessage = "Student ID, name, program and password are required.";
        } else {
            $exists = false;
            $check = $conn->prepare("SELECT 1 FROM students WHERE student_id = ? LIMIT 1");
            if ($check) {
                $check->bind_param("s", $studentId);
                $check->execute();
                $check->store_result();
                $exists = $check->num_rows > 0;
                $check->close();
            }
            if ($exists) {
                $errorMessage = "Student ID already exists. Please use a different ID.";
            } else {
            $passHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO students (student_id, full_name, program, password_hash) VALUES (?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("ssss", $studentId, $fullName, $program, $passHash);
                try {
                    if ($stmt->execute()) {
                        $flashMessage = "Student created successfully.";
                    } else {
                        $errorMessage = "Failed to create student. Please try again.";
                    }
                } catch (mysqli_sql_exception $e) {
                    $errorMessage = "Failed to create student. Student ID may already exist.";
                }
                $stmt->close();
            }
            }
        }
    }

    if (isset($_POST["add_grade"])) {
        $sid = trim($_POST["grade_student_id"] ?? "");
        $semester = trim($_POST["grade_semester"] ?? "");
        $course = trim($_POST["grade_course"] ?? "");
        $grade = trim($_POST["grade_value"] ?? "");
        $scoreRaw = trim($_POST["grade_score"] ?? "");
        $score = $scoreRaw === "" ? null : (float) $scoreRaw;
        if ($sid !== "" && $semester !== "" && $course !== "" && $grade !== "") {
            $stmt = $conn->prepare("INSERT INTO student_grades (student_id, semester, course, grade, score) VALUES (?, ?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("ssssd", $sid, $semester, $course, $grade, $score);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "Grade added.";
            }
        } else {
            $errorMessage = "Grade fields are required.";
        }
    }

    if (isset($_POST["add_grades_batch"])) {
        $sid = trim($_POST["grade_student_id"] ?? "");
        $semester = trim($_POST["grade_semester"] ?? "");
        if ($sid === "" || $semester === "") {
            $errorMessage = "Student ID and Semester are required.";
        } else {
            $stmt = $conn->prepare("INSERT INTO student_grades (student_id, semester, course, grade, score) VALUES (?, ?, ?, ?, ?)");
            if ($stmt) {
                $inserted = 0;
                $conn->begin_transaction();
                try {
                    for ($i = 1; $i <= 5; $i++) {
                        $course = trim($_POST["grade_course_" . $i] ?? "");
                        $grade = trim($_POST["grade_value_" . $i] ?? "");
                        $scoreRaw = trim($_POST["grade_score_" . $i] ?? "");
                        $score = $scoreRaw === "" ? null : (float) $scoreRaw;
                        if ($course === "" && $grade === "" && $scoreRaw === "") {
                            continue;
                        }
                        if ($course === "" || $grade === "") {
                            continue;
                        }
                        $stmt->bind_param("ssssd", $sid, $semester, $course, $grade, $score);
                        $stmt->execute();
                        $inserted++;
                    }
                    $conn->commit();
                    $flashMessage = $inserted > 0 ? ("Added " . $inserted . " grade(s).") : "No grades were added.";
                } catch (mysqli_sql_exception $e) {
                    $conn->rollback();
                    $errorMessage = "Failed to add grades. Please try again.";
                }
                $stmt->close();
            }
        }
    }

    if (isset($_POST["delete_grade"])) {
        $gid = (int) ($_POST["grade_id"] ?? 0);
        if ($gid > 0) {
            $stmt = $conn->prepare("DELETE FROM student_grades WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("i", $gid);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "Grade deleted.";
            }
        }
    }

    if (isset($_POST["add_attendance"])) {
        $sid = trim($_POST["att_student_id"] ?? "");
        $semester = trim($_POST["att_semester"] ?? "");
        $course = trim($_POST["att_course"] ?? "");
        $attended = (int) ($_POST["att_attended"] ?? 0);
        $total = (int) ($_POST["att_total"] ?? 0);
        if ($sid !== "" && $semester !== "" && $course !== "" && $total > 0) {
            $stmt = $conn->prepare("INSERT INTO student_attendance (student_id, semester, course, attended, total) VALUES (?, ?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("sssii", $sid, $semester, $course, $attended, $total);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "Attendance added.";
            }
        } else {
            $errorMessage = "Attendance fields are required (total must be > 0).";
        }
    }

    if (isset($_POST["add_attendance_batch"])) {
        $sid = trim($_POST["att_student_id"] ?? "");
        $semester = trim($_POST["att_semester"] ?? "");
        if ($sid === "" || $semester === "") {
            $errorMessage = "Student ID and Semester are required.";
        } else {
            $stmt = $conn->prepare("INSERT INTO student_attendance (student_id, semester, course, attended, total) VALUES (?, ?, ?, ?, ?)");
            if ($stmt) {
                $inserted = 0;
                $conn->begin_transaction();
                try {
                    for ($i = 1; $i <= 5; $i++) {
                        $course = trim($_POST["att_course_" . $i] ?? "");
                        $attendedRaw = trim($_POST["att_attended_" . $i] ?? "");
                        $totalRaw = trim($_POST["att_total_" . $i] ?? "");
                        if ($course === "" && $attendedRaw === "" && $totalRaw === "") {
                            continue;
                        }
                        if ($course === "" || $totalRaw === "") {
                            continue;
                        }
                        $attended = (int) $attendedRaw;
                        $total = (int) $totalRaw;
                        if ($total <= 0) {
                            continue;
                        }
                        $stmt->bind_param("sssii", $sid, $semester, $course, $attended, $total);
                        $stmt->execute();
                        $inserted++;
                    }
                    $conn->commit();
                    $flashMessage = $inserted > 0 ? ("Added " . $inserted . " attendance record(s).") : "No attendance records were added.";
                } catch (mysqli_sql_exception $e) {
                    $conn->rollback();
                    $errorMessage = "Failed to add attendance. Please try again.";
                }
                $stmt->close();
            }
        }
    }

    if (isset($_POST["delete_attendance"])) {
        $aid = (int) ($_POST["attendance_id"] ?? 0);
        if ($aid > 0) {
            $stmt = $conn->prepare("DELETE FROM student_attendance WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("i", $aid);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "Attendance deleted.";
            }
        }
    }

    if (isset($_POST["delete_course"])) {
        $courseId = (int) ($_POST["course_id"] ?? 0);
        if ($courseId > 0) {
            $stmt = $conn->prepare("DELETE FROM courses WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("i", $courseId);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "Course deleted.";
            }
        }
    }

    if (isset($_POST["create_gallery_image"])) {
        $caption = trim($_POST["gallery_caption"] ?? "");
        $imagePath = uploadImage("gallery_image", "gallery");
        if ($imagePath === null) {
            $errorMessage = "Please choose a valid image file (jpg, jpeg, png, webp, gif).";
        } else {
            $stmt = $conn->prepare("INSERT INTO gallery_images (caption, image_path) VALUES (?, ?)");
            if ($stmt) {
                $stmt->bind_param("ss", $caption, $imagePath);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "Photo added to gallery.";
            }
        }
    }

    if (isset($_POST["delete_gallery_image"])) {
        $galleryId = (int) ($_POST["gallery_id"] ?? 0);
        if ($galleryId > 0) {
            $stmt = $conn->prepare("DELETE FROM gallery_images WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("i", $galleryId);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "Photo removed from gallery.";
            }
        }
    }

    if (isset($_POST["delete_department"])) {
        $deptId = (int) ($_POST["dept_id"] ?? 0);
        if ($deptId > 0) {
            $stmt = $conn->prepare("DELETE FROM departments WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("i", $deptId);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "Department deleted.";
            }
        }
    }

    if (isset($_POST["start_edit_department"])) {
        $editingDepartmentId = (int) ($_POST["dept_id"] ?? 0);
    }

    if (isset($_POST["save_edit_department"])) {
        $deptId = (int) ($_POST["dept_id"] ?? 0);
        $name = trim($_POST["dept_name"] ?? "");
        $iconClass = trim($_POST["dept_icon_class"] ?? "");
        $facultiesText = trim($_POST["dept_faculties"] ?? "");
        $newImagePath = uploadImage("dept_image", "departments");
        if ($deptId > 0 && $name !== "") {
            if ($newImagePath) {
                $stmt = $conn->prepare("UPDATE departments SET name = ?, icon_class = ?, image_path = ?, faculties_text = ? WHERE id = ?");
                if ($stmt) {
                    $stmt->bind_param("ssssi", $name, $iconClass, $newImagePath, $facultiesText, $deptId);
                    $stmt->execute();
                    $stmt->close();
                }
            } else {
                $stmt = $conn->prepare("UPDATE departments SET name = ?, icon_class = ?, faculties_text = ? WHERE id = ?");
                if ($stmt) {
                    $stmt->bind_param("sssi", $name, $iconClass, $facultiesText, $deptId);
                    $stmt->execute();
                    $stmt->close();
                }
            }
            $flashMessage = "Department updated.";
        }
    }

    if (isset($_POST["start_edit_course"])) {
        $editingCourseId = (int) ($_POST["course_id"] ?? 0);
    }

    if (isset($_POST["save_edit_course"])) {
        $courseId = (int) ($_POST["course_id"] ?? 0);
        $title = trim($_POST["course_title"] ?? "");
        $short = trim($_POST["course_short"] ?? "");
        $detail = trim($_POST["course_detail"] ?? "");
        $iconClass = trim($_POST["course_icon_class"] ?? "");
        $newImagePath = uploadImage("course_image", "courses");
        if ($courseId > 0 && $title !== "") {
            if ($newImagePath) {
                $stmt = $conn->prepare("UPDATE courses SET title = ?, short_description = ?, detail_text = ?, icon_class = ?, image_path = ? WHERE id = ?");
                if ($stmt) {
                    $stmt->bind_param("sssssi", $title, $short, $detail, $iconClass, $newImagePath, $courseId);
                    $stmt->execute();
                    $stmt->close();
                }
            } else {
                $stmt = $conn->prepare("UPDATE courses SET title = ?, short_description = ?, detail_text = ?, icon_class = ? WHERE id = ?");
                if ($stmt) {
                    $stmt->bind_param("ssssi", $title, $short, $detail, $iconClass, $courseId);
                    $stmt->execute();
                    $stmt->close();
                }
            }
            $flashMessage = "Course updated.";
        }
    }

    if (isset($_POST["create_faq"])) {
        $question = trim($_POST["faq_question"] ?? "");
        $answer = trim($_POST["faq_answer"] ?? "");
        if ($question === "" || $answer === "") {
            $errorMessage = "Both question and answer are required.";
        } else {
            $stmt = $conn->prepare("INSERT INTO faq_items (question, answer) VALUES (?, ?)");
            if ($stmt) {
                $stmt->bind_param("ss", $question, $answer);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "FAQ added successfully.";
            }
        }
    }

    if (isset($_POST["delete_faq"])) {
        $faqId = (int) ($_POST["faq_id"] ?? 0);
        if ($faqId > 0) {
            $stmt = $conn->prepare("DELETE FROM faq_items WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("i", $faqId);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "FAQ deleted.";
            }
        }
    }

    if (isset($_POST["start_edit_faq"])) {
        $editingFaqId = (int) ($_POST["faq_id"] ?? 0);
    }

    if (isset($_POST["save_edit_faq"])) {
        $faqId = (int) ($_POST["faq_id"] ?? 0);
        $question = trim($_POST["faq_question"] ?? "");
        $answer = trim($_POST["faq_answer"] ?? "");
        if ($faqId > 0 && $question !== "" && $answer !== "") {
            $stmt = $conn->prepare("UPDATE faq_items SET question = ?, answer = ? WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("ssi", $question, $answer, $faqId);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "FAQ updated.";
            }
        }
    }

    if (isset($_POST["create_download"])) {
        $title = trim($_POST["download_title"] ?? "");
        $filePath = uploadDocument("download_file");
        if ($title === "" || $filePath === null) {
            $errorMessage = "A title and a valid document file (PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX) are required.";
        } else {
            $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
            $stmt = $conn->prepare("INSERT INTO downloads (title, file_path, file_ext) VALUES (?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("sss", $title, $filePath, $ext);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "Document added successfully.";
            }
        }
    }

    if (isset($_POST["delete_download"])) {
        $downloadId = (int) ($_POST["download_id"] ?? 0);
        if ($downloadId > 0) {
            $stmt = $conn->prepare("DELETE FROM downloads WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("i", $downloadId);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "Document removed.";
            }
        }
    }

    if (isset($_POST["create_testimonial"])) {
        $studentName = trim($_POST["student_name"] ?? "");
        $testimonialText = trim($_POST["testimonial_text"] ?? "");
        $rankText = trim($_POST["rank_text"] ?? "");
        if ($studentName === "" || $testimonialText === "") {
            $errorMessage = "Student name and testimonial are required.";
        } else {
            $imagePath = uploadImage("testimonial_image", "testimonials");
            $stmt = $conn->prepare("INSERT INTO testimonials (student_name, testimonial_text, rank_text, image_path) VALUES (?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("ssss", $studentName, $testimonialText, $rankText, $imagePath);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "Testimonial added successfully.";
            }
        }
    }

    if (isset($_POST["delete_testimonial"])) {
        $testimonialId = (int) ($_POST["testimonial_id"] ?? 0);
        if ($testimonialId > 0) {
            $stmt = $conn->prepare("DELETE FROM testimonials WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("i", $testimonialId);
                $stmt->execute();
                $stmt->close();
                $flashMessage = "Testimonial deleted.";
            }
        }
    }

    if (isset($_POST["start_edit_testimonial"])) {
        $editingTestimonialId = (int) ($_POST["testimonial_id"] ?? 0);
    }

    if (isset($_POST["save_edit_testimonial"])) {
        $testimonialId = (int) ($_POST["testimonial_id"] ?? 0);
        $studentName = trim($_POST["student_name"] ?? "");
        $testimonialText = trim($_POST["testimonial_text"] ?? "");
        $rankText = trim($_POST["rank_text"] ?? "");
        $newImagePath = uploadImage("testimonial_image", "testimonials");
        if ($testimonialId > 0 && $studentName !== "" && $testimonialText !== "") {
            if ($newImagePath) {
                $stmt = $conn->prepare("UPDATE testimonials SET student_name = ?, testimonial_text = ?, rank_text = ?, image_path = ? WHERE id = ?");
                if ($stmt) {
                    $stmt->bind_param("ssssi", $studentName, $testimonialText, $rankText, $newImagePath, $testimonialId);
                    $stmt->execute();
                    $stmt->close();
                }
            } else {
                $stmt = $conn->prepare("UPDATE testimonials SET student_name = ?, testimonial_text = ?, rank_text = ? WHERE id = ?");
                if ($stmt) {
                    $stmt->bind_param("sssi", $studentName, $testimonialText, $rankText, $testimonialId);
                    $stmt->execute();
                    $stmt->close();
                }
            }
            $flashMessage = "Testimonial updated.";
        }
    }
}

if ($isLoggedIn) {
    $dashboardStats = [
        "students" => 0,
        "pending_admissions" => 0,
        "staff" => 0,
        "news" => 0,
        "departments" => 0,
        "messages" => 0,
    ];
    $statQueries = [
        "students" => "SELECT COUNT(*) AS total FROM students",
        "pending_admissions" => "SELECT COUNT(*) AS total FROM admission_applications WHERE status = 'pending'",
        "staff" => "SELECT COUNT(*) AS total FROM staff_members",
        "news" => "SELECT COUNT(*) AS total FROM news_announcements",
        "departments" => "SELECT COUNT(*) AS total FROM departments",
        "messages" => "SELECT COUNT(*) AS total FROM contact_messages",
    ];
    foreach ($statQueries as $statKey => $statSql) {
        $statResult = $conn->query($statSql);
        if ($statResult) {
            $dashboardStats[$statKey] = (int) $statResult->fetch_assoc()["total"];
        }
    }

    $result = $conn->query("SELECT id, name, email, subject, message, created_at FROM contact_messages ORDER BY id DESC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }
    }

    $listResult = $conn->query("SELECT id, title, body, image_path, created_at FROM news_announcements ORDER BY id DESC");
    if ($listResult) {
        while ($row = $listResult->fetch_assoc()) {
            $newsItems[] = $row;
        }
    }

    $staffResult = $conn->query("SELECT id, full_name, specialization, image_path, created_at FROM staff_members ORDER BY id DESC");
    if ($staffResult) {
        while ($row = $staffResult->fetch_assoc()) {
            $staffItems[] = $row;
        }
    }

    $admissionsResult = $conn->query("SELECT id, name, phone, program, status, created_at FROM admission_applications ORDER BY id DESC");
    if ($admissionsResult) {
        while ($row = $admissionsResult->fetch_assoc()) {
            $admissionsItems[] = $row;
        }
    }

    $aboutResult = $conn->query("SELECT id, title, body, image_path, video_url, created_at FROM about_posts ORDER BY id DESC");
    if ($aboutResult) {
        while ($row = $aboutResult->fetch_assoc()) {
            $aboutItems[] = $row;
        }
    }

    $eventResult = $conn->query("SELECT id, title, body, image_path, video_url, created_at FROM event_posts ORDER BY id DESC");
    if ($eventResult) {
        while ($row = $eventResult->fetch_assoc()) {
            $eventItems[] = $row;
        }
    }

    $testimonialResult = $conn->query("SELECT id, student_name, testimonial_text, rank_text, image_path, created_at FROM testimonials ORDER BY id DESC");
    if ($testimonialResult) {
        while ($row = $testimonialResult->fetch_assoc()) {
            $testimonialItems[] = $row;
        }
    }

    $courseResult = $conn->query("SELECT id, title, short_description, detail_text, icon_class, image_path, created_at FROM courses ORDER BY id DESC");
    if ($courseResult) {
        while ($row = $courseResult->fetch_assoc()) {
            $courseItems[] = $row;
        }
    }

    $galleryResult = $conn->query("SELECT id, caption, image_path, created_at FROM gallery_images ORDER BY id DESC");
    if ($galleryResult) {
        while ($row = $galleryResult->fetch_assoc()) {
            $galleryItems[] = $row;
        }
    }

    $faqResult = $conn->query("SELECT id, question, answer, created_at FROM faq_items ORDER BY id ASC");
    if ($faqResult) {
        while ($row = $faqResult->fetch_assoc()) {
            $faqItems[] = $row;
        }
    }

    $downloadResult = $conn->query("SELECT id, title, file_path, file_ext, created_at FROM downloads ORDER BY id DESC");
    if ($downloadResult) {
        while ($row = $downloadResult->fetch_assoc()) {
            $downloadItems[] = $row;
        }
    }

    $deptResult = $conn->query("SELECT id, name, icon_class, image_path, faculties_text, created_at FROM departments ORDER BY id DESC");
    if ($deptResult) {
        while ($row = $deptResult->fetch_assoc()) {
            $departmentItems[] = $row;
        }
    }

    $studentsResult = $conn->query("SELECT student_id, full_name, program, created_at FROM students ORDER BY id DESC LIMIT 30");
    if ($studentsResult) {
        while ($row = $studentsResult->fetch_assoc()) {
            $studentsList[] = $row;
        }
    }

    $gradesResult = $conn->query("SELECT id, student_id, semester, course, grade, score, created_at FROM student_grades ORDER BY id DESC LIMIT 30");
    if ($gradesResult) {
        while ($row = $gradesResult->fetch_assoc()) {
            $recentGrades[] = $row;
        }
    }

    $attResult = $conn->query("SELECT id, student_id, semester, course, attended, total, created_at FROM student_attendance ORDER BY id DESC LIMIT 30");
    if ($attResult) {
        while ($row = $attResult->fetch_assoc()) {
            $recentAttendance[] = $row;
        }
    }

    $settingsResult = $conn->query("SELECT * FROM home_settings ORDER BY id DESC LIMIT 1");
    if ($settingsResult) {
        $homeSettings = $settingsResult->fetch_assoc();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous"
    />
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(180deg, #eef3ff 0%, #f8faff 100%);
            font-family: "Poppins", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        .admin-shell {
            max-width: 1200px;
        }
        .admin-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 1rem;
            align-items: start;
        }
        .admin-sidebar {
            position: sticky;
            top: 18px;
        }
        .admin-nav {
            border-radius: 16px;
            border: 1px solid #e3eafe;
            background: #fff;
            box-shadow: 0 12px 26px rgba(9, 22, 62, 0.06);
            padding: 0.85rem;
        }
        .admin-nav a {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.55rem 0.7rem;
            border-radius: 12px;
            text-decoration: none;
            color: #1b2b3a;
            font-weight: 600;
        }
        .admin-nav a:hover {
            background: #f2f6ff;
        }
        .admin-nav a.active {
            background: linear-gradient(135deg, rgba(13, 110, 253, 0.14), rgba(242, 201, 76, 0.14));
            border: 1px solid rgba(13, 110, 253, 0.22);
        }
        .admin-nav .logo-row {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.35rem 0.4rem 0.85rem;
            border-bottom: 1px solid #eef2ff;
            margin-bottom: 0.75rem;
        }
        .admin-nav .logo-row img {
            width: 40px;
            height: 40px;
            object-fit: contain;
            background: #fff;
            border-radius: 10px;
            padding: 4px;
            border: 1px solid #eef2ff;
        }
        .admin-nav .logo-row .title {
            line-height: 1.15;
        }
        .admin-nav .logo-row .title strong {
            display: block;
        }
        .admin-nav .logo-row .title small {
            color: #6b7a90;
        }
        @media (max-width: 991px) {
            .admin-layout {
                grid-template-columns: 1fr;
            }
            .admin-sidebar {
                position: static;
            }
        }
        .admin-topbar {
            background: linear-gradient(135deg, #0a1d54, #102d7d);
            border-radius: 16px;
            color: #fff;
            padding: 1rem 1.2rem;
            box-shadow: 0 12px 28px rgba(8, 23, 63, 0.24);
        }
        .admin-topbar .logo {
            width: 46px;
            height: 46px;
            object-fit: contain;
            background: #fff;
            border-radius: 10px;
            padding: 4px;
        }
        .admin-menu {
            display: flex;
            gap: 0.45rem;
            flex-wrap: wrap;
        }
        .admin-menu .badge-link {
            text-decoration: none;
            color: #cfe1ff;
            padding: 0.3rem 0.7rem;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            font-size: 0.84rem;
        }
        .admin-menu .badge-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.14);
        }
        .card {
            border-radius: 14px !important;
            box-shadow: 0 8px 22px rgba(9, 22, 62, 0.08) !important;
            border: 1px solid #e3eafe !important;
            overflow: hidden;
        }
        .card .card-body {
            background: #fff;
        }
        .card .h5 {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            background: linear-gradient(90deg, #f4f7ff, #ffffff);
            border: 1px solid #e7edff;
            border-radius: 10px;
            padding: 0.55rem 0.7rem;
            margin-bottom: 1rem !important;
            position: relative;
        }
        .card .h5::after {
            content: "";
            width: 24px;
            height: 24px;
            margin-left: auto;
            border-radius: 50%;
            border: 1px solid #d5e2ff;
            background: #fff url("assets/images/branding/admas-logo.png") center/18px 18px no-repeat;
        }
        /* Show only the selected panel (avoid clutter) */
        [id^="panel-"] {
            display: none;
        }
        [id^="panel-"].active {
            display: block;
        }
        [id^="panel-"].tone-a .card-body {
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        }
        [id^="panel-"].tone-b .card-body {
            background: linear-gradient(180deg, #ffffff 0%, #fffaf2 100%);
        }
        .table thead th {
            white-space: nowrap;
        }
        .table {
            border: 1px solid #eaf0ff;
            border-radius: 10px;
            overflow: hidden;
        }
        .table thead.table-light th,
        .table thead.table-dark th {
            border-bottom: none;
            font-size: 0.88rem;
            letter-spacing: 0.2px;
        }
        .form-control,
        .form-select {
            border-radius: 10px;
            border: 1px solid #dbe5ff;
        }
        .form-control:focus,
        .form-select:focus {
            border-color: #9bb8ff;
            box-shadow: 0 0 0 0.2rem rgba(58, 115, 255, 0.16);
        }
        .btn-primary {
            background: #0a2d88;
            border-color: #0a2d88;
        }
        .btn-primary:hover {
            background: #08266f;
            border-color: #08266f;
        }
        .btn-success {
            background: #008d5a;
            border-color: #008d5a;
        }
        .btn-success:hover {
            background: #00784d;
            border-color: #00784d;
        }
        .alert {
            border: none;
            border-radius: 12px;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container admin-shell py-4 py-lg-5">
        <?php if (!$isLoggedIn): ?>
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h1 class="h4 mb-3"><i class="bi bi-shield-lock me-2"></i>Admin Login</h1>
                            <p class="text-muted">Use your admin account to continue.</p>
                            <?php if ($errorMessage !== ""): ?>
                                <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div>
                            <?php endif; ?>
                            <form method="POST">
                                <input type="hidden" name="admin_login" value="1" />
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" id="username" name="username" class="form-control" required />
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" id="password" name="password" class="form-control" required />
                                </div>
                                <button class="btn btn-primary w-100" type="submit">Login</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="admin-topbar mb-4">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <img src="assets/images/branding/admas-logo.png" alt="Admas University Logo" class="logo" />
                        <div>
                            <h1 class="h4 mb-1">Admas University Admin Dashboard</h1>
                            <p class="mb-0 text-white-50 small">Manage news, staff, events, about posts and admissions from one place.</p>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="index.html" class="btn btn-light btn-sm"><i class="bi bi-globe2 me-1"></i>Website</a>
                        <a href="admin.php?logout=1" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
                    </div>
                </div>
            </div>

            <?php if ($flashMessage !== ""): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($flashMessage); ?></div>
            <?php endif; ?>
            <?php if ($errorMessage !== ""): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div>
            <?php endif; ?>

            <div class="row g-3 mb-4">
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="#panel-students" class="card border-0 shadow-sm h-100 text-decoration-none text-reset d-block dashboard-stat-link"><div class="card-body text-center py-3">
                        <i class="bi bi-mortarboard-fill text-primary fs-4"></i>
                        <div class="fw-bold fs-5"><?php echo (int) $dashboardStats["students"]; ?></div>
                        <div class="small text-muted">Students</div>
                    </div></a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="#panel-admissions" class="card border-0 shadow-sm h-100 text-decoration-none text-reset d-block dashboard-stat-link"><div class="card-body text-center py-3">
                        <i class="bi bi-journal-check text-warning fs-4"></i>
                        <div class="fw-bold fs-5"><?php echo (int) $dashboardStats["pending_admissions"]; ?></div>
                        <div class="small text-muted">Pending Admissions</div>
                    </div></a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="#panel-staff" class="card border-0 shadow-sm h-100 text-decoration-none text-reset d-block dashboard-stat-link"><div class="card-body text-center py-3">
                        <i class="bi bi-people-fill text-info fs-4"></i>
                        <div class="fw-bold fs-5"><?php echo (int) $dashboardStats["staff"]; ?></div>
                        <div class="small text-muted">Staff</div>
                    </div></a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="#panel-news" class="card border-0 shadow-sm h-100 text-decoration-none text-reset d-block dashboard-stat-link"><div class="card-body text-center py-3">
                        <i class="bi bi-megaphone-fill text-success fs-4"></i>
                        <div class="fw-bold fs-5"><?php echo (int) $dashboardStats["news"]; ?></div>
                        <div class="small text-muted">Published News</div>
                    </div></a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="#panel-departments" class="card border-0 shadow-sm h-100 text-decoration-none text-reset d-block dashboard-stat-link"><div class="card-body text-center py-3">
                        <i class="bi bi-building-fill text-primary fs-4"></i>
                        <div class="fw-bold fs-5"><?php echo (int) $dashboardStats["departments"]; ?></div>
                        <div class="small text-muted">Faculty</div>
                    </div></a>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="#panel-messages" class="card border-0 shadow-sm h-100 text-decoration-none text-reset d-block dashboard-stat-link"><div class="card-body text-center py-3">
                        <i class="bi bi-envelope-fill text-danger fs-4"></i>
                        <div class="fw-bold fs-5"><?php echo (int) $dashboardStats["messages"]; ?></div>
                        <div class="small text-muted">Contact Messages</div>
                    </div></a>
                </div>
            </div>

            <div class="admin-layout">
                <aside class="admin-sidebar">
                    <nav class="admin-nav">
                        <div class="logo-row">
                            <img src="assets/images/branding/admas-logo.png" alt="Admas University" />
                            <div class="title">
                                <strong>Admin Panel</strong>
                                <small>Admas University</small>
                            </div>
                        </div>
                        <a href="#panel-home"><i class="bi bi-house-gear"></i> Home Settings</a>
                        <a href="#panel-news"><i class="bi bi-megaphone"></i> News</a>
                        <a href="#panel-departments"><i class="bi bi-building"></i> Faculty</a>
                        <a href="#panel-courses"><i class="bi bi-journal-bookmark"></i> Programs</a>
                        <a href="#panel-gallery"><i class="bi bi-images"></i> Gallery</a>
                        <a href="#panel-faq"><i class="bi bi-question-circle"></i> FAQ</a>
                        <a href="#panel-downloads"><i class="bi bi-cloud-download"></i> Downloads</a>
                        <a href="#panel-staff"><i class="bi bi-people"></i> Teachers/Staff</a>
                        <a href="#panel-about"><i class="bi bi-info-circle"></i> About</a>
                        <a href="#panel-events"><i class="bi bi-calendar-event"></i> Events</a>
                        <a href="#panel-testimonials"><i class="bi bi-chat-quote"></i> Senior Students</a>
                        <a href="#panel-admissions"><i class="bi bi-journal-check"></i> Admissions</a>
                        <a href="#panel-students"><i class="bi bi-mortarboard"></i> Student Records</a>
                        <a href="#panel-messages"><i class="bi bi-envelope"></i> Messages</a>
                    </nav>
                </aside>

                <div>
            <div id="panel-home" class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h5 mb-3"><i class="bi bi-house-gear-fill me-2 text-primary"></i>Home / About Settings (Text + Local Images)</h2>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="save_home_settings" value="1" />
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="hero_title">Hero Title</label>
                                <input class="form-control" id="hero_title" name="hero_title" type="text" value="<?php echo htmlspecialchars($homeSettings["hero_title"] ?? ""); ?>" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="hero_button_text">Hero Button Text</label>
                                <input class="form-control" id="hero_button_text" name="hero_button_text" type="text" value="<?php echo htmlspecialchars($homeSettings["hero_button_text"] ?? "Learn More"); ?>" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="hero_button_link">Hero Button Link</label>
                                <input class="form-control" id="hero_button_link" name="hero_button_link" type="text" placeholder="#faculty" value="<?php echo htmlspecialchars($homeSettings["hero_button_link"] ?? "#faculty"); ?>" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="hero_image">Hero Background Image (local)</label>
                                <input class="form-control" id="hero_image" name="hero_image" type="file" accept=".jpg,.jpeg,.png,.webp,.gif" />
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="hero_subtitle">Hero Subtitle</label>
                                <textarea class="form-control" id="hero_subtitle" name="hero_subtitle" rows="2"><?php echo htmlspecialchars($homeSettings["hero_subtitle"] ?? ""); ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="about_title_main">About Title</label>
                                <input class="form-control" id="about_title_main" name="about_title_main" type="text" value="<?php echo htmlspecialchars($homeSettings["about_title"] ?? "Welcome to our campus"); ?>" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="about_video_url_main">About Video URL</label>
                                <input class="form-control" id="about_video_url_main" name="about_video_url_main" type="url" value="<?php echo htmlspecialchars($homeSettings["about_video_url"] ?? ""); ?>" />
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="about_body_main">About Description</label>
                                <textarea class="form-control" id="about_body_main" name="about_body_main" rows="3"><?php echo htmlspecialchars($homeSettings["about_body"] ?? ""); ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="leader_name">Leader Name</label>
                                <input class="form-control" id="leader_name" name="leader_name" type="text" value="<?php echo htmlspecialchars($homeSettings["leader_name"] ?? "Abdinur Mohamed Aadan"); ?>" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="leader_title">Leader Title</label>
                                <input class="form-control" id="leader_title" name="leader_title" type="text" value="<?php echo htmlspecialchars($homeSettings["leader_title"] ?? "Madaxweynaha Guud ee Jaamacadda"); ?>" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="leader_image">Leader Image (local)</label>
                                <input class="form-control" id="leader_image" name="leader_image" type="file" accept=".jpg,.jpeg,.png,.webp,.gif" />
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="leader_bio">Leader Bio</label>
                                <textarea class="form-control" id="leader_bio" name="leader_bio" rows="3"><?php echo htmlspecialchars($homeSettings["leader_bio"] ?? ""); ?></textarea>
                            </div>
                            <div class="col-12"><hr /><h3 class="h6 text-muted mb-2">Contact & Footer (shown site-wide)</h3></div>
                            <div class="col-md-6">
                                <label class="form-label" for="contact_address">Address</label>
                                <input class="form-control" id="contact_address" name="contact_address" type="text" value="<?php echo htmlspecialchars($homeSettings["contact_address"] ?? "Garowe, Puntland, Somalia"); ?>" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="contact_email">Email</label>
                                <input class="form-control" id="contact_email" name="contact_email" type="text" value="<?php echo htmlspecialchars($homeSettings["contact_email"] ?? "info@admasuniversity.edu.so"); ?>" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="contact_phone">Phone</label>
                                <input class="form-control" id="contact_phone" name="contact_phone" type="text" value="<?php echo htmlspecialchars($homeSettings["contact_phone"] ?? "+252 90 739 4611"); ?>" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="social_facebook">Facebook URL</label>
                                <input class="form-control" id="social_facebook" name="social_facebook" type="url" value="<?php echo htmlspecialchars($homeSettings["social_facebook"] ?? "https://www.facebook.com/admaspuntland"); ?>" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="social_twitter">Twitter / X URL</label>
                                <input class="form-control" id="social_twitter" name="social_twitter" type="url" value="<?php echo htmlspecialchars($homeSettings["social_twitter"] ?? ""); ?>" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="social_instagram">Instagram URL</label>
                                <input class="form-control" id="social_instagram" name="social_instagram" type="url" value="<?php echo htmlspecialchars($homeSettings["social_instagram"] ?? ""); ?>" />
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="footer_about_text">Footer About Text</label>
                                <textarea class="form-control" id="footer_about_text" name="footer_about_text" rows="2"><?php echo htmlspecialchars($homeSettings["footer_about_text"] ?? "A modern, trusted and professional university committed to academic excellence, based in Garowe, the capital of Puntland State, Somalia."); ?></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="footer_copyright_text">Copyright Text</label>
                                <input class="form-control" id="footer_copyright_text" name="footer_copyright_text" type="text" value="<?php echo htmlspecialchars($homeSettings["footer_copyright_text"] ?? "© 2026 Admas University. All rights reserved."); ?>" />
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Save Home/About Settings</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div id="panel-news" class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h5 mb-3"><i class="bi bi-megaphone-fill me-2 text-primary"></i>Add News & Announcements</h2>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="create_news" value="1" />
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="title">Title</label>
                                <input class="form-control" id="title" name="title" type="text" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="image">Image (optional)</label>
                                <input class="form-control" id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,.gif" />
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="body">Content</label>
                                <textarea class="form-control" id="body" name="body" rows="4" required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Publish News</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div id="panel-departments" class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h5 mb-3"><i class="bi bi-building-fill me-2 text-primary"></i>Faculty (Add / Edit / Delete)</h2>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="create_department" value="1" />
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Faculty Name</label>
                                <input class="form-control" name="dept_name" type="text" required />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Icon Class (optional)</label>
                                <input class="form-control" name="dept_icon_class" type="text" placeholder="bi bi-building" />
                                <div class="form-text">Use Bootstrap Icons class like: <code>bi bi-building</code></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Faculty Image (optional)</label>
                                <input class="form-control" name="dept_image" type="file" accept=".jpg,.jpeg,.png,.webp,.gif" />
                            </div>
                            <div class="col-12">
                                <label class="form-label">Faculties (one per line)</label>
                                <textarea class="form-control" name="dept_faculties" rows="3" placeholder="Example:
Faculty of Business
Faculty of Computer Science
Faculty of Health Sciences"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Add Faculty</button>
                            </div>
                        </div>
                    </form>
                    <hr />
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Icon</th>
                                    <th>Name</th>
                                    <th>Faculties</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($departmentItems) === 0): ?>
                                    <tr><td colspan="7" class="text-center text-muted">No faculty yet.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($departmentItems as $d): ?>
                                        <tr>
                                            <td><?php echo (int) $d["id"]; ?></td>
                                            <td>
                                                <?php if (!empty($d["image_path"])): ?>
                                                    <img src="<?php echo htmlspecialchars($d["image_path"]); ?>" alt="Faculty image" style="width:80px;height:55px;object-fit:cover;border-radius:6px;" />
                                                <?php else: ?>
                                                    <span class="text-muted">No image</span>
                                                <?php endif; ?>
                                                <?php if ($editingDepartmentId === (int) $d["id"]): ?>
                                                    <input type="file" name="dept_image" form="editDeptForm<?php echo (int) $d["id"]; ?>" class="form-control form-control-sm mt-2" accept=".jpg,.jpeg,.png,.webp,.gif" />
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($editingDepartmentId === (int) $d["id"]): ?>
                                                    <form id="editDeptForm<?php echo (int) $d["id"]; ?>" method="POST" enctype="multipart/form-data" class="d-grid gap-2">
                                                        <input type="hidden" name="save_edit_department" value="1" />
                                                        <input type="hidden" name="dept_id" value="<?php echo (int) $d["id"]; ?>" />
                                                        <input type="text" name="dept_icon_class" class="form-control form-control-sm" value="<?php echo htmlspecialchars($d["icon_class"] ?? ""); ?>" placeholder="bi bi-building" />
                                                <?php else: ?>
                                                    <?php echo htmlspecialchars($d["icon_class"] ?? ""); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($editingDepartmentId === (int) $d["id"]): ?>
                                                    <input type="text" name="dept_name" form="editDeptForm<?php echo (int) $d["id"]; ?>" class="form-control form-control-sm" value="<?php echo htmlspecialchars($d["name"] ?? ""); ?>" required />
                                                <?php else: ?>
                                                    <?php echo htmlspecialchars($d["name"] ?? ""); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td style="min-width: 260px;">
                                                <?php if ($editingDepartmentId === (int) $d["id"]): ?>
                                                    <textarea name="dept_faculties" form="editDeptForm<?php echo (int) $d["id"]; ?>" rows="3" class="form-control form-control-sm"><?php echo htmlspecialchars($d["faculties_text"] ?? ""); ?></textarea>
                                                <?php else: ?>
                                                    <?php echo nl2br(htmlspecialchars($d["faculties_text"] ?? "")); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($d["created_at"]); ?></td>
                                            <td class="d-flex gap-2">
                                                <?php if ($editingDepartmentId === (int) $d["id"]): ?>
                                                    <button type="submit" form="editDeptForm<?php echo (int) $d["id"]; ?>" class="btn btn-success btn-sm">Save</button>
                                                    </form>
                                                <?php else: ?>
                                                    <form method="POST">
                                                        <input type="hidden" name="start_edit_department" value="1" />
                                                        <input type="hidden" name="dept_id" value="<?php echo (int) $d["id"]; ?>" />
                                                        <button type="submit" class="btn btn-warning btn-sm">Edit</button>
                                                    </form>
                                                <?php endif; ?>
                                                <form method="POST" onsubmit="return confirm('Delete this faculty?');">
                                                    <input type="hidden" name="delete_department" value="1" />
                                                    <input type="hidden" name="dept_id" value="<?php echo (int) $d["id"]; ?>" />
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="panel-courses" class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h5 mb-3"><i class="bi bi-journal-bookmark-fill me-2 text-primary"></i>Programs (Add / Edit / Delete)</h2>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="create_course" value="1" />
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Program Title</label>
                                <input class="form-control" name="course_title" type="text" required />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Icon Class (optional)</label>
                                <input class="form-control" name="course_icon_class" type="text" placeholder="bi bi-mortarboard" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Program Image (optional)</label>
                                <input class="form-control" name="course_image" type="file" accept=".jpg,.jpeg,.png,.webp,.gif" />
                            </div>
                            <div class="col-12">
                                <label class="form-label">Short Description</label>
                                <input class="form-control" name="course_short" type="text" placeholder="One-line summary shown on the program card" />
                            </div>
                            <div class="col-12">
                                <label class="form-label">Detail / Overview (shown on the program page)</label>
                                <textarea class="form-control" name="course_detail" rows="3"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Add Program</button>
                            </div>
                        </div>
                    </form>
                    <hr />
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Icon</th>
                                    <th>Title</th>
                                    <th>Short Description</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($courseItems) === 0): ?>
                                    <tr><td colspan="7" class="text-center text-muted">No programs yet.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($courseItems as $c): ?>
                                        <tr>
                                            <td><?php echo (int) $c["id"]; ?></td>
                                            <td>
                                                <?php if (!empty($c["image_path"])): ?>
                                                    <img src="<?php echo htmlspecialchars($c["image_path"]); ?>" alt="Program image" style="width:80px;height:55px;object-fit:cover;border-radius:6px;" />
                                                <?php else: ?>
                                                    <span class="text-muted">No image</span>
                                                <?php endif; ?>
                                                <?php if ($editingCourseId === (int) $c["id"]): ?>
                                                    <input type="file" name="course_image" form="editCourseForm<?php echo (int) $c["id"]; ?>" class="form-control form-control-sm mt-2" accept=".jpg,.jpeg,.png,.webp,.gif" />
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($editingCourseId === (int) $c["id"]): ?>
                                                    <form id="editCourseForm<?php echo (int) $c["id"]; ?>" method="POST" enctype="multipart/form-data" class="d-grid gap-2">
                                                        <input type="hidden" name="save_edit_course" value="1" />
                                                        <input type="hidden" name="course_id" value="<?php echo (int) $c["id"]; ?>" />
                                                        <input type="text" name="course_icon_class" class="form-control form-control-sm" value="<?php echo htmlspecialchars($c["icon_class"] ?? ""); ?>" placeholder="bi bi-mortarboard" />
                                                <?php else: ?>
                                                    <?php echo htmlspecialchars($c["icon_class"] ?? ""); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($editingCourseId === (int) $c["id"]): ?>
                                                    <input type="text" name="course_title" form="editCourseForm<?php echo (int) $c["id"]; ?>" class="form-control form-control-sm" value="<?php echo htmlspecialchars($c["title"] ?? ""); ?>" required />
                                                <?php else: ?>
                                                    <?php echo htmlspecialchars($c["title"] ?? ""); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td style="min-width: 220px;">
                                                <?php if ($editingCourseId === (int) $c["id"]): ?>
                                                    <textarea name="course_short" form="editCourseForm<?php echo (int) $c["id"]; ?>" rows="2" class="form-control form-control-sm"><?php echo htmlspecialchars($c["short_description"] ?? ""); ?></textarea>
                                                    <textarea name="course_detail" form="editCourseForm<?php echo (int) $c["id"]; ?>" rows="3" class="form-control form-control-sm mt-1" placeholder="Detail / overview"><?php echo htmlspecialchars($c["detail_text"] ?? ""); ?></textarea>
                                                <?php else: ?>
                                                    <?php echo htmlspecialchars($c["short_description"] ?? ""); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($c["created_at"]); ?></td>
                                            <td class="d-flex gap-2">
                                                <?php if ($editingCourseId === (int) $c["id"]): ?>
                                                    <button type="submit" form="editCourseForm<?php echo (int) $c["id"]; ?>" class="btn btn-success btn-sm">Save</button>
                                                    </form>
                                                <?php else: ?>
                                                    <form method="POST">
                                                        <input type="hidden" name="start_edit_course" value="1" />
                                                        <input type="hidden" name="course_id" value="<?php echo (int) $c["id"]; ?>" />
                                                        <button type="submit" class="btn btn-warning btn-sm">Edit</button>
                                                    </form>
                                                <?php endif; ?>
                                                <form method="POST" onsubmit="return confirm('Delete this program?');">
                                                    <input type="hidden" name="delete_course" value="1" />
                                                    <input type="hidden" name="course_id" value="<?php echo (int) $c["id"]; ?>" />
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="panel-gallery" class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h5 mb-3"><i class="bi bi-images me-2 text-primary"></i>Gallery (Add / Delete)</h2>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="create_gallery_image" value="1" />
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Photo</label>
                                <input class="form-control" name="gallery_image" type="file" accept=".jpg,.jpeg,.png,.webp,.gif" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Caption (optional)</label>
                                <input class="form-control" name="gallery_caption" type="text" placeholder="Graduation ceremony 2026" />
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Add Photo</button>
                            </div>
                        </div>
                    </form>
                    <hr />
                    <div class="row g-3">
                        <?php if (count($galleryItems) === 0): ?>
                            <div class="col-12 text-center text-muted">No photos yet.</div>
                        <?php else: ?>
                            <?php foreach ($galleryItems as $g): ?>
                                <div class="col-6 col-md-3 col-lg-2">
                                    <div class="card border-0 shadow-sm h-100">
                                        <img src="<?php echo htmlspecialchars($g["image_path"]); ?>" alt="<?php echo htmlspecialchars($g["caption"] ?? "Gallery photo"); ?>" style="width:100%;height:110px;object-fit:cover;border-radius:6px 6px 0 0;" />
                                        <div class="card-body p-2">
                                            <p class="small text-muted mb-2" style="min-height: 2.4em;"><?php echo htmlspecialchars($g["caption"] ?? ""); ?></p>
                                            <form method="POST" onsubmit="return confirm('Delete this photo?');">
                                                <input type="hidden" name="delete_gallery_image" value="1" />
                                                <input type="hidden" name="gallery_id" value="<?php echo (int) $g["id"]; ?>" />
                                                <button type="submit" class="btn btn-danger btn-sm w-100">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div id="panel-faq" class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h5 mb-3"><i class="bi bi-question-circle-fill me-2 text-primary"></i>FAQ (Add / Edit / Delete)</h2>
                    <form method="POST">
                        <input type="hidden" name="create_faq" value="1" />
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Question</label>
                                <input class="form-control" name="faq_question" type="text" required />
                            </div>
                            <div class="col-12">
                                <label class="form-label">Answer</label>
                                <textarea class="form-control" name="faq_answer" rows="3" required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Add FAQ</button>
                            </div>
                        </div>
                    </form>
                    <hr />
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Question</th>
                                    <th>Answer</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($faqItems) === 0): ?>
                                    <tr><td colspan="4" class="text-center text-muted">No FAQs yet.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($faqItems as $f): ?>
                                        <tr>
                                            <td><?php echo (int) $f["id"]; ?></td>
                                            <td style="min-width: 200px;">
                                                <?php if ($editingFaqId === (int) $f["id"]): ?>
                                                    <form id="editFaqForm<?php echo (int) $f["id"]; ?>" method="POST" class="d-grid gap-2">
                                                        <input type="hidden" name="save_edit_faq" value="1" />
                                                        <input type="hidden" name="faq_id" value="<?php echo (int) $f["id"]; ?>" />
                                                        <input type="text" name="faq_question" class="form-control form-control-sm" value="<?php echo htmlspecialchars($f["question"] ?? ""); ?>" required />
                                                <?php else: ?>
                                                    <?php echo htmlspecialchars($f["question"] ?? ""); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td style="min-width: 260px;">
                                                <?php if ($editingFaqId === (int) $f["id"]): ?>
                                                        <textarea name="faq_answer" form="editFaqForm<?php echo (int) $f["id"]; ?>" rows="3" class="form-control form-control-sm" required><?php echo htmlspecialchars($f["answer"] ?? ""); ?></textarea>
                                                <?php else: ?>
                                                    <?php echo htmlspecialchars($f["answer"] ?? ""); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td class="d-flex gap-2">
                                                <?php if ($editingFaqId === (int) $f["id"]): ?>
                                                    <button type="submit" form="editFaqForm<?php echo (int) $f["id"]; ?>" class="btn btn-success btn-sm">Save</button>
                                                    </form>
                                                <?php else: ?>
                                                    <form method="POST">
                                                        <input type="hidden" name="start_edit_faq" value="1" />
                                                        <input type="hidden" name="faq_id" value="<?php echo (int) $f["id"]; ?>" />
                                                        <button type="submit" class="btn btn-warning btn-sm">Edit</button>
                                                    </form>
                                                <?php endif; ?>
                                                <form method="POST" onsubmit="return confirm('Delete this FAQ?');">
                                                    <input type="hidden" name="delete_faq" value="1" />
                                                    <input type="hidden" name="faq_id" value="<?php echo (int) $f["id"]; ?>" />
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="panel-downloads" class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h5 mb-3"><i class="bi bi-cloud-download-fill me-2 text-primary"></i>Downloads (Add / Delete)</h2>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="create_download" value="1" />
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Document Title</label>
                                <input class="form-control" name="download_title" type="text" placeholder="Application Form" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">File</label>
                                <input class="form-control" name="download_file" type="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx" required />
                                <div class="form-text">Allowed: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX</div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Add Document</button>
                            </div>
                        </div>
                    </form>
                    <hr />
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($downloadItems) === 0): ?>
                                    <tr><td colspan="5" class="text-center text-muted">No documents yet.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($downloadItems as $dl): ?>
                                        <tr>
                                            <td><?php echo (int) $dl["id"]; ?></td>
                                            <td><?php echo htmlspecialchars($dl["title"]); ?></td>
                                            <td><span class="badge bg-secondary text-uppercase"><?php echo htmlspecialchars($dl["file_ext"] ?? ""); ?></span></td>
                                            <td><?php echo htmlspecialchars($dl["created_at"]); ?></td>
                                            <td class="d-flex gap-2">
                                                <a href="<?php echo htmlspecialchars($dl["file_path"]); ?>" class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener">View</a>
                                                <form method="POST" onsubmit="return confirm('Delete this document?');">
                                                    <input type="hidden" name="delete_download" value="1" />
                                                    <input type="hidden" name="download_id" value="<?php echo (int) $dl["id"]; ?>" />
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h5 mb-3"><i class="bi bi-pencil-square me-2 text-primary"></i>Published News (Edit / Delete)</h2>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Image</th>
                                    <th>Content</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($newsItems) === 0): ?>
                                    <tr><td colspan="6" class="text-center text-muted">No news items yet.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($newsItems as $item): ?>
                                        <tr>
                                            <td><?php echo (int) $item["id"]; ?></td>
                                            <td>
                                                <?php if ($editingNewsId === (int) $item["id"]): ?>
                                                    <form method="POST" enctype="multipart/form-data" class="d-grid gap-2">
                                                        <input type="hidden" name="save_edit_news" value="1" />
                                                        <input type="hidden" name="news_id" value="<?php echo (int) $item["id"]; ?>" />
                                                        <input type="text" name="title" class="form-control form-control-sm" value="<?php echo htmlspecialchars($item["title"]); ?>" required />
                                                <?php else: ?>
                                                    <?php echo htmlspecialchars($item["title"]); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($item["image_path"])): ?>
                                                    <img src="<?php echo htmlspecialchars($item["image_path"]); ?>" alt="News image" style="width:80px;height:55px;object-fit:cover;border-radius:6px;" />
                                                <?php else: ?>
                                                    <span class="text-muted">No image</span>
                                                <?php endif; ?>
                                                <?php if ($editingNewsId === (int) $item["id"]): ?>
                                                    <input type="file" name="image" class="form-control form-control-sm mt-2" accept=".jpg,.jpeg,.png,.webp,.gif" />
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($editingNewsId === (int) $item["id"]): ?>
                                                    <textarea name="body" rows="3" class="form-control form-control-sm" required><?php echo htmlspecialchars($item["body"]); ?></textarea>
                                                <?php else: ?>
                                                    <?php echo htmlspecialchars($item["body"]); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($item["created_at"]); ?></td>
                                            <td class="d-flex gap-2">
                                                <?php if ($editingNewsId === (int) $item["id"]): ?>
                                                        <button type="submit" class="btn btn-success btn-sm">Save</button>
                                                    </form>
                                                <?php else: ?>
                                                    <form method="POST">
                                                        <input type="hidden" name="start_edit_news" value="1" />
                                                        <input type="hidden" name="news_id" value="<?php echo (int) $item["id"]; ?>" />
                                                        <button type="submit" class="btn btn-warning btn-sm">Edit</button>
                                                    </form>
                                                <?php endif; ?>
                                                <form method="POST" onsubmit="return confirm('Delete this news item?');">
                                                    <input type="hidden" name="delete_news" value="1" />
                                                    <input type="hidden" name="news_id" value="<?php echo (int) $item["id"]; ?>" />
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="panel-staff" class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h5 mb-3"><i class="bi bi-person-plus-fill me-2 text-primary"></i>Add Teachers / Staff</h2>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="create_staff" value="1" />
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label" for="full_name">Full Name</label>
                                <input class="form-control" id="full_name" name="full_name" type="text" required />
                            </div>
                            <div class="col-md-5">
                                <label class="form-label" for="specialization">Specialization / Role</label>
                                <input class="form-control" id="specialization" name="specialization" type="text" required />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="staff_image">Photo</label>
                                <input class="form-control" id="staff_image" name="staff_image" type="file" accept=".jpg,.jpeg,.png,.webp,.gif" />
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Add Staff Member</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div id="panel-about" class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h5 mb-3"><i class="bi bi-info-circle-fill me-2 text-primary"></i>About Page (Post Text / Images / Videos)</h2>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="create_about" value="1" />
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="about_title">Title</label>
                                <input class="form-control" id="about_title" name="about_title" type="text" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="about_video_url">Video URL (optional)</label>
                                <input class="form-control" id="about_video_url" name="about_video_url" type="url" placeholder="https://..." />
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="about_body">Content</label>
                                <textarea class="form-control" id="about_body" name="about_body" rows="4" required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="about_image">Image (optional)</label>
                                <input class="form-control" id="about_image" name="about_image" type="file" accept=".jpg,.jpeg,.png,.webp,.gif" />
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Publish About Post</button>
                            </div>
                        </div>
                    </form>
                    <hr />
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Image</th>
                                    <th>Video</th>
                                    <th>Content</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($aboutItems) === 0): ?>
                                    <tr><td colspan="7" class="text-center text-muted">No about posts yet.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($aboutItems as $about): ?>
                                        <tr>
                                            <td><?php echo (int) $about["id"]; ?></td>
                                            <td><?php echo htmlspecialchars($about["title"]); ?></td>
                                            <td>
                                                <?php if (!empty($about["image_path"])): ?>
                                                    <img src="<?php echo htmlspecialchars($about["image_path"]); ?>" alt="About image" style="width:80px;height:55px;object-fit:cover;border-radius:6px;" />
                                                <?php else: ?>
                                                    <span class="text-muted">No image</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($about["video_url"])): ?>
                                                    <a href="<?php echo htmlspecialchars($about["video_url"]); ?>" target="_blank" rel="noopener">Open</a>
                                                <?php else: ?>
                                                    <span class="text-muted">No video</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($about["body"]); ?></td>
                                            <td><?php echo htmlspecialchars($about["created_at"]); ?></td>
                                            <td>
                                                <form method="POST" onsubmit="return confirm('Delete this about post?');">
                                                    <input type="hidden" name="delete_about" value="1" />
                                                    <input type="hidden" name="about_id" value="<?php echo (int) $about["id"]; ?>" />
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="panel-events" class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h5 mb-3"><i class="bi bi-calendar-event-fill me-2 text-primary"></i>Events (Post Updates)</h2>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="create_event" value="1" />
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="event_title">Title</label>
                                <input class="form-control" id="event_title" name="event_title" type="text" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="event_video_url">Video URL (optional)</label>
                                <input class="form-control" id="event_video_url" name="event_video_url" type="url" placeholder="https://..." />
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="event_body">Content</label>
                                <textarea class="form-control" id="event_body" name="event_body" rows="4" required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="event_image">Image (optional)</label>
                                <input class="form-control" id="event_image" name="event_image" type="file" accept=".jpg,.jpeg,.png,.webp,.gif" />
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Publish Event Post</button>
                            </div>
                        </div>
                    </form>
                    <hr />
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Image</th>
                                    <th>Video</th>
                                    <th>Content</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($eventItems) === 0): ?>
                                    <tr><td colspan="7" class="text-center text-muted">No event posts yet.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($eventItems as $event): ?>
                                        <tr>
                                            <td><?php echo (int) $event["id"]; ?></td>
                                            <td><?php echo htmlspecialchars($event["title"]); ?></td>
                                            <td>
                                                <?php if (!empty($event["image_path"])): ?>
                                                    <img src="<?php echo htmlspecialchars($event["image_path"]); ?>" alt="Event image" style="width:80px;height:55px;object-fit:cover;border-radius:6px;" />
                                                <?php else: ?>
                                                    <span class="text-muted">No image</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (!empty($event["video_url"])): ?>
                                                    <a href="<?php echo htmlspecialchars($event["video_url"]); ?>" target="_blank" rel="noopener">Open</a>
                                                <?php else: ?>
                                                    <span class="text-muted">No video</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($event["body"]); ?></td>
                                            <td><?php echo htmlspecialchars($event["created_at"]); ?></td>
                                            <td>
                                                <form method="POST" onsubmit="return confirm('Delete this event post?');">
                                                    <input type="hidden" name="delete_event" value="1" />
                                                    <input type="hidden" name="event_id" value="<?php echo (int) $event["id"]; ?>" />
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h5 mb-3"><i class="bi bi-people-fill me-2 text-primary"></i>Staff Directory (Edit / Delete)</h2>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Photo</th>
                                    <th>Name</th>
                                    <th>Specialization</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($staffItems) === 0): ?>
                                    <tr><td colspan="6" class="text-center text-muted">No staff members yet.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($staffItems as $staff): ?>
                                        <tr>
                                            <td><?php echo (int) $staff["id"]; ?></td>
                                            <td>
                                                <?php if (!empty($staff["image_path"])): ?>
                                                    <img src="<?php echo htmlspecialchars($staff["image_path"]); ?>" alt="Staff photo" style="width:80px;height:55px;object-fit:cover;border-radius:6px;" />
                                                <?php else: ?>
                                                    <span class="text-muted">No photo</span>
                                                <?php endif; ?>
                                                <?php if ($editingStaffId === (int) $staff["id"]): ?>
                                                    <input type="file" name="staff_image" form="editStaffForm<?php echo (int) $staff["id"]; ?>" class="form-control form-control-sm mt-2" accept=".jpg,.jpeg,.png,.webp,.gif" />
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($editingStaffId === (int) $staff["id"]): ?>
                                                    <form id="editStaffForm<?php echo (int) $staff["id"]; ?>" method="POST" enctype="multipart/form-data" class="d-grid gap-2">
                                                        <input type="hidden" name="save_edit_staff" value="1" />
                                                        <input type="hidden" name="staff_id" value="<?php echo (int) $staff["id"]; ?>" />
                                                        <input type="text" name="full_name" class="form-control form-control-sm" value="<?php echo htmlspecialchars($staff["full_name"]); ?>" required />
                                                <?php else: ?>
                                                    <?php echo htmlspecialchars($staff["full_name"]); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($editingStaffId === (int) $staff["id"]): ?>
                                                    <input type="text" name="specialization" class="form-control form-control-sm" value="<?php echo htmlspecialchars($staff["specialization"]); ?>" form="editStaffForm<?php echo (int) $staff["id"]; ?>" required />
                                                <?php else: ?>
                                                    <?php echo htmlspecialchars($staff["specialization"]); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($staff["created_at"]); ?></td>
                                            <td class="d-flex gap-2">
                                                <?php if ($editingStaffId === (int) $staff["id"]): ?>
                                                    <button type="submit" form="editStaffForm<?php echo (int) $staff["id"]; ?>" class="btn btn-success btn-sm">Save</button>
                                                    </form>
                                                <?php else: ?>
                                                    <form method="POST">
                                                        <input type="hidden" name="start_edit_staff" value="1" />
                                                        <input type="hidden" name="staff_id" value="<?php echo (int) $staff["id"]; ?>" />
                                                        <button type="submit" class="btn btn-warning btn-sm">Edit</button>
                                                    </form>
                                                <?php endif; ?>
                                                <form method="POST" onsubmit="return confirm('Delete this staff member?');">
                                                    <input type="hidden" name="delete_staff" value="1" />
                                                    <input type="hidden" name="staff_id" value="<?php echo (int) $staff["id"]; ?>" />
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="panel-testimonials" class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h5 mb-3"><i class="bi bi-chat-quote-fill me-2 text-primary"></i>Senior Students / Testimonials</h2>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="create_testimonial" value="1" />
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Student Name</label>
                                <input class="form-control" name="student_name" type="text" required />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Rank Text</label>
                                <input class="form-control" name="rank_text" type="text" placeholder="Senior Student - Computer Science" />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Photo</label>
                                <input class="form-control" name="testimonial_image" type="file" accept=".jpg,.jpeg,.png,.webp,.gif" />
                            </div>
                            <div class="col-12">
                                <label class="form-label">Testimonial</label>
                                <textarea class="form-control" name="testimonial_text" rows="3" required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Add Testimonial</button>
                            </div>
                        </div>
                    </form>
                    <hr />
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Photo</th>
                                    <th>Name</th>
                                    <th>Rank</th>
                                    <th>Testimonial</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($testimonialItems) === 0): ?>
                                    <tr><td colspan="7" class="text-center text-muted">No testimonials yet.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($testimonialItems as $t): ?>
                                        <tr>
                                            <td><?php echo (int) $t["id"]; ?></td>
                                            <td>
                                                <?php if (!empty($t["image_path"])): ?>
                                                    <img src="<?php echo htmlspecialchars($t["image_path"]); ?>" alt="Student photo" style="width:80px;height:55px;object-fit:cover;border-radius:6px;" />
                                                <?php else: ?>
                                                    <span class="text-muted">No image</span>
                                                <?php endif; ?>
                                                <?php if ($editingTestimonialId === (int) $t["id"]): ?>
                                                    <input type="file" name="testimonial_image" form="editTestimonialForm<?php echo (int) $t["id"]; ?>" class="form-control form-control-sm mt-2" accept=".jpg,.jpeg,.png,.webp,.gif" />
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($editingTestimonialId === (int) $t["id"]): ?>
                                                    <form id="editTestimonialForm<?php echo (int) $t["id"]; ?>" method="POST" enctype="multipart/form-data" class="d-grid gap-2">
                                                        <input type="hidden" name="save_edit_testimonial" value="1" />
                                                        <input type="hidden" name="testimonial_id" value="<?php echo (int) $t["id"]; ?>" />
                                                        <input type="text" name="student_name" class="form-control form-control-sm" value="<?php echo htmlspecialchars($t["student_name"]); ?>" required />
                                                <?php else: ?>
                                                    <?php echo htmlspecialchars($t["student_name"]); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($editingTestimonialId === (int) $t["id"]): ?>
                                                    <input type="text" name="rank_text" form="editTestimonialForm<?php echo (int) $t["id"]; ?>" class="form-control form-control-sm" value="<?php echo htmlspecialchars($t["rank_text"] ?? ""); ?>" />
                                                <?php else: ?>
                                                    <?php echo htmlspecialchars($t["rank_text"] ?? ""); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($editingTestimonialId === (int) $t["id"]): ?>
                                                    <textarea name="testimonial_text" form="editTestimonialForm<?php echo (int) $t["id"]; ?>" rows="3" class="form-control form-control-sm" required><?php echo htmlspecialchars($t["testimonial_text"]); ?></textarea>
                                                <?php else: ?>
                                                    <?php echo htmlspecialchars($t["testimonial_text"]); ?>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($t["created_at"]); ?></td>
                                            <td class="d-flex gap-2">
                                                <?php if ($editingTestimonialId === (int) $t["id"]): ?>
                                                    <button type="submit" form="editTestimonialForm<?php echo (int) $t["id"]; ?>" class="btn btn-success btn-sm">Save</button>
                                                    </form>
                                                <?php else: ?>
                                                    <form method="POST">
                                                        <input type="hidden" name="start_edit_testimonial" value="1" />
                                                        <input type="hidden" name="testimonial_id" value="<?php echo (int) $t["id"]; ?>" />
                                                        <button type="submit" class="btn btn-warning btn-sm">Edit</button>
                                                    </form>
                                                <?php endif; ?>
                                                <form method="POST" onsubmit="return confirm('Delete this testimonial?');">
                                                    <input type="hidden" name="delete_testimonial" value="1" />
                                                    <input type="hidden" name="testimonial_id" value="<?php echo (int) $t["id"]; ?>" />
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="panel-messages" class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h5 mb-3"><i class="bi bi-envelope-fill me-2 text-primary"></i>Contact Messages</h2>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Subject</th>
                                    <th>Message</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($messages) === 0): ?>
                                    <tr><td colspan="6" class="text-center text-muted">No messages found yet.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($messages as $message): ?>
                                        <tr>
                                            <td><?php echo (int) $message["id"]; ?></td>
                                            <td><?php echo htmlspecialchars($message["name"]); ?></td>
                                            <td><?php echo htmlspecialchars($message["email"]); ?></td>
                                            <td><?php echo htmlspecialchars($message["subject"]); ?></td>
                                            <td><?php echo htmlspecialchars($message["message"]); ?></td>
                                            <td><?php echo htmlspecialchars($message["created_at"]); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="panel-admissions" class="card border-0 shadow-sm mt-4">
                <div class="card-body">
                    <h2 class="h5 mb-3"><i class="bi bi-journal-check me-2 text-primary"></i>Admissions Applications (Track & Approve)</h2>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Program</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($admissionsItems) === 0): ?>
                                    <tr><td colspan="7" class="text-center text-muted">No admission applications yet.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($admissionsItems as $admission): ?>
                                        <tr>
                                            <td><?php echo (int) $admission["id"]; ?></td>
                                            <td><?php echo htmlspecialchars($admission["name"]); ?></td>
                                            <td><?php echo htmlspecialchars($admission["phone"]); ?></td>
                                            <td><?php echo htmlspecialchars($admission["program"]); ?></td>
                                            <td>
                                                <?php
                                                    $status = htmlspecialchars($admission["status"]);
                                                    $badgeClass = "secondary";
                                                    if ($status === "accepted") { $badgeClass = "success"; }
                                                    if ($status === "rejected") { $badgeClass = "danger"; }
                                                ?>
                                                <span class="badge text-bg-<?php echo $badgeClass; ?>"><?php echo ucfirst($status); ?></span>
                                            </td>
                                            <td><?php echo htmlspecialchars($admission["created_at"]); ?></td>
                                            <td>
                                                <form method="POST" class="d-flex gap-2">
                                                    <input type="hidden" name="update_admission_status" value="1" />
                                                    <input type="hidden" name="admission_id" value="<?php echo (int) $admission["id"]; ?>" />
                                                    <select name="status" class="form-select form-select-sm">
                                                        <option value="pending" <?php echo $admission["status"] === "pending" ? "selected" : ""; ?>>Pending</option>
                                                        <option value="accepted" <?php echo $admission["status"] === "accepted" ? "selected" : ""; ?>>Accepted</option>
                                                        <option value="rejected" <?php echo $admission["status"] === "rejected" ? "selected" : ""; ?>>Rejected</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-primary btn-sm">Save</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="panel-students" class="card border-0 shadow-sm mt-4">
                <div class="card-body">
                    <h2 class="h5 mb-3"><i class="bi bi-mortarboard-fill me-2 text-primary"></i>Student Records (Accounts, Grades, Attendance)</h2>

                    <div class="row g-3">
                        <div class="col-12 col-lg-6">
                            <div class="p-3 border rounded-3 bg-light">
                                <h3 class="h6 fw-bold mb-3">Create Student Account</h3>
                                <form method="POST">
                                    <input type="hidden" name="create_student" value="1" />
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <label class="form-label">Student ID</label>
                                            <input class="form-control" name="student_id" required />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Full Name</label>
                                            <input class="form-control" name="student_full_name" required />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Program</label>
                                            <input class="form-control" name="student_program" required />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Password</label>
                                            <input class="form-control" name="student_password" type="password" required />
                                        </div>
                                        <div class="col-12">
                                            <button class="btn btn-primary btn-sm" type="submit">Create Student</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="col-12 col-lg-6">
                            <div class="p-3 border rounded-3 bg-light">
                                <h3 class="h6 fw-bold mb-3">Add Grades (up to 5 courses)</h3>
                                <form method="POST">
                                    <input type="hidden" name="add_grades_batch" value="1" />
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <label class="form-label">Student ID</label>
                                            <input class="form-control" name="grade_student_id" required />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Semester</label>
                                            <input class="form-control" name="grade_semester" placeholder="Semester 1" required />
                                        </div>
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <div class="col-12"><hr class="my-2" /></div>
                                            <div class="col-md-6">
                                                <label class="form-label">Course <?php echo $i; ?></label>
                                                <input class="form-control" name="grade_course_<?php echo $i; ?>" <?php echo $i === 1 ? "required" : ""; ?> />
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Score <?php echo $i; ?></label>
                                                <input class="form-control" name="grade_score_<?php echo $i; ?>" type="number" step="0.01" />
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Grade <?php echo $i; ?></label>
                                                <input class="form-control" name="grade_value_<?php echo $i; ?>" placeholder="A" <?php echo $i === 1 ? "required" : ""; ?> />
                                            </div>
                                        <?php endfor; ?>
                                        <div class="col-12">
                                            <button class="btn btn-primary btn-sm" type="submit">Add Grades</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="col-12 col-lg-6">
                            <div class="p-3 border rounded-3 bg-light">
                                <h3 class="h6 fw-bold mb-3">Add Attendance (up to 5 courses)</h3>
                                <form method="POST">
                                    <input type="hidden" name="add_attendance_batch" value="1" />
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <label class="form-label">Student ID</label>
                                            <input class="form-control" name="att_student_id" required />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Semester</label>
                                            <input class="form-control" name="att_semester" placeholder="Semester 1" required />
                                        </div>
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <div class="col-12"><hr class="my-2" /></div>
                                            <div class="col-md-6">
                                                <label class="form-label">Course <?php echo $i; ?></label>
                                                <input class="form-control" name="att_course_<?php echo $i; ?>" <?php echo $i === 1 ? "required" : ""; ?> />
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Attended <?php echo $i; ?></label>
                                                <input class="form-control" name="att_attended_<?php echo $i; ?>" type="number" min="0" value="<?php echo $i === 1 ? "0" : ""; ?>" />
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Total <?php echo $i; ?></label>
                                                <input class="form-control" name="att_total_<?php echo $i; ?>" type="number" min="1" value="<?php echo $i === 1 ? "30" : ""; ?>" <?php echo $i === 1 ? "required" : ""; ?> />
                                            </div>
                                        <?php endfor; ?>
                                        <div class="col-12">
                                            <button class="btn btn-primary btn-sm" type="submit">Add Attendance</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="p-3 border rounded-3 bg-light">
                                <h3 class="h6 fw-bold mb-3">Recent Students</h3>
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Student ID</th>
                                                <th>Name</th>
                                                <th>Program</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (count($studentsList) === 0): ?>
                                                <tr><td colspan="4" class="text-center text-muted">No students yet.</td></tr>
                                            <?php else: ?>
                                                <?php foreach ($studentsList as $s): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($s["student_id"]); ?></td>
                                                        <td><?php echo htmlspecialchars($s["full_name"]); ?></td>
                                                        <td><?php echo htmlspecialchars($s["program"]); ?></td>
                                                        <td><?php echo htmlspecialchars($s["created_at"]); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-6">
                            <div class="p-3 border rounded-3 bg-light">
                                <h3 class="h6 fw-bold mb-3">Recent Grades</h3>
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Student</th>
                                                <th>Semester</th>
                                                <th>Course</th>
                                                <th class="text-end">Score</th>
                                                <th class="text-end">Grade</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (count($recentGrades) === 0): ?>
                                                <tr><td colspan="6" class="text-center text-muted">No grades yet.</td></tr>
                                            <?php else: ?>
                                                <?php foreach ($recentGrades as $g): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($g["student_id"]); ?></td>
                                                        <td><?php echo htmlspecialchars($g["semester"]); ?></td>
                                                        <td><?php echo htmlspecialchars($g["course"]); ?></td>
                                                        <td class="text-end"><?php echo $g["score"] !== null ? htmlspecialchars($g["score"]) : "-"; ?></td>
                                                        <td class="text-end fw-bold"><?php echo htmlspecialchars($g["grade"]); ?></td>
                                                        <td class="text-end">
                                                            <form method="POST" onsubmit="return confirm('Delete grade?');">
                                                                <input type="hidden" name="delete_grade" value="1" />
                                                                <input type="hidden" name="grade_id" value="<?php echo (int) $g["id"]; ?>" />
                                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-lg-6">
                            <div class="p-3 border rounded-3 bg-light">
                                <h3 class="h6 fw-bold mb-3">Recent Attendance</h3>
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Student</th>
                                                <th>Semester</th>
                                                <th>Course</th>
                                                <th class="text-end">Att</th>
                                                <th class="text-end">Total</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (count($recentAttendance) === 0): ?>
                                                <tr><td colspan="6" class="text-center text-muted">No attendance yet.</td></tr>
                                            <?php else: ?>
                                                <?php foreach ($recentAttendance as $a): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($a["student_id"]); ?></td>
                                                        <td><?php echo htmlspecialchars($a["semester"]); ?></td>
                                                        <td><?php echo htmlspecialchars($a["course"]); ?></td>
                                                        <td class="text-end"><?php echo (int) $a["attended"]; ?></td>
                                                        <td class="text-end"><?php echo (int) $a["total"]; ?></td>
                                                        <td class="text-end">
                                                            <form method="POST" onsubmit="return confirm('Delete attendance?');">
                                                                <input type="hidden" name="delete_attendance" value="1" />
                                                                <input type="hidden" name="attendance_id" value="<?php echo (int) $a["id"]; ?>" />
                                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

                </div>
            </div>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const navLinks = Array.from(document.querySelectorAll(".admin-nav a[href^='#panel-']"));
            const panels = Array.from(document.querySelectorAll("[id^='panel-']"));

            function applyTones() {
                panels.forEach((p, idx) => {
                    p.classList.remove("tone-a", "tone-b");
                    p.classList.add(idx % 2 === 0 ? "tone-a" : "tone-b");
                });
            }

            function setActive(hash) {
                const target = hash && hash.startsWith("#") ? hash.substring(1) : "";
                const targetId = target && document.getElementById(target) ? target : "panel-home";

                panels.forEach((p) => p.classList.toggle("active", p.id === targetId));
                navLinks.forEach((a) => a.classList.toggle("active", a.getAttribute("href") === "#" + targetId));
            }

            applyTones();
            setActive(window.location.hash || "#panel-home");
            window.addEventListener("hashchange", () => setActive(window.location.hash));
        })();
    </script>
</body>
</html>

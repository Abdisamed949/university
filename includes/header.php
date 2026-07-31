<?php
$pageTitle = $pageTitle ?? "Admas University";

$siteSettings = null;
if (isset($conn) && $conn instanceof mysqli) {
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
    $siteSettingsResult = $conn->query("SELECT * FROM home_settings ORDER BY id DESC LIMIT 1");
    $siteSettings = $siteSettingsResult ? $siteSettingsResult->fetch_assoc() : null;
}

$contactAddress = $siteSettings["contact_address"] ?? "Garowe, Puntland, Somalia";
$contactEmail = $siteSettings["contact_email"] ?? "info@admasuniversity.edu.so";
$contactPhone = $siteSettings["contact_phone"] ?? "+252 90 739 4611";
$socialFacebook = $siteSettings["social_facebook"] ?? "https://www.facebook.com/admaspuntland";
$socialTwitter = $siteSettings["social_twitter"] ?? "#";
$socialInstagram = $siteSettings["social_instagram"] ?? "#";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&family=Fraunces:opsz,wght@9..144,600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
    <div class="site-header-fixed">
        <div class="top-infobar">
            <div class="container">
                <div class="infobar-left">
                    <span class="infobar-item"><i class="bi bi-geo-alt-fill"></i> <?php echo htmlspecialchars($contactAddress); ?></span>
                    <span class="infobar-item"><i class="bi bi-envelope-fill"></i> <a href="mailto:<?php echo htmlspecialchars($contactEmail); ?>"><?php echo htmlspecialchars($contactEmail); ?></a></span>
                    <span class="infobar-item"><i class="bi bi-telephone-fill"></i> <a href="tel:<?php echo htmlspecialchars(preg_replace('/[^+\d]/', '', $contactPhone)); ?>"><?php echo htmlspecialchars($contactPhone); ?></a></span>
                </div>
                <div class="infobar-right">
                    <div class="social-links">
                        <a href="<?php echo htmlspecialchars($socialFacebook); ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="<?php echo htmlspecialchars($socialTwitter); ?>" target="_blank" rel="noopener" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                        <a href="<?php echo htmlspecialchars($socialInstagram); ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <nav class="navbar navbar-expand-lg navbar-dark main-navbar">
            <div class="container">
                <a class="navbar-brand fw-bold d-flex align-items-center" href="index.html#home">
                    <img src="assets/images/branding/admas-logo.png" alt="Admas University Logo" class="brand-logo me-2" />
                    <span>Admas University</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="index.html#home">Home</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="index.html#about" role="button" data-bs-toggle="dropdown" aria-expanded="false">About</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="index.html#about">About Us</a></li>
                                <li><a class="dropdown-item" href="index.html#teachers">Our Teachers</a></li>
                                <li><a class="dropdown-item" href="index.html#gallery">Gallery</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="index.html#faculty" role="button" data-bs-toggle="dropdown" aria-expanded="false">Academics</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="index.html#faculty">Faculties</a></li>
                                <li><a class="dropdown-item" href="index.html#programs">Programs</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="index.html#admissions" role="button" data-bs-toggle="dropdown" aria-expanded="false">Admissions</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="index.html#admissions">Apply Now</a></li>
                                <li><a class="dropdown-item" href="index.html#faq">FAQ</a></li>
                                <li><a class="dropdown-item" href="index.html#downloads">Downloads</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="index.html#news">News</a></li>
                        <li class="nav-item"><a class="nav-link" href="student-portal.php">Student Portal</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.html#contact">Contact</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>

    <main class="page-content-offset">

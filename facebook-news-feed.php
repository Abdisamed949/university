<?php
header("Content-Type: application/json; charset=UTF-8");

/**
 * Facebook often blocks unauthenticated scraping.
 * This endpoint provides up to 5 recent items fallback for the public page.
 */
$fallback = [
    [
        "title" => "Admas University Puntland - Official Update",
        "body" => "Visit our official Facebook page for latest campus activities, announcements, and student achievements.",
        "image_path" => null,
        "created_at" => date("Y-m-d"),
        "post_url" => "https://www.facebook.com/admaspuntland"
    ],
    [
        "title" => "Student Excellence Highlight",
        "body" => "Top-performing students and semester achievements are regularly shared on our official social channels.",
        "image_path" => null,
        "created_at" => date("Y-m-d"),
        "post_url" => "https://www.facebook.com/admaspuntland"
    ],
    [
        "title" => "Admissions and Registration Notice",
        "body" => "Admissions schedules and notices are posted for prospective and continuing students.",
        "image_path" => null,
        "created_at" => date("Y-m-d"),
        "post_url" => "https://www.facebook.com/admaspuntland"
    ],
    [
        "title" => "Campus Events and Activities",
        "body" => "Academic events, seminars, and student engagement activities are published on the page.",
        "image_path" => null,
        "created_at" => date("Y-m-d"),
        "post_url" => "https://www.facebook.com/admaspuntland"
    ],
    [
        "title" => "Faculty and Community Engagement",
        "body" => "See updates from faculty, departments, and community outreach initiatives.",
        "image_path" => null,
        "created_at" => date("Y-m-d"),
        "post_url" => "https://www.facebook.com/admaspuntland"
    ]
];

echo json_encode($fallback);
?>

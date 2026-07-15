<?php
session_start();
require_once "db.php";

$createStudentsTable = "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) UNIQUE NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    program VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($createStudentsTable);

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

$seedStudentId = "ST001";
$seedPasswordHash = password_hash("123456", PASSWORD_DEFAULT);
$seedSql = "INSERT INTO students (student_id, full_name, program, password_hash)
    SELECT ?, ?, ?, ?
    WHERE NOT EXISTS (SELECT 1 FROM students WHERE student_id = ?)";
$seedStmt = $conn->prepare($seedSql);
if ($seedStmt) {
    $seedName = "Demo Student";
    $seedProgram = "Computer Science";
    $seedStmt->bind_param("sssss", $seedStudentId, $seedName, $seedProgram, $seedPasswordHash, $seedStudentId);
    $seedStmt->execute();
    $seedStmt->close();
}

$seedGradesCount = $conn->prepare("SELECT COUNT(*) AS total FROM student_grades WHERE student_id = ?");
if ($seedGradesCount) {
    $seedGradesCount->bind_param("s", $seedStudentId);
    $seedGradesCount->execute();
    $result = $seedGradesCount->get_result();
    $total = $result ? (int) (($result->fetch_assoc()["total"] ?? 0)) : 0;
    $seedGradesCount->close();
    if ($total === 0) {
        $stmt = $conn->prepare("INSERT INTO student_grades (student_id, semester, course, grade, score) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $rows = [
                ["Semester 1", "Programming Fundamentals", "A", 92.00],
                ["Semester 1", "Mathematics I", "B+", 86.50],
                ["Semester 2", "Data Structures", "A-", 90.00],
                ["Semester 2", "Database Systems", "B", 82.00],
                ["Semester 3", "Web Development", "A", 95.00],
                ["Semester 3", "Computer Networks", "B+", 87.00],
            ];
            foreach ($rows as $r) {
                $stmt->bind_param("ssssd", $seedStudentId, $r[0], $r[1], $r[2], $r[3]);
                $stmt->execute();
            }
            $stmt->close();
        }
    }
}

$seedAttendanceCount = $conn->prepare("SELECT COUNT(*) AS total FROM student_attendance WHERE student_id = ?");
if ($seedAttendanceCount) {
    $seedAttendanceCount->bind_param("s", $seedStudentId);
    $seedAttendanceCount->execute();
    $result = $seedAttendanceCount->get_result();
    $total = $result ? (int) (($result->fetch_assoc()["total"] ?? 0)) : 0;
    $seedAttendanceCount->close();
    if ($total === 0) {
        $stmt = $conn->prepare("INSERT INTO student_attendance (student_id, semester, course, attended, total) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $rows = [
                ["Semester 1", "Programming Fundamentals", 26, 30],
                ["Semester 1", "Mathematics I", 24, 30],
                ["Semester 2", "Data Structures", 28, 30],
                ["Semester 2", "Database Systems", 23, 30],
                ["Semester 3", "Web Development", 29, 30],
                ["Semester 3", "Computer Networks", 25, 30],
            ];
            foreach ($rows as $r) {
                $stmt->bind_param("sssii", $seedStudentId, $r[0], $r[1], $r[2], $r[3]);
                $stmt->execute();
            }
            $stmt->close();
        }
    }
}

if (isset($_GET["logout"])) {
    $_SESSION = [];
    session_destroy();
    header("Location: index.html#portal");
    exit();
}

$errorMessage = "";
$student = null;
$gradesBySemester = [];
$attendanceBySemester = [];
$lastStudentId = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $studentId = trim($_POST["student_id"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $lastStudentId = $studentId;

    $stmt = $conn->prepare("SELECT id, student_id, full_name, program, password_hash FROM students WHERE student_id = ? LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("s", $studentId);
        $stmt->execute();
        $result = $stmt->get_result();
        $studentData = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        // If student_id lookup failed, and user typed a numeric ID, try matching by internal auto-increment id.
        if (!$studentData && $studentId !== "" && ctype_digit($studentId)) {
            $internalId = (int) $studentId;
            $stmt2 = $conn->prepare("SELECT id, student_id, full_name, program, password_hash FROM students WHERE id = ? LIMIT 1");
            if ($stmt2) {
                $stmt2->bind_param("i", $internalId);
                $stmt2->execute();
                $result2 = $stmt2->get_result();
                $studentData = $result2 ? $result2->fetch_assoc() : null;
                $stmt2->close();
            }
        }

        if ($studentData && password_verify($password, $studentData["password_hash"])) {
            session_regenerate_id(true);
            $_SESSION["student_logged_in"] = true;
            $_SESSION["student"] = [
                "student_id" => $studentData["student_id"],
                "full_name" => $studentData["full_name"],
                "program" => $studentData["program"]
            ];
            header("Location: student-portal.php");
            exit();
        } else {
            $errorMessage = "Invalid Student ID or password.";
        }
    } else {
        $errorMessage = "Failed to process login request.";
    }
}

if (!empty($_SESSION["student_logged_in"])) {
    $student = $_SESSION["student"] ?? null;
}

if ($student) {
    $sid = $student["student_id"];

    $gradesStmt = $conn->prepare("SELECT semester, course, grade, score FROM student_grades WHERE student_id = ? ORDER BY id ASC");
    if ($gradesStmt) {
        $gradesStmt->bind_param("s", $sid);
        $gradesStmt->execute();
        $res = $gradesStmt->get_result();
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $sem = (string) $row["semester"];
                if (!isset($gradesBySemester[$sem])) {
                    $gradesBySemester[$sem] = [];
                }
                $gradesBySemester[$sem][] = $row;
            }
        }
        $gradesStmt->close();
    }

    $attStmt = $conn->prepare("SELECT semester, course, attended, total FROM student_attendance WHERE student_id = ? ORDER BY id ASC");
    if ($attStmt) {
        $attStmt->bind_param("s", $sid);
        $attStmt->execute();
        $res = $attStmt->get_result();
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $sem = (string) $row["semester"];
                if (!isset($attendanceBySemester[$sem])) {
                    $attendanceBySemester[$sem] = [];
                }
                $attendanceBySemester[$sem][] = $row;
            }
        }
        $attStmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Student Portal - Admas University</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Poppins:wght@600;700&display=swap" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(155deg, #eef5fb, #ffffff);
            font-family: "Open Sans", "Segoe UI", sans-serif;
            color: #1b2b3a;
        }
        h1, h2 {
            font-family: "Poppins", sans-serif;
        }
        .portal-shell {
            max-width: 980px;
        }
        .portal-card {
            border: 1px solid #e2ebf5;
            border-radius: 18px;
            box-shadow: 0 14px 28px rgba(11, 60, 93, 0.1);
        }
        .portal-header {
            background: linear-gradient(120deg, #0b3c5d, #155b89);
            border-radius: 18px 18px 0 0;
            color: #fff;
            padding: 1.2rem 1.4rem;
        }
        .form-control {
            border-radius: 10px;
            border-color: #d2e0ef;
        }
        .form-control:focus {
            border-color: #8db8dd;
            box-shadow: 0 0 0 0.18rem rgba(45, 156, 219, 0.2);
        }
        .btn-primary {
            background: #0b3c5d;
            border-color: #0b3c5d;
            border-radius: 999px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background: #082e47;
            border-color: #082e47;
        }
    </style>
</head>
<body>
    <div class="container portal-shell py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Student Portal</h1>
            <a href="index.html#portal" class="btn btn-outline-primary">Back to Home</a>
        </div>

        <?php if ($errorMessage !== ""): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div>
        <?php endif; ?>

        <?php if ($student): ?>
            <div class="card portal-card border-0">
                <div class="portal-header">
                    <h2 class="h5 mb-0">Welcome Dashboard</h2>
                </div>
                <div class="card-body p-4">
                    <h2 class="h4 mb-3">Welcome, <?php echo htmlspecialchars($student["full_name"]); ?></h2>
                    <p class="mb-2"><strong>Student ID:</strong> <?php echo htmlspecialchars($student["student_id"]); ?></p>
                    <p class="mb-2"><strong>Program:</strong> <?php echo htmlspecialchars($student["program"]); ?></p>
                    <p class="mb-4 text-muted">Your attendance and grades are shown below.</p>

                    <div class="row g-3">
                        <div class="col-12">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <h3 class="h6 fw-bold mb-3">Attendance</h3>
                                    <?php if (count($attendanceBySemester) === 0): ?>
                                        <div class="alert alert-secondary mb-0">No attendance records yet.</div>
                                    <?php else: ?>
                                        <?php foreach ($attendanceBySemester as $semester => $rows): ?>
                                            <div class="mb-3">
                                                <div class="fw-bold mb-2"><?php echo htmlspecialchars($semester); ?></div>
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-striped align-middle mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>Course</th>
                                                                <th class="text-end">Attended</th>
                                                                <th class="text-end">Total</th>
                                                                <th class="text-end">%</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($rows as $r): ?>
                                                                <?php
                                                                    $att = (int) $r["attended"];
                                                                    $tot = max(1, (int) $r["total"]);
                                                                    $pct = round(($att / $tot) * 100, 1);
                                                                ?>
                                                                <tr>
                                                                    <td><?php echo htmlspecialchars($r["course"]); ?></td>
                                                                    <td class="text-end"><?php echo $att; ?></td>
                                                                    <td class="text-end"><?php echo (int) $r["total"]; ?></td>
                                                                    <td class="text-end"><?php echo $pct; ?>%</td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <h3 class="h6 fw-bold mb-3">Grades (All Semesters)</h3>
                                    <?php if (count($gradesBySemester) === 0): ?>
                                        <div class="alert alert-secondary mb-0">No grades yet.</div>
                                    <?php else: ?>
                                        <?php foreach ($gradesBySemester as $semester => $rows): ?>
                                            <div class="mb-3">
                                                <div class="fw-bold mb-2"><?php echo htmlspecialchars($semester); ?></div>
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-striped align-middle mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>Course</th>
                                                                <th class="text-end">Score</th>
                                                                <th class="text-end">Grade</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($rows as $r): ?>
                                                                <tr>
                                                                    <td><?php echo htmlspecialchars($r["course"]); ?></td>
                                                                    <td class="text-end"><?php echo $r["score"] !== null ? htmlspecialchars($r["score"]) : "-"; ?></td>
                                                                    <td class="text-end fw-bold"><?php echo htmlspecialchars($r["grade"]); ?></td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="student-portal.php?logout=1" class="btn btn-danger">Logout</a>
                </div>
            </div>
        <?php else: ?>
            <div class="card portal-card border-0">
                <div class="portal-header">
                    <h2 class="h5 mb-0">Portal Login</h2>
                </div>
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Login</h2>
                    <p class="text-muted">Enter the Student ID and password provided by the Admin.</p>
                    <form method="POST" class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Student ID</label>
                            <input class="form-control" name="student_id" value="<?php echo htmlspecialchars($lastStudentId); ?>" required />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input class="form-control" id="portalPassword" type="password" name="password" required />
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="togglePw" />
                                <label class="form-check-label" for="togglePw">Show password</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary px-4" type="submit">Login</button>
                            <a class="btn btn-outline-secondary ms-2" href="index.html#portal">Back</a>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <script>
        (function () {
            const cb = document.getElementById("togglePw");
            const pw = document.getElementById("portalPassword");
            if (!cb || !pw) return;
            cb.addEventListener("change", () => {
                pw.type = cb.checked ? "text" : "password";
            });
        })();
    </script>
</body>
</html>

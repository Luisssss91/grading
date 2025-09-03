<?php
// Show errors for debugging (remove on production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'config/database.php';

// Make sure student is logged in
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

// Connect to database
$db = new Database();
$conn = $db->getConnection();

// Get student info
$username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND role = 'student' LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    echo "<div class='alert alert-danger'>Student record not found.</div>";
    exit;
}

// Get grades for the student
$stmt2 = $conn->prepare("SELECT subject, grade FROM grades WHERE student_id = ?");
$stmt2->bind_param("i", $student['id']);
$stmt2->execute();
$gradesResult = $stmt2->get_result();
$grades = [];
while ($row = $gradesResult->fetch_assoc()) {
    $grades[] = $row;
}
$stmt2->close();

// Stats
$totalSubjects = count($grades);
$passingSubjects = count(array_filter($grades, fn($g) => $g['grade'] >= 75));
$atRiskSubjects = $totalSubjects - $passingSubjects;
$averageGrade = $totalSubjects ? array_sum(array_column($grades, 'grade')) / $totalSubjects : 0;
$status = $averageGrade >= 75 ? 'Passing' : 'At Risk';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); border: none; }
        .stats-card { transition: transform 0.2s; }
        .stats-card:hover { transform: translateY(-2px); }
        .navbar-brand { font-weight: bold; }
        .grade-badge { font-size: 0.875rem; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-graduation-cap me-2"></i>Student Grading System
            </a>
            <div class="d-flex ms-auto">
                <a href="logout.php" class="btn btn-outline-light">
                    <i class="fas fa-sign-out-alt me-1"></i> Log Out
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card stats-card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="card-title mb-0">Total Subjects</h6>
                                <h3 class="mb-0"><?= $totalSubjects ?></h3>
                            </div>
                            <i class="fas fa-book fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="card-title mb-0">Passing</h6>
                                <h3 class="mb-0"><?= $passingSubjects ?></h3>
                            </div>
                            <i class="fas fa-check-circle fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="card-title mb-0">At Risk</h6>
                                <h3 class="mb-0"><?= $atRiskSubjects ?></h3>
                            </div>
                            <i class="fas fa-exclamation-triangle fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="card-title mb-0">Avg. Grade</h6>
                                <h3 class="mb-0"><?= number_format($averageGrade, 1) ?></h3>
                            </div>
                            <i class="fas fa-chart-line fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student Info -->
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title mb-0">Student Info</h5>
                <div class="row">
                    <div class="col-md-4">
                        <strong>Name:</strong> <?= htmlspecialchars($student['full_name']) ?><br>
                        <strong>ID:</strong> <?= sprintf('%07d', $student['id']) ?><br>
                    </div>
                    <div class="col-md-4">
                        <strong>Course:</strong> <?= htmlspecialchars($student['course']) ?><br>
                        <strong>Year Level:</strong> <?= htmlspecialchars($student['year_level']) ?><br>
                    </div>
                    <div class="col-md-4">
                        <strong>Status:</strong>
                        <?php if ($status === 'Passing'): ?>
                            <span class="badge bg-success">Passing</span>
                        <?php else: ?>
                            <span class="badge bg-warning">At Risk</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grades Table -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-book me-2"></i>Your Grades</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Subject</th>
                            <th>Grade</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($grades)): ?>
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">
                                    <i class="fas fa-book fa-3x mb-3 d-block"></i>
                                    No grades available.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($grades as $grade): ?>
                                <tr>
                                    <td><?= htmlspecialchars($grade['subject']) ?></td>
                                    <td>
                                        <span class="fw-bold"><?= number_format($grade['grade'], 1) ?></span>
                                        <div class="progress mt-1" style="height: 6px;">
                                            <div class="progress-bar <?= $grade['grade'] >= 75 ? 'bg-success' : 'bg-warning' ?>" 
                                                style="width: <?= min($grade['grade'], 100) ?>%"></div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($grade['grade'] >= 75): ?>
                                            <span class="badge bg-success">Passing</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">At Risk</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>



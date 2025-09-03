<?php
require_once 'includes/functions.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$studentManager = new StudentManager();
$studentId = (int)$_GET['id'];
$student = $studentManager->getStudentById($studentId);
$grades = $studentManager->getStudentGrades($studentId);

if (!$student) {
    header('Location: index.php?error=Student not found');
    exit;
}

// Calculate average grade
$totalGrades = 0;
$gradeCount = count($grades);
foreach ($grades as $grade) {
    $totalGrades += $grade['grade'];
}
$averageGrade = $gradeCount > 0 ? $totalGrades / $gradeCount : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Student - Student Grading System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); border: none; }
        .stats-card { transition: transform 0.2s; }
        .stats-card:hover { transform: translateY(-2px); }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap me-2"></i>Student Grading System
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo htmlspecialchars($_GET['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Student Information -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-user me-2"></i>Student Information
                </h5>
                <div>
                    <a href="edit_student.php?id=<?php echo $student['id']; ?>" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit me-2"></i>Edit
                    </a>
                    <a href="index.php" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-2"></i>Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Student ID:</strong></td>
                                <td><?php echo sprintf('%07d', $student['id']); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Full Name:</strong></td>
                                <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Course:</strong></td>
                                <td><?php echo htmlspecialchars($student['course']); ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Year Level:</strong></td>
                                <td><?php echo htmlspecialchars($student['year_level']); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Email:</strong></td>
                                <td><?php echo $student['email'] ? htmlspecialchars($student['email']) : 'Not provided'; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Date Added:</strong></td>
                                <td><?php echo date('M d, Y', strtotime($student['created_at'])); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grade Statistics -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card stats-card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="card-title mb-0">Total Subjects</h6>
                                <h3 class="mb-0"><?php echo $gradeCount; ?></h3>
                            </div>
                            <i class="fas fa-book fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stats-card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="card-title mb-0">Average Grade</h6>
                                <h3 class="mb-0"><?php echo number_format($averageGrade, 1); ?></h3>
                            </div>
                            <i class="fas fa-chart-line fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stats-card <?php echo $averageGrade >= 75 ? 'bg-success' : 'bg-warning'; ?> text-white">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="card-title mb-0">Status</h6>
                                <h5 class="mb-0"><?php echo $averageGrade >= 75 ? 'Passing' : 'At Risk'; ?></h5>
                            </div>
                            <i class="fas <?php echo $averageGrade >= 75 ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?> fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grades Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="fas fa-list-alt me-2"></i>Grades (<?php echo $gradeCount; ?> subjects)
                </h6>
                <a href="add_grade.php?student_id=<?php echo $student['id']; ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-2"></i>Add Grade
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Subject</th>
                            <th>Grade</th>
                            <th>Status</th>
                            <th>Date Added</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($grades)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="fas fa-clipboard-list fa-3x mb-3 d-block"></i>
                                    No grades recorded yet. <a href="add_grade.php?student_id=<?php echo $student['id']; ?>">Add the first grade</a>.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($grades as $grade): ?>
                                <tr>
                                    <td>
                                        <i class="fas fa-book text-primary me-2"></i>
                                        <?php echo htmlspecialchars($grade['subject']); ?>
                                    </td>
                                    <td>
                                        <span class="fw-bold"><?php echo number_format($grade['grade'], 1); ?></span>
                                        <div class="progress mt-1" style="height: 6px;">
                                            <div class="progress-bar <?php echo $grade['grade'] >= 75 ? 'bg-success' : 'bg-warning'; ?>" 
                                                 style="width: <?php echo min($grade['grade'], 100); ?>%"></div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($grade['grade'] >= 75): ?>
                                            <span class="badge bg-success">Passing</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">Needs Improvement</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($grade['created_at'])); ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="edit_grade.php?id=<?php echo $grade['id']; ?>" 
                                               class="btn btn-outline-warning" title="Edit Grade">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="delete_grade.php?id=<?php echo $grade['id']; ?>&student_id=<?php echo $student['id']; ?>" 
                                               class="btn btn-outline-danger" title="Delete Grade"
                                               onclick="return confirm('Are you sure you want to delete this grade?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Delete Student Button (triggers modal) -->
        <button 
            type="button"
            class="btn btn-danger btn-lg w-100 mt-4"
            data-bs-toggle="modal"
            data-bs-target="#deleteStudentModal"
        >
            <i class="fas fa-exclamation-triangle me-2"></i>Delete Student
        </button>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteStudentModal" tabindex="-1" aria-labelledby="deleteStudentModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="delete_student.php">
          <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
          <div class="modal-content">
            <div class="modal-header bg-danger text-white">
              <h5 class="modal-title" id="deleteStudentModalLabel">
                <i class="fas fa-exclamation-triangle me-2"></i>Delete Student
              </h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
              <i class="fas fa-user-times fa-4x text-danger mb-3"></i>
              <h5>Are you sure you want to delete this student?</h5>
              <p class="text-muted">
                This action cannot be undone. All grades associated with this student will also be deleted.
              </p>
              <div class="alert alert-light border">
                <strong>Student:</strong> <?php echo htmlspecialchars($student['full_name']); ?><br>
                <strong>Course:</strong> <?php echo htmlspecialchars($student['course']); ?><br>
                <strong>Year Level:</strong> <?php echo htmlspecialchars($student['year_level']); ?>
              </div>
            </div>
            <div class="modal-footer justify-content-center">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                <i class="fas fa-times me-2"></i>Cancel
              </button>
              <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash me-2"></i>Delete Student
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

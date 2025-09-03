<?php
require_once 'includes/functions.php';
require_once 'auth.php';

$studentManager = new StudentManager();
$students = $studentManager->getAllStudents();
$stats = $studentManager->getStatistics();
$courses = $studentManager->getAllCourses();
$yearLevels = $studentManager->getAllYearLevels();

// Handle search and filter
$searchQuery = isset($_GET['search']) ? $_GET['search'] : '';
$courseFilter = isset($_GET['course']) ? $_GET['course'] : '';
$yearLevelFilter = isset($_GET['year_level']) ? $_GET['year_level'] : '';

if (!empty($searchQuery)) {
    $students = $studentManager->searchStudents($searchQuery);
} elseif (!empty($courseFilter) || !empty($yearLevelFilter)) {
    $students = $studentManager->filterStudents($courseFilter, $yearLevelFilter);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grading System</title>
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
            <a class="navbar-brand" href="index.php">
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
                                <h6 class="card-title mb-0">Total Students</h6>
                                <h3 class="mb-0"><?php echo $stats['total_students']; ?></h3>
                            </div>
                            <i class="fas fa-users fa-2x opacity-75"></i>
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
                                <h3 class="mb-0"><?php echo $stats['passing_students']; ?></h3>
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
                                <h3 class="mb-0"><?php echo $stats['at_risk_students']; ?></h3>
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
                                <h3 class="mb-0"><?php echo number_format($stats['average_grade'], 1); ?></h3>
                            </div>
                            <i class="fas fa-chart-line fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="card-title mb-0">Student Records</h5>
                        <small class="text-muted">Manage student information and grades</small>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <a href="add_student.php" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add Student
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="index.php">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input type="text" class="form-control" name="search" 
                                   placeholder="Search by name, course..." 
                                   value="<?php echo htmlspecialchars($searchQuery); ?>">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" name="course">
                                <option value="">All Courses</option>
                                <?php foreach ($courses as $course): ?>
                                    <option value="<?php echo htmlspecialchars($course['course']); ?>" 
                                            <?php echo $courseFilter == $course['course'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($course['course']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" name="year_level">
                                <option value="">All Year Levels</option>
                                <?php foreach ($yearLevels as $level): ?>
                                    <option value="<?php echo htmlspecialchars($level['year_level']); ?>" 
                                            <?php echo $yearLevelFilter == $level['year_level'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($level['year_level']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-outline-primary w-100">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Students Table -->
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-users me-2"></i>Student Records (<?php echo count($students); ?>)</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Student Info</th>
                            <th>Course & Year</th>
                            <th>Subjects</th>
                            <th>Average Grade</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($students)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="fas fa-users fa-3x mb-3 d-block"></i>
                                    No students found. <a href="add_student.php">Add your first student</a>.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle text-white d-flex align-items-center justify-content-center me-3" 
                                                 style="width: 40px; height: 40px;">
                                                <?php echo strtoupper(substr($student['full_name'], 0, 2)); ?>
                                            </div>
                                            <div>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($student['full_name']); ?></div>
                                                <small class="text-muted">ID: <?php echo sprintf('%07d', $student['id']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div><?php echo htmlspecialchars($student['course']); ?></div>
                                        <small class="text-muted"><?php echo htmlspecialchars($student['year_level']); ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?php echo $student['subject_count']; ?> subjects</span>
                                    </td>
                                    <td>
                                        <?php if ($student['average_grade']): ?>
                                            <span class="fw-bold"><?php echo number_format($student['average_grade'], 1); ?></span>
                                            <div class="progress mt-1" style="height: 6px;">
                                                <div class="progress-bar <?php echo $student['average_grade'] >= 75 ? 'bg-success' : 'bg-warning'; ?>" 
                                                     style="width: <?php echo min($student['average_grade'], 100); ?>%"></div>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">No grades</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($student['average_grade']): ?>
                                            <?php if ($student['average_grade'] >= 75): ?>
                                                <span class="badge bg-success">Passing</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning">At Risk</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">No Grades</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="view_student.php?id=<?php echo $student['id']; ?>" 
                                               class="btn btn-outline-primary" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="edit_student.php?id=<?php echo $student['id']; ?>" 
                                               class="btn btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <!-- Delete Button (triggers modal) -->
                                            <button 
                                                type="button"
                                                class="btn btn-outline-danger"
                                                title="Delete"
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteStudentModal"
                                                data-student-id="<?php echo $student['id']; ?>"
                                                data-student-name="<?php echo htmlspecialchars($student['full_name']); ?>"
                                                data-student-course="<?php echo htmlspecialchars($student['course']); ?>"
                                                data-student-year="<?php echo htmlspecialchars($student['year_level']); ?>"
                                            >
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteStudentModal" tabindex="-1" aria-labelledby="deleteStudentModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="delete_student.php">
          <input type="hidden" name="id" id="modalStudentId">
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
              <div class="alert alert-light border" id="modalStudentInfo">
                <!-- Student info will be filled by JS -->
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
    <script>
    // Fill modal with student data when shown
    var deleteStudentModal = document.getElementById('deleteStudentModal');
    deleteStudentModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var studentId = button.getAttribute('data-student-id');
        var studentName = button.getAttribute('data-student-name');
        var studentCourse = button.getAttribute('data-student-course');
        var studentYear = button.getAttribute('data-student-year');

        document.getElementById('modalStudentId').value = studentId;
        document.getElementById('modalStudentInfo').innerHTML =
            "<strong>Student:</strong> " + studentName + "<br>" +
            "<strong>Course:</strong> " + studentCourse + "<br>" +
            "<strong>Year Level:</strong> " + studentYear;
    });
    </script>
</body>
</html>
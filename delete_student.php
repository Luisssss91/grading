<?php
require_once 'includes/functions.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$studentManager = new StudentManager();
$studentId = (int)$_GET['id'];
$student = $studentManager->getStudentById($studentId);

if (!$student) {
    header('Location: index.php?error=Student not found');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $deleted = $studentManager->deleteStudent($studentId);

    if ($deleted) {
        header('Location: index.php?success=Student deleted successfully');
    } else {
        header('Location: index.php?error=Error deleting student');
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student - Student Grading System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        html, body { height: 100%; }
        body { background-color: #f8f9fa; min-height: 100vh; }
        .center-vertically {
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card { box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); border: none; border-radius: 1rem; }
        .alert-strong { font-weight: bold; color: #dc3545; }
        .gap-3 > * { margin-right: 1rem; }
        .gap-3 > *:last-child { margin-right: 0; }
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

    <div class="container center-vertically">
        <div class="row justify-content-center w-100">
            <div class="col-md-7 col-lg-5">
                <div class="card" role="alert" aria-live="assertive">
                    <div class="card-header bg-danger text-white rounded-top">
                        <h5 class="mb-0">
                            <i class="fas fa-exclamation-triangle me-2"></i>Delete Student
                        </h5>
                    </div>
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="fas fa-user-times fa-4x text-danger mb-3"></i>
                        </div>
                        <h4 class="mb-2 alert-strong">Are you sure you want to delete this student?</h4>
                        <p class="text-muted mb-3">This action <strong>cannot be undone</strong>. All grades associated with this student will also be deleted.</p>
                        <div class="alert alert-light border mb-4">
                            <strong>Student:</strong> <?php echo htmlspecialchars($student['full_name']); ?><br>
                            <strong>Course:</strong> <?php echo htmlspecialchars($student['course']); ?><br>
                            <strong>Year Level:</strong> <?php echo htmlspecialchars($student['year_level']); ?>
                        </div>
                        <form method="POST" action="delete_student.php?id=<?php echo $studentId; ?>"
                              onsubmit="this.querySelector('button[type=submit]').disabled=true;">
                            <div class="d-flex justify-content-center gap-3">
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash me-2"></i>Delete Student
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
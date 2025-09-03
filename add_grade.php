<?php
require_once 'includes/functions.php';

if (!isset($_GET['student_id'])) {
    header('Location: index.php');
    exit;
}

$studentManager = new StudentManager();
$studentId = (int)$_GET['student_id'];
$student = $studentManager->getStudentById($studentId);

if (!$student) {
    header('Location: index.php?error=Student not found');
    exit;
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject = trim($_POST['subject']);
    $grade = (float)$_POST['grade'];
    
    if (empty($subject) || $grade < 0 || $grade > 100) {
        $message = 'Please provide a valid subject name and grade (0-100).';
        $messageType = 'danger';
    } else {
        $added = $studentManager->addGrade($studentId, $subject, $grade);
        
        if ($added) {
            header('Location: view_student.php?id=' . $studentId . '&success=Grade added successfully');
            exit;
        } else {
            $message = 'Error adding grade. Please try again.';
            $messageType = 'danger';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Grade - Student Grading System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); border: none; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap me-2"></i>Student Grading System
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-plus me-2"></i>Add Grade for <?php echo htmlspecialchars($student['full_name']); ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show">
                                <?php echo htmlspecialchars($message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="add_grade.php?student_id=<?php echo $studentId; ?>">
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject *</label>
                                <input type="text" class="form-control" id="subject" name="subject" 
                                       value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>" 
                                       placeholder="Enter subject name" required>
                            </div>

                            <div class="mb-3">
                                <label for="grade" class="form-label">Grade (0-100) *</label>
                                <input type="number" class="form-control" id="grade" name="grade" 
                                       value="<?php echo isset($_POST['grade']) ? $_POST['grade'] : ''; ?>" 
                                       min="0" max="100" step="0.1" placeholder="Enter grade" required>
                            </div>

                            <div class="d-flex justify-content-end">
                                <a href="view_student.php?id=<?php echo $studentId; ?>" class="btn btn-secondary me-2">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Grade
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


<?php
require_once 'includes/functions.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$studentManager = new StudentManager();
$gradeId = (int)$_GET['id'];

// Get grade details
$stmt = $studentManager->db->getConnection()->prepare("SELECT g.*, s.full_name FROM grades g JOIN students s ON g.student_id = s.id WHERE g.id = ?");
$stmt->bind_param("i", $gradeId);
$stmt->execute();
$result = $stmt->get_result();
$gradeData = $result->fetch_assoc();

if (!$gradeData) {
    header('Location: index.php?error=Grade not found');
    exit;
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject = trim($_POST['subject']);
    $grade = (float)$_POST['grade'];
    
    if (empty($subject) || $grade < 0 || $grade > 100) {
        $message = 'Please provide a valid subject name and grade (0-100).';
        $messageType = 'danger';
    } else {
        $updated = $studentManager->updateGrade($gradeId, $subject, $grade);
        
        if ($updated) {
            header('Location: view_student.php?id=' . $gradeData['student_id'] . '&success=Grade updated successfully');
            exit;
        } else {
            $message = 'Error updating grade. Please try again.';
            $messageType = 'danger';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Grade - Student Grading System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); border: none; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap me-2"></i>Student Grading System
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-edit me-2"></i>Edit Grade for <?php echo htmlspecialchars($gradeData['full_name']); ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show">
                                <?php echo htmlspecialchars($message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="edit_grade.php?id=<?php echo $gradeId; ?>">
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject *</label>
                                <input type="text" class="form-control" id="subject" name="subject" 
                                       value="<?php echo htmlspecialchars($gradeData['subject']); ?>" 
                                       placeholder="Enter subject name" required>
                            </div>

                            <div class="mb-3">
                                <label for="grade" class="form-label">Grade (0-100) *</label>
                                <input type="number" class="form-control" id="grade" name="grade" 
                                       value="<?php echo $gradeData['grade']; ?>" 
                                       min="0" max="100" step="0.1" placeholder="Enter grade" required>
                            </div>

                            <div class="d-flex justify-content-end">
                                <a href="view_student.php?id=<?php echo $gradeData['student_id']; ?>" class="btn btn-secondary me-2">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Update Grade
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
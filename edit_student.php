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

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullName = trim($_POST['full_name']);
    $course = trim($_POST['course']);
    $yearLevel = trim($_POST['year_level']);
    $email = trim($_POST['email']);
    
    if (empty($fullName) || empty($course) || empty($yearLevel)) {
        $message = 'Please fill in all required fields.';
        $messageType = 'danger';
    } else {
        $updated = $studentManager->updateStudent($studentId, $fullName, $course, $yearLevel, $email);
        
        if ($updated) {
            // Update grades
            if (isset($_POST['grade_ids'])) {
                $gradeIds = $_POST['grade_ids'];
                $subjects = $_POST['subjects'];
                $gradeValues = $_POST['grades'];
                
                for ($i = 0; $i < count($gradeIds); $i++) {
                    if (!empty($subjects[$i]) && !empty($gradeValues[$i])) {
                        $studentManager->updateGrade($gradeIds[$i], $subjects[$i], $gradeValues[$i]);
                    }
                }
            }
            
            // Add new grades
            if (isset($_POST['new_subjects'])) {
                $newSubjects = $_POST['new_subjects'];
                $newGrades = $_POST['new_grades'];
                
                for ($i = 0; $i < count($newSubjects); $i++) {
                    if (!empty($newSubjects[$i]) && !empty($newGrades[$i])) {
                        $studentManager->addGrade($studentId, $newSubjects[$i], $newGrades[$i]);
                    }
                }
            }
            
            header('Location: view_student.php?id=' . $studentId . '&success=Student updated successfully');
            exit;
        } else {
            $message = 'Error updating student. Please try again.';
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
    <title>Edit Student - Student Grading System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); border: none; }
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
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-user-edit me-2"></i>Edit Student: <?php echo htmlspecialchars($student['full_name']); ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show">
                                <?php echo htmlspecialchars($message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="edit_student.php?id=<?php echo $studentId; ?>">
                            <!-- Student Information -->
                            <h6 class="mb-3">Student Information</h6>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="full_name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="full_name" name="full_name" 
                                           value="<?php echo htmlspecialchars($student['full_name']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo htmlspecialchars($student['email']); ?>">
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="course" class="form-label">Course *</label>
                                    <select class="form-select" id="course" name="course" required>
                                        <option value="">Select Course</option>
                                        <option value="Computer Science" <?php echo $student['course'] == 'Computer Science' ? 'selected' : ''; ?>>Computer Science</option>
                                        <option value="Information Technology" <?php echo $student['course'] == 'Information Technology' ? 'selected' : ''; ?>>Information Technology</option>
                                        <option value="Business Administration" <?php echo $student['course'] == 'Business Administration' ? 'selected' : ''; ?>>Business Administration</option>
                                        <option value="Engineering" <?php echo $student['course'] == 'Engineering' ? 'selected' : ''; ?>>Engineering</option>
                                        <option value="Nursing" <?php echo $student['course'] == 'Nursing' ? 'selected' : ''; ?>>Nursing</option>
                                        <option value="Education" <?php echo $student['course'] == 'Education' ? 'selected' : ''; ?>>Education</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="year_level" class="form-label">Year Level *</label>
                                    <select class="form-select" id="year_level" name="year_level" required>
                                        <option value="">Select Year Level</option>
                                        <option value="1st Year" <?php echo $student['year_level'] == '1st Year' ? 'selected' : ''; ?>>1st Year</option>
                                        <option value="2nd Year" <?php echo $student['year_level'] == '2nd Year' ? 'selected' : ''; ?>>2nd Year</option>
                                        <option value="3rd Year" <?php echo $student['year_level'] == '3rd Year' ? 'selected' : ''; ?>>3rd Year</option>
                                        <option value="4th Year" <?php echo $student['year_level'] == '4th Year' ? 'selected' : ''; ?>>4th Year</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Current Grades -->
                            <hr>
                            <h6 class="mb-3">Current Grades</h6>
                            <?php if (!empty($grades)): ?>
                                <?php foreach ($grades as $grade): ?>
                                    <div class="row mb-2">
                                        <input type="hidden" name="grade_ids[]" value="<?php echo $grade['id']; ?>">
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" name="subjects[]" 
                                                   value="<?php echo htmlspecialchars($grade['subject']); ?>" placeholder="Subject name">
                                        </div>
                                        <div class="col-md-3">
                                            <input type="number" class="form-control" name="grades[]" 
                                                   value="<?php echo $grade['grade']; ?>" placeholder="Grade" min="0" max="100" step="0.1">
                                        </div>
                                        <div class="col-md-2">
                                            <a href="delete_grade.php?id=<?php echo $grade['id']; ?>&student_id=<?php echo $studentId; ?>" 
                                               class="btn btn-outline-danger btn-sm w-100"
                                               onclick="return confirm('Are you sure you want to delete this grade?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted">No grades recorded yet.</p>
                            <?php endif; ?>

                            <!-- New Grades -->
                            <hr>
                            <h6 class="mb-3">Add New Grades</h6>
                            <div id="new-grades-container">
                                <div class="row mb-2 new-grade-row">
                                    <div class="col-md-5">
                                        <input type="text" class="form-control" name="new_subjects[]" placeholder="Subject name">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" class="form-control" name="new_grades[]" placeholder="Grade" min="0" max="100" step="0.1">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-outline-danger btn-sm w-100" onclick="removeNewGrade(this)" disabled>
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <button type="button" class="btn btn-outline-primary btn-sm mb-3" onclick="addNewGrade()">
                                <i class="fas fa-plus me-2"></i>Add Subject
                            </button>

                            <div class="d-flex justify-content-end">
                                <a href="view_student.php?id=<?php echo $studentId; ?>" class="btn btn-secondary me-2">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Update Student
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function addNewGrade() {
            const container = document.getElementById('new-grades-container');
            const gradeRow = document.createElement('div');
            gradeRow.className = 'row mb-2 new-grade-row';
            gradeRow.innerHTML = `
                <div class="col-md-5">
                    <input type="text" class="form-control" name="new_subjects[]" placeholder="Subject name">
                </div>
                <div class="col-md-3">
                    <input type="number" class="form-control" name="new_grades[]" placeholder="Grade" min="0" max="100" step="0.1">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-danger btn-sm w-100" onclick="removeNewGrade(this)">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `;
            container.appendChild(gradeRow);
            updateNewRemoveButtons();
        }

        function removeNewGrade(button) {
            button.closest('.new-grade-row').remove();
            updateNewRemoveButtons();
        }

        function updateNewRemoveButtons() {
            const rows = document.querySelectorAll('.new-grade-row');
            rows.forEach((row, index) => {
                const removeBtn = row.querySelector('button[onclick*="removeNewGrade"]');
                removeBtn.disabled = rows.length === 1;
            });
        }
    </script>
</body>
</html>
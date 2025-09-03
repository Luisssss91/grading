<?php
require_once 'includes/functions.php';

$studentManager = new StudentManager();
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullName = trim($_POST['full_name']);
    $course = trim($_POST['course']);
    $yearLevel = trim($_POST['year_level']);
    $email = trim($_POST['email']);
    
    // Validation
    if (empty($fullName) || empty($course) || empty($yearLevel)) {
        $message = 'Please fill in all required fields.';
        $messageType = 'danger';
    } else {
        $studentId = $studentManager->createStudent($fullName, $course, $yearLevel, $email);
        
        if ($studentId) {
            // Add grades if provided
            if (!empty($_POST['subjects']) && !empty($_POST['grades'])) {
                $subjects = $_POST['subjects'];
                $grades = $_POST['grades'];
                
                for ($i = 0; $i < count($subjects); $i++) {
                    if (!empty($subjects[$i]) && !empty($grades[$i])) {
                        $studentManager->addGrade($studentId, $subjects[$i], $grades[$i]);
                    }
                }
            }
            
            header('Location: index.php?success=Student added successfully');
            exit;
        } else {
            $message = 'Error adding student. Please try again.';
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
    <title>Add Student - Student Grading System</title>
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
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-user-plus me-2"></i>Add New Student
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show">
                                <?php echo htmlspecialchars($message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="add_student.php">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="full_name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="full_name" name="full_name" 
                                           value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="course" class="form-label">Course *</label>
                                    <select class="form-select" id="course" name="course" required>
                                        <option value="">Select Course</option>
                                        <option value="Computer Science">Computer Science</option>
                                        <option value="Information Technology">Information Technology</option>
                                        <option value="Business Administration">Business Administration</option>
                                        <option value="Engineering">Engineering</option>
                                        <option value="Nursing">Nursing</option>
                                        <option value="Education">Education</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="year_level" class="form-label">Year Level *</label>
                                    <select class="form-select" id="year_level" name="year_level" required>
                                        <option value="">Select Year Level</option>
                                        <option value="1st Year">1st Year</option>
                                        <option value="2nd Year">2nd Year</option>
                                        <option value="3rd Year">3rd Year</option>
                                        <option value="4th Year">4th Year</option>
                                    </select>
                                </div>
                            </div>

                            <hr>
                            <h6>Subjects and Grades (Optional)</h6>
                            
                            <div id="grades-container">
                                <div class="row mb-2 grade-row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="subjects[]" placeholder="Subject name">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="number" class="form-control" name="grades[]" placeholder="Grade" min="0" max="100" step="0.1">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-outline-danger btn-sm w-100" onclick="removeGrade(this)" disabled>
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <button type="button" class="btn btn-outline-primary btn-sm mb-3" onclick="addGrade()">
                                <i class="fas fa-plus me-2"></i>Add Subject
                            </button>

                            <div class="d-flex justify-content-end">
                                <a href="index.php" class="btn btn-secondary me-2">Cancel</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Student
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
        function addGrade() {
            const container = document.getElementById('grades-container');
            const gradeRow = document.createElement('div');
            gradeRow.className = 'row mb-2 grade-row';
            gradeRow.innerHTML = `
                <div class="col-md-6">
                    <input type="text" class="form-control" name="subjects[]" placeholder="Subject name">
                </div>
                <div class="col-md-4">
                    <input type="number" class="form-control" name="grades[]" placeholder="Grade" min="0" max="100" step="0.1">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-danger btn-sm w-100" onclick="removeGrade(this)">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `;
            container.appendChild(gradeRow);
            updateRemoveButtons();
        }

        function removeGrade(button) {
            button.closest('.grade-row').remove();
            updateRemoveButtons();
        }

        function updateRemoveButtons() {
            const rows = document.querySelectorAll('.grade-row');
            rows.forEach((row, index) => {
                const removeBtn = row.querySelector('button[onclick*="removeGrade"]');
                removeBtn.disabled = rows.length === 1;
            });
        }
    </script>
</body>
</html>
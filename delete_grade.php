<?php
require_once 'includes/functions.php';

if (!isset($_GET['id']) || !isset($_GET['student_id'])) {
    header('Location: index.php');
    exit;
}

$studentManager = new StudentManager();
$gradeId = (int)$_GET['id'];
$studentId = (int)$_GET['student_id'];

$deleted = $studentManager->deleteGrade($gradeId);

if ($deleted) {
    header('Location: view_student.php?id=' . $studentId . '&success=Grade deleted successfully');
} else {
    header('Location: view_student.php?id=' . $studentId . '&error=Error deleting grade');
}
exit;
?>


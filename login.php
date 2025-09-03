<?php
session_start();
require_once 'config/database.php';

$error = '';

// DEBUG: Uncomment these lines to see what is posted and what's in the DB
// if ($_SERVER['REQUEST_METHOD'] === 'POST') { var_dump($_POST); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? ''; // get selected role

    if ($username && $password && $role) {
        $db = new Database();
        $conn = $db->getConnection();
        // Check if user exists for username only (for better error diagnosis)
        $stmt_user = $conn->prepare('SELECT * FROM users WHERE username = ?');
        $stmt_user->bind_param('s', $username);
        $stmt_user->execute();
        $result_user = $stmt_user->get_result();
        $user_row = $result_user->fetch_assoc();

        if (!$user_row) {
            $error = 'User does not exist!';
        } elseif ($user_row['role'] !== $role) {
            $error = 'Incorrect role selected. Your account is registered as: ' . htmlspecialchars($user_row['role']);
        } elseif (!password_verify($password, $user_row['password'])) {
            $error = 'Incorrect password!';
        } else {
            $_SESSION['user_id'] = $user_row['id'];
            $_SESSION['username'] = $user_row['username'];
            $_SESSION['role'] = $user_row['role'];
            // Redirect based on role
            if ($user_row['role'] === 'student') {
                header('Location: student_dashboard.php');
            } else {
                header('Location: index.php');
            }
            exit;
        }
        $stmt_user->close();
    } else {
        $error = 'Enter username, password, and select role!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Student Grading System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container" style="max-width:400px; margin-top:100px;">
        <div class="card">
            <div class="card-header text-center">
                <h4>Login</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" required autocomplete="username">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" required autocomplete="current-password">
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Login as</label>
                        <select class="form-select" name="role" required>
                            <option value="">Select role</option>
                            <option value="student">Student</option>
                            <option value="instructor">Instructor</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Log In</button>
                </form>
                <div class="mt-3 text-center">
                    <a href="signup.php">Don't have an account? Sign up</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
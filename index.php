<?php
// Login Page - Activity 6
// Arevalo, Zach Alfred M. (IT2R1)

require_once 'config/database.php';

// Already logged in? Go to dashboard
if (isset($_SESSION['student_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

// Handle login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $school_id = trim($_POST['school_id']);
    $name = trim($_POST['name']);
    
    if (empty($school_id) || empty($name)) {
        $error = 'Please fill in all fields';
    } else {
        $stmt = $conn->prepare("SELECT * FROM students WHERE school_id = ? AND full_name = ?");
        $stmt->bind_param("ss", $school_id, $name);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $student = $result->fetch_assoc();
            $_SESSION['student_id'] = $student['id'];
            $_SESSION['school_id'] = $student['school_id'];
            $_SESSION['full_name'] = $student['full_name'];
            $_SESSION['course'] = $student['course'];
            $_SESSION['age'] = $student['age'];
            $_SESSION['gender'] = $student['gender'];
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Invalid School ID or Name';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Grade System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-container">
        <h1>Welcome, Input your School ID and name</h1>
        
        <div class="login-box">
            <h2>See your grades ASAP!</h2>
            
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <input type="text" name="school_id" placeholder="Enter your school ID" required>
                <input type="text" name="name" placeholder="Name" required>
                <button type="submit">View Academic Records</button>
            </form>
            <p style="margin-top: 15px; text-align: center;">
                <a href="admin.php?logout=1" style="color: #3182ce;">Admin Login</a>
            </p>
        </div>
    </div>
</body>
</html>

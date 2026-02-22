<?php
// Admin CRUD Page - Activity 6
// Arevalo, Zach Alfred M. (IT2R1)

require_once 'config/database.php';

// Admin credentials
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'admin123');

// Handle admin logout
if (isset($_GET['logout'])) {
    unset($_SESSION['admin_logged_in']);
    header('Location: admin.php');
    exit();
}

// Handle admin login
$login_error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['admin_login'])) {
    if ($_POST['username'] === ADMIN_USER && $_POST['password'] === ADMIN_PASS) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: admin.php');
        exit();
    } else {
        $login_error = 'Invalid username or password';
    }
}

// Show login form if not logged in as admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Login - Student Grade System</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <div class="login-container">
            <h1>Admin Login</h1>
            <div class="login-box">
                <h2>Enter Admin Credentials</h2>
                <?php if ($login_error): ?>
                    <div class="error"><?php echo $login_error; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <input type="text" name="username" placeholder="Username" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <input type="hidden" name="admin_login" value="1">
                    <button type="submit">Login as Admin</button>
                </form>
                <p style="margin-top: 15px; text-align: center;">
                    <a href="index.php" style="color: #3182ce;">← Back to Student Login</a>
                </p>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit();
}

$message = '';
$error = '';

// SECURE: Whitelist allowed tables to prevent SQL injection
$allowed_tables = ['students', 'subjects', 'grades'];
$table = isset($_GET['table']) && in_array($_GET['table'], $allowed_tables) ? $_GET['table'] : 'students';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Handle CRUD Operations
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    // CREATE
    if ($action == 'create') {
        if ($table == 'students') {
            $stmt = $conn->prepare("INSERT INTO students (school_id, full_name, course, age, gender) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssis", $_POST['school_id'], $_POST['full_name'], $_POST['course'], $_POST['age'], $_POST['gender']);
        } elseif ($table == 'subjects') {
            $stmt = $conn->prepare("INSERT INTO subjects (subject_code, subject_name) VALUES (?, ?)");
            $stmt->bind_param("ss", $_POST['subject_code'], $_POST['subject_name']);
        } elseif ($table == 'grades') {
            $stmt = $conn->prepare("INSERT INTO grades (student_id, subject_id, grade) VALUES (?, ?, ?)");
            $stmt->bind_param("iid", $_POST['student_id'], $_POST['subject_id'], $_POST['grade']);
        }
        if ($stmt->execute()) {
            $message = "Record added successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
    
    // UPDATE
    if ($action == 'update') {
        if ($table == 'students') {
            $stmt = $conn->prepare("UPDATE students SET school_id=?, full_name=?, course=?, age=?, gender=? WHERE id=?");
            $stmt->bind_param("sssisi", $_POST['school_id'], $_POST['full_name'], $_POST['course'], $_POST['age'], $_POST['gender'], $_POST['id']);
        } elseif ($table == 'subjects') {
            $stmt = $conn->prepare("UPDATE subjects SET subject_code=?, subject_name=? WHERE id=?");
            $stmt->bind_param("ssi", $_POST['subject_code'], $_POST['subject_name'], $_POST['id']);
        } elseif ($table == 'grades') {
            $stmt = $conn->prepare("UPDATE grades SET student_id=?, subject_id=?, grade=? WHERE id=?");
            $stmt->bind_param("iidi", $_POST['student_id'], $_POST['subject_id'], $_POST['grade'], $_POST['id']);
        }
        if ($stmt->execute()) {
            $message = "Record updated successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
    
    // DELETE - SECURE: Table name is validated via whitelist above
    if ($action == 'delete') {
        // Only proceed if table is in whitelist (validated at top)
        $stmt = $conn->prepare("DELETE FROM `" . $table . "` WHERE id=?");
        $stmt->bind_param("i", $_POST['id']);
        if ($stmt->execute()) {
            $message = "Record deleted successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}

// READ with Search
if ($table == 'students') {
    if ($search) {
        $stmt = $conn->prepare("SELECT * FROM students WHERE school_id LIKE ? OR full_name LIKE ? ORDER BY id");
        $s = "%$search%";
        $stmt->bind_param("ss", $s, $s);
        $stmt->execute();
        $results = $stmt->get_result();
    } else {
        $results = $conn->query("SELECT * FROM students ORDER BY id");
    }
} elseif ($table == 'subjects') {
    if ($search) {
        $stmt = $conn->prepare("SELECT * FROM subjects WHERE subject_code LIKE ? OR subject_name LIKE ? ORDER BY id");
        $s = "%$search%";
        $stmt->bind_param("ss", $s, $s);
        $stmt->execute();
        $results = $stmt->get_result();
    } else {
        $results = $conn->query("SELECT * FROM subjects ORDER BY id");
    }
} elseif ($table == 'grades') {
    if ($search) {
        // SECURE: Using prepared statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT g.*, s.full_name, sub.subject_name FROM grades g 
                                 JOIN students s ON g.student_id = s.id 
                                 JOIN subjects sub ON g.subject_id = sub.id 
                                 WHERE s.full_name LIKE ? OR sub.subject_name LIKE ?
                                 ORDER BY g.id");
        $searchParam = "%$search%";
        $stmt->bind_param("ss", $searchParam, $searchParam);
        $stmt->execute();
        $results = $stmt->get_result();
    } else {
        $results = $conn->query("SELECT g.*, s.full_name, sub.subject_name FROM grades g 
                                 JOIN students s ON g.student_id = s.id 
                                 JOIN subjects sub ON g.subject_id = sub.id 
                                 ORDER BY g.id");
    }
}

// Get students and subjects for dropdown
$students = $conn->query("SELECT id, full_name FROM students ORDER BY full_name");
$subjects = $conn->query("SELECT id, subject_name FROM subjects ORDER BY subject_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin CRUD - Student Grade System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">ZK</div>
                <h3>ZachzakanNgKaalaman<br>School</h3>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-item">
                    <span>Student Login</span>
                </a>
                <a href="admin.php" class="nav-item active">
                    <span>Admin CRUD</span>
                </a>
                <a href="admin.php?logout=1" class="nav-item">
                    <span>Admin Logout</span>
                </a>
            </nav>
        </div>

        <div class="admin-content">
            <h1 style="margin-bottom: 20px; color: #2d3748;">Admin Panel - CRUD Operations</h1>
            
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="tabs">
                <a href="?table=students" class="tab <?php echo $table == 'students' ? 'active' : ''; ?>">👤 Students</a>
                <a href="?table=subjects" class="tab <?php echo $table == 'subjects' ? 'active' : ''; ?>">📖 Subjects</a>
                <a href="?table=grades" class="tab <?php echo $table == 'grades' ? 'active' : ''; ?>">📊 Grades</a>
            </div>

            <div class="card">
                <h3>➕ Add New <?php echo ucfirst(rtrim($table, 's')); ?></h3>
                <form method="POST">
                    <input type="hidden" name="action" value="create">
                    <div class="form-row">
                        <?php if ($table == 'students'): ?>
                            <input type="text" name="school_id" placeholder="School ID" required>
                            <input type="text" name="full_name" placeholder="Full Name" required>
                            <input type="text" name="course" placeholder="Course">
                            <input type="number" name="age" placeholder="Age">
                            <select name="gender">
                                <option value="">Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        <?php elseif ($table == 'subjects'): ?>
                            <input type="text" name="subject_code" placeholder="Subject Code" required>
                            <input type="text" name="subject_name" placeholder="Subject Name" required>
                        <?php elseif ($table == 'grades'): ?>
                            <select name="student_id" required>
                                <option value="">Select Student</option>
                                <?php while ($s = $students->fetch_assoc()): ?>
                                    <option value="<?php echo $s['id']; ?>"><?php echo $s['full_name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                            <select name="subject_id" required>
                                <option value="">Select Subject</option>
                                <?php while ($sub = $subjects->fetch_assoc()): ?>
                                    <option value="<?php echo $sub['id']; ?>"><?php echo $sub['subject_name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                            <input type="number" name="grade" step="0.01" min="1" max="5" placeholder="Grade (1.00-5.00)" required>
                        <?php endif; ?>
                        <button type="submit">Add</button>
                    </div>
                </form>
            </div>

            <div class="card">
                <form method="GET" class="form-row">
                    <input type="hidden" name="table" value="<?php echo $table; ?>">
                    <input type="text" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit">🔍 Search</button>
                    <?php if ($search): ?>
                        <a href="?table=<?php echo $table; ?>" class="btn" style="background: #e2e8f0; color: #4a5568;">Clear</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="card">
                <h3>📋 <?php echo ucfirst($table); ?> List</h3>
                <table>
                    <thead>
                        <tr>
                            <?php if ($table == 'students'): ?>
                                <th>ID</th><th>School ID</th><th>Full Name</th><th>Course</th><th>Age</th><th>Gender</th><th>Actions</th>
                            <?php elseif ($table == 'subjects'): ?>
                                <th>ID</th><th>Subject Code</th><th>Subject Name</th><th>Actions</th>
                            <?php elseif ($table == 'grades'): ?>
                                <th>ID</th><th>Student</th><th>Subject</th><th>Grade</th><th>Actions</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($results->num_rows > 0): ?>
                            <?php while ($row = $results->fetch_assoc()): ?>
                                <tr>
                                    <?php if ($table == 'students'): ?>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['school_id']); ?></td>
                                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['course']); ?></td>
                                        <td><?php echo $row['age']; ?></td>
                                        <td><?php echo $row['gender']; ?></td>
                                    <?php elseif ($table == 'subjects'): ?>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['subject_code']); ?></td>
                                        <td><?php echo htmlspecialchars($row['subject_name']); ?></td>
                                    <?php elseif ($table == 'grades'): ?>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['subject_name']); ?></td>
                                        <td><?php echo number_format($row['grade'], 2); ?></td>
                                    <?php endif; ?>
                                    <td>
                                        <button class="btn-edit" onclick="openEdit(<?php echo htmlspecialchars(json_encode($row)); ?>)">Edit</button>
                                        <form method="POST" style="display:inline" onsubmit="return confirm('Delete this record?')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                            <button type="submit" class="btn-delete">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" style="text-align: center; color: #718096;">No records found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="footer">
                <strong>Activity 6:</strong> CRUD with Search | 
                <strong>Name:</strong> Arevalo, Zach Alfred M. | 
                <strong>Section:</strong> IT2R1
            </div>
        </div>
    </div>

    <div id="editModal" class="modal">
        <div class="modal-content">
            <h3>✏️ Edit Record</h3>
            <form method="POST" id="editForm">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" id="edit_id">
                
                <?php if ($table == 'students'): ?>
                    <input type="text" name="school_id" id="edit_school_id" placeholder="School ID" required>
                    <input type="text" name="full_name" id="edit_full_name" placeholder="Full Name" required>
                    <input type="text" name="course" id="edit_course" placeholder="Course">
                    <input type="number" name="age" id="edit_age" placeholder="Age">
                    <select name="gender" id="edit_gender">
                        <option value="">Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                <?php elseif ($table == 'subjects'): ?>
                    <input type="text" name="subject_code" id="edit_subject_code" placeholder="Subject Code" required>
                    <input type="text" name="subject_name" id="edit_subject_name" placeholder="Subject Name" required>
                <?php elseif ($table == 'grades'): ?>
                    <input type="number" name="student_id" id="edit_student_id" placeholder="Student ID" required>
                    <input type="number" name="subject_id" id="edit_subject_id" placeholder="Subject ID" required>
                    <input type="number" name="grade" id="edit_grade" step="0.01" min="1" max="5" placeholder="Grade" required>
                <?php endif; ?>
                
                <div class="modal-buttons">
                    <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn-save">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEdit(data) {
            document.getElementById('edit_id').value = data.id;
            
            <?php if ($table == 'students'): ?>
                document.getElementById('edit_school_id').value = data.school_id;
                document.getElementById('edit_full_name').value = data.full_name;
                document.getElementById('edit_course').value = data.course || '';
                document.getElementById('edit_age').value = data.age || '';
                document.getElementById('edit_gender').value = data.gender || '';
            <?php elseif ($table == 'subjects'): ?>
                document.getElementById('edit_subject_code').value = data.subject_code;
                document.getElementById('edit_subject_name').value = data.subject_name;
            <?php elseif ($table == 'grades'): ?>
                document.getElementById('edit_student_id').value = data.student_id;
                document.getElementById('edit_subject_id').value = data.subject_id;
                document.getElementById('edit_grade').value = data.grade;
            <?php endif; ?>
            
            document.getElementById('editModal').classList.add('show');
        }
        
        function closeModal() {
            document.getElementById('editModal').classList.remove('show');
        }
        
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>
</body>
</html>

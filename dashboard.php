<?php
// Dashboard - Activity 6
// Arevalo, Zach Alfred M. (IT2R1)

require_once 'config/database.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: index.php');
    exit();
}

$student_id = $_SESSION['student_id'];
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search) {
    $stmt = $conn->prepare("SELECT s.subject_name, s.subject_code, g.grade 
                            FROM grades g 
                            JOIN subjects s ON g.subject_id = s.id 
                            WHERE g.student_id = ? AND (s.subject_name LIKE ? OR s.subject_code LIKE ?)
                            ORDER BY s.subject_code");
    $searchTerm = "%$search%";
    $stmt->bind_param("iss", $student_id, $searchTerm, $searchTerm);
} else {
    $stmt = $conn->prepare("SELECT s.subject_name, s.subject_code, g.grade 
                            FROM grades g 
                            JOIN subjects s ON g.subject_id = s.id 
                            WHERE g.student_id = ? 
                            ORDER BY s.subject_code");
    $stmt->bind_param("i", $student_id);
}
$stmt->execute();
$grades = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Grade System</title>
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
                <a href="dashboard.php" class="nav-item active">
                    <span>Subjects Enrolled</span>
                </a>
            </nav>
        </div>

        <div class="main-content">
            <div class="top-bar">
                <span style="font-weight: 600; color: #3182ce;">Welcome, Student!</span>
                <a href="logout.php" class="logout-btn">Log out</a>
            </div>

            <form method="GET" class="search-box">
                <input type="text" name="search" placeholder="Search for a Subject!" value="<?php echo htmlspecialchars($search); ?>">
            </form>

            <div class="content-grid">
                <div class="grades-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Subject Code</th>
                                <th>Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($grades->num_rows > 0): ?>
                                <?php while ($row = $grades->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <div class="subject-cell">
                                                <div class="subject-icon">📘</div>
                                                <?php echo htmlspecialchars($row['subject_name']); ?>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['subject_code']); ?></td>
                                        <td><?php echo number_format($row['grade'], 2); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" style="text-align: center; color: #718096;">No subjects found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="profile-card">
                    <div class="student-id"><?php echo htmlspecialchars($_SESSION['school_id']); ?></div>
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['full_name']); ?>&background=random&size=100" class="profile-img" alt="Profile">
                    <h3 class="profile-name"><?php echo htmlspecialchars(strtoupper($_SESSION['full_name'])); ?></h3>
                    <p class="profile-course"><?php echo htmlspecialchars($_SESSION['course']); ?></p>
                    <p class="profile-course">Student</p>
                    
                    <div class="profile-info">
                        <h4>About</h4>
                        <div class="info-row">
                            <label>Age</label>
                            <span><?php echo $_SESSION['age'] ?? 'N/A'; ?></span>
                        </div>
                        <div class="info-row">
                            <label>Gender</label>
                            <span><?php echo $_SESSION['gender'] ?? 'N/A'; ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer">
                <strong>Activity 6:</strong> Authentication System | 
                <strong>Name:</strong> Arevalo, Zach Alfred M. | 
                <strong>Section:</strong> IT2R1
            </div>
        </div>
    </div>
</body>
</html>

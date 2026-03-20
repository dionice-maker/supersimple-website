<?php
include 'db_connect.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Hakikisha student ame-login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'students') {
    header("Location: login.php");
    exit;
}

$full_name  = $_SESSION['full_name'];
$student_id = $_SESSION['student_id'];
$username   = $_SESSION['username'];
?>

<?php include 'header.php'; ?>

<h2>Student Dashboard</h2>
<p style="text-align:center;">Welcome, <?php echo htmlspecialchars($full_name); ?> (<?php echo htmlspecialchars($student_id); ?>)</p>

<!-- Logout button -->
<div style="text-align:center; margin:15px;">
    <a href="logout.php" style="background:#cc0000; color:white; padding:8px 15px; border-radius:5px; text-decoration:none;">
        🚪 Logout
    </a>
</div>
<div class="dashboard-container">
    <div class="card">
        <h3>Request Clearance</h3>
        <p>Submit a new clearance request.</p>
        <a href="request_clearance.php">Open ▶</a>
    </div>

    <div class="card">
        <h3>Clearance Status</h3>
        <p>Track approval status from all departments.</p>
        <a href="clearance_status.php">Check ▶</a>
    </div>

    <div class="card">
        <h3>My Profile</h3>
        <p>View or update your student information.</p>
        <a href="profile.php">View ▶</a>
    </div>
</div>

<?php include 'footer.php'; ?>

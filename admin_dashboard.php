<?php
include 'db_connect.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Hakikisha admin ame-login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$full_name = $_SESSION['full_name'];
$username  = $_SESSION['username'];
?>

<?php include 'header.php'; ?>

<h2>Admin Dashboard</h2>
<p style="text-align:center;">Welcome, <?php echo htmlspecialchars($full_name); ?> (<?php echo htmlspecialchars($username); ?>)</p>

<!-- Logout button -->
<div style="text-align:center; margin:15px;">
    <a href="logout.php" style="background:#cc0000; color:white; padding:8px 15px; border-radius:5px; text-decoration:none;">
        🚪 Logout
    </a>
</div>

<div class="dashboard-container">
    <div class="card">
        <h3>Manage Departments</h3>
        <p>Add, edit, or remove departments in the system.</p>
        <a href="manage_departments.php">Open ▶</a>
    </div>

    <div class="card">
        <h3>Manage Officers</h3>
        <p>Create and manage department officer accounts.</p>
        <a href="manage_officers.php">Open ▶</a>
    </div>

    <div class="card">
        <h3>View Students</h3>
        <p>See registered students and their clearance activity.</p>
        <a href="view_students.php">Open ▶</a>
    </div>

    <div class="card">
        <h3>Clearance Reports</h3>
        <p>View system-wide clearance statistics and reports.</p>
        <a href="admin_reports.php">Open ▶</a>
    </div>

    <div class="card">
        <h3>System Settings</h3>
        <p>Configure system roles, security, and preferences.</p>
        <a href="system_settings.php">Open ▶</a>
    </div>
</div>

<?php include 'footer.php'; ?>

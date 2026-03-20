<?php
include 'db_connect.php';
session_start();

// Only department officer allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'department_officers') {
    header("Location: login.php");
    exit;
}

$officer_name = $_SESSION['full_name'];
$department_id = $_SESSION['department_id'];

// Get department name
$dept = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT department_name FROM departments WHERE id='$department_id'
"));
$department_name = $dept ? $dept['department_name'] : "Unknown";

include 'header.php';
?>

<h2>Department Officer Dashboard</h2>

<div style="margin-bottom:20px;">
    <p><strong>Welcome:</strong> <?php echo htmlspecialchars($officer_name); ?></p>
    <p><strong>Your Department:</strong> <?php echo htmlspecialchars($department_name); ?></p>
</div>

<!-- DASHBOARD MENU -->
<div style="display:flex; flex-wrap:wrap; gap:20px;">

    

    <!-- Clearance Requests -->
    <a href="officer_clearance_requests.php" 
       style="padding:20px; background:#00695c; color:white; text-decoration:none; border-radius:6px; width:250px; text-align:center;">
        Clearance Requests
    </a>

    <!-- Approved Clearances -->
    <a href="officer_approved.php" 
       style="padding:20px; background:#2e7d32; color:white; text-decoration:none; border-radius:6px; width:250px; text-align:center;">
        Approved Clearances
    </a>

    <!-- Rejected Clearances -->
    <a href="officer_rejected.php" 
       style="padding:20px; background:#c62828; color:white; text-decoration:none; border-radius:6px; width:250px; text-align:center;">
        Rejected Clearances
    </a>

    <!-- Pending Clearances -->
    <a href="officer_pending.php" 
       style="padding:20px; background:#ff8f00; color:white; text-decoration:none; border-radius:6px; width:250px; text-align:center;">
        Pending Clearances
    </a>

    <!-- Profile Settings -->
    <a href="officer_profile.php" 
       style="padding:20px; background:#5e35b1; color:white; text-decoration:none; border-radius:6px; width:250px; text-align:center;">
        Profile Settings
    </a>

    <!-- Logout -->
    <a href="logout.php" 
       style="padding:20px; background:#424242; color:white; text-decoration:none; border-radius:6px; width:250px; text-align:center;">
        Logout
    </a>

</div>

<?php include 'footer.php'; ?>

<?php
include 'db_connect.php';
session_start();

// Only student allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'department_officers') {
    header("Location: login.php");
    exit;
}

$student_id    = $_SESSION['id'] ?? 0;
$department_id = $_SESSION['department_id'] ?? 0;
$message       = "";

/* ------------------------------------
   HANDLE PASSWORD CHANGE
------------------------------------ */
if (isset($_POST['change_password'])) {
    $current_password = mysqli_real_escape_string($conn, $_POST['current_password']);
    $new_password     = mysqli_real_escape_string($conn, $_POST['new_password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    $student_q = mysqli_query($conn, "SELECT * FROM users WHERE id='$department_id' AND role='department_officers'");
    $student   = mysqli_fetch_assoc($student_q);

    if ($student && password_verify($current_password, $student['password'])) {
        if ($new_password === $confirm_password) {
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE users SET password='$hashed' WHERE id='$department_id'");
            $message = "✅ Password updated successfully!";
        } else {
            $message = "❌ New passwords do not match!";
        }
    } else {
        $message = "❌ Current password is incorrect!";
    }
}

/* ------------------------------------
   GET STUDENT BASIC INFO (users table)
------------------------------------ */
$user_q = mysqli_query($conn, "SELECT * FROM users WHERE  role='department_officers'");
$user   = mysqli_fetch_assoc($user_q);

$full_name = $user ? $user['full_name'] : "Unknown";
$username  = $user ? $user['username']  : "Unknown";

/* ------------------------------------
   GET DEPARTMENT NAME (departments table)
------------------------------------ */
$dept_q = mysqli_query($conn, "SELECT department_name FROM departments WHERE id='$department_id'");
$dept   = mysqli_fetch_assoc($dept_q);

$department_name = $dept ? $dept['department_name'] : "Unknown";

include 'header.php';
?>

<h2>Student Profile</h2>

<div style="margin-bottom:20px;">
    <p><strong>Welcome:</strong> <?php echo htmlspecialchars($full_name); ?></p>
    <p><strong>Your Department:</strong> <?php echo htmlspecialchars($department_name); ?></p>
</div>

<?php if ($message != "") { ?>
    <p style="font-weight:bold; color:<?php echo (strpos($message,'✅')!==false)?'green':'red'; ?>;">
        <?php echo $message; ?>
    </p>
<?php } ?>

<table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse; margin-bottom:20px;">
    <tr><th>Full Name</th><td><?php echo htmlspecialchars($full_name); ?></td></tr>
    <tr><th>Username</th><td><?php echo htmlspecialchars($username); ?></td></tr>
    <tr><th>Department</th><td><?php echo htmlspecialchars($department_name); ?></td></tr>
</table>

<h3>Change Password</h3>
<form method="POST" style="max-width:400px;">
    <label><strong>Current Password:</strong></label>
    <input type="password" name="current_password" required>

    <label><strong>New Password:</strong></label>
    <input type="password" name="new_password" required>

    <label><strong>Confirm New Password:</strong></label>
    <input type="password" name="confirm_password" required>

    <button type="submit" name="change_password" style="margin-top:10px;">Update Password</button>
</form>

<div style="margin-top:20px;">
    <a href="officer_dashboard.php">⬅ Back to Dashboard</a>
</div>

<?php include 'footer.php'; ?>

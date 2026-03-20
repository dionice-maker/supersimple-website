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

$message = "";
$user_id    = $_SESSION['user_id'];
$student_id = $_SESSION['student_id'];
$full_name  = $_SESSION['full_name'];
$username   = $_SESSION['username'];

// Update profile
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $new_username  = mysqli_real_escape_string($conn, $_POST['username']);

    $sql = "UPDATE users SET full_name='$new_full_name', username='$new_username' WHERE id='$user_id'";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['full_name'] = $new_full_name;
        $_SESSION['username']  = $new_username;
        $message = "✅ Profile updated successfully!";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}
?>

<?php include 'header.php'; ?>
<h2>My Profile</h2>

<div class="form-container">
    <form method="POST" class="form-box">
        <label>Student ID:</label>
        <input type="text" value="<?php echo htmlspecialchars($student_id); ?>" readonly>

        <label>Full Name:</label>
        <input type="text" name="full_name" value="<?php echo htmlspecialchars($full_name); ?>" required>

        <label>Username:</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" required>

        <button type="submit">Update Profile ▶</button>
    </form>
</div>

<p class="message"><?php echo $message; ?></p>
<?php include 'footer.php'; ?>

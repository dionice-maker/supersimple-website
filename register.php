<?php
include 'db_connect.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id   = mysqli_real_escape_string($conn, $_POST['student_id']);
    $full_name    = mysqli_real_escape_string($conn, $_POST['full_name']);
    $username     = mysqli_real_escape_string($conn, $_POST['username']);
    $password     = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);
    $role         = mysqli_real_escape_string($conn, $_POST['role']);
    $class        = mysqli_real_escape_string($conn, $_POST['class']);
    $year         = mysqli_real_escape_string($conn, $_POST['year']);

    // Restriction: only allow student role from this form
    if ($role !== 'students') {
        $message = "❌ You can only register as a Student. Admins and Officers are added by the system administrator.";
    } else {
        $sql = "INSERT INTO users (student_id, full_name, username, password, phone_number, role, class, year) 
                VALUES ('$student_id', '$full_name', '$username', '$password', '$phone_number', '$role', '$class', '$year')";

        if (mysqli_query($conn, $sql)) {
            $message = "✅ Registration successful! Please <a href='login.php'>login</a>.";
        } else {
            $message = "❌ Error: " . mysqli_error($conn);
        }
    }
}
?>

<?php include 'header.php'; ?>
<h2>Student Registration</h2>

<div class="form-container">
    <form method="POST" class="form-box">
        <label>Student ID:</label>
        <input type="text" name="student_id" required>

        <label>Full Name:</label>
        <input type="text" name="full_name" required>

        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Phone Number:</label>
        <input type="text" name="phone_number" placeholder="2557XXXXXXXX" required>

        <label>Class:</label>
        <input type="text" name="class" placeholder="e.g. BCS 1" required>

        <label>Year:</label>
        <input type="text" name="year" placeholder="e.g. 2025" required>

        <label>Role:</label>
        <select name="role" required>
            <option value="students">Student</option>
            <!-- Admin and Officers cannot register here -->
        </select>

        <button type="submit">Register ▶</button>
    </form>
</div>

<p class="message"><?php echo $message; ?></p>
<?php include 'footer.php'; ?>

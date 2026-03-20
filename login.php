<?php
include 'db_connect.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['student_id'] = $user['student_id'];
            $_SESSION['full_name']  = $user['full_name'];
            $_SESSION['username']   = $user['username'];
            $_SESSION['role']       = $user['role'];
            $_SESSION['department_id'] = $user['department_id'];

            // Redirect based on role
            if ($user['role'] == 'students') {
                header("Location: student_dashboard.php");
            } elseif ($user['role'] == 'department_officers') {
                header("Location: officer_dashboard.php");
            } elseif ($user['role'] == 'admin') {
                header("Location: admin_dashboard.php");
            }
            exit;
        } else {
            $message = "❌ Invalid password.";
        }
    } else {
        $message = "❌ No user found with that username.";
    }
}
?>

<?php include 'header.php'; ?>
<h2 style="color:#003366; text-align:center; margin-top:20px;">Login</h2>

<div style="display:flex; justify-content:center; margin-top:30px;">
    <form method="POST" style="background:white; padding:25px; border-radius:10px; box-shadow:0 0 15px #aaa; width:400px;">
        <label>Username:</label><br>
        <input type="text" name="username" required style="width:100%; padding:8px; margin:10px 0;"><br>

        <label>Password:</label><br>
        <input type="password" name="password" required style="width:100%; padding:8px; margin:10px 0;"><br>

        <button type="submit" style="background:#003366; color:white; padding:10px 20px; border:none; border-radius:5px; font-weight:bold;">
            Login ▶
        </button>
    </form>
</div>

<!-- Register button -->
<div style="text-align:center; margin-top:20px;">
    <p>New user? <a href="register.php" style="color:#003366; font-weight:bold;">Register here ▶</a></p>
</div>

<p style="text-align:center; margin-top:20px; color:red;"><?php echo $message; ?></p>
<?php include 'footer.php'; ?>

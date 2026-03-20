<?php
include 'db_connect.php';
session_start();

// Only admin allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";

/* ------------------------------------
   SAVE SETTINGS
------------------------------------ */
if (isset($_POST['save_settings'])) {

    $system_name = mysqli_real_escape_string($conn, $_POST['system_name']);
    $system_email = mysqli_real_escape_string($conn, $_POST['system_email']);
    $academic_year = mysqli_real_escape_string($conn, $_POST['academic_year']);
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);
    $clearance_rule = mysqli_real_escape_string($conn, $_POST['clearance_rule']);

    // Helper function to update or insert
    function save_setting($key, $value, $conn) {
        $check = mysqli_query($conn, "SELECT id FROM system_settings WHERE setting_key='$key' LIMIT 1");
        if (mysqli_num_rows($check) > 0) {
            mysqli_query($conn, "UPDATE system_settings SET setting_value='$value' WHERE setting_key='$key'");
        } else {
            mysqli_query($conn, "INSERT INTO system_settings (setting_key, setting_value) VALUES ('$key', '$value')");
        }
    }

    save_setting("system_name", $system_name, $conn);
    save_setting("system_email", $system_email, $conn);
    save_setting("academic_year", $academic_year, $conn);
    save_setting("semester", $semester, $conn);
    save_setting("clearance_rule", $clearance_rule, $conn);

    $message = "✅ Settings saved successfully!";
}

/* ------------------------------------
   LOAD SETTINGS
------------------------------------ */
function get_setting($key, $conn) {
    $q = mysqli_query($conn, "SELECT setting_value FROM system_settings WHERE setting_key='$key' LIMIT 1");
    if (mysqli_num_rows($q) > 0) {
        return mysqli_fetch_assoc($q)['setting_value'];
    }
    return "";
}

$system_name = get_setting("system_name", $conn);
$system_email = get_setting("system_email", $conn);
$academic_year = get_setting("academic_year", $conn);
$semester = get_setting("semester", $conn);
$clearance_rule = get_setting("clearance_rule", $conn);

include 'header.php';
?>

<h2>System Settings</h2>

<?php if ($message != "") { ?>
    <p style="color:green; font-weight:bold;"><?php echo $message; ?></p>
<?php } ?>

<form method="POST" style="max-width:600px;">

    <label><strong>System Name:</strong></label>
    <input type="text" name="system_name" value="<?php echo htmlspecialchars($system_name); ?>" required>

    <label><strong>System Email:</strong></label>
    <input type="email" name="system_email" value="<?php echo htmlspecialchars($system_email); ?>" required>

    <label><strong>Academic Year:</strong></label>
    <input type="text" name="academic_year" value="<?php echo htmlspecialchars($academic_year); ?>" placeholder="2024/2025" required>

    <label><strong>Semester:</strong></label>
    <select name="semester" required>
        <option value="">-- Select --</option>
        <option value="Semester 1" <?php if($semester=="Semester 1") echo "selected"; ?>>Semester 1</option>
        <option value="Semester 2" <?php if($semester=="Semester 2") echo "selected"; ?>>Semester 2</option>
        <option value="Trimester" <?php if($semester=="Trimester") echo "selected"; ?>>Trimester</option>
    </select>

    <label><strong>Clearance Rule:</strong></label>
    <textarea name="clearance_rule" rows="4" required><?php echo htmlspecialchars($clearance_rule); ?></textarea>

    <button type="submit" name="save_settings" style="margin-top:15px;">Save Settings</button>
</form>

<div style="margin-top:20px;">
    <a href="admin_dashboard.php">⬅ Back to Dashboard</a>
</div>

<?php include 'footer.php'; ?>

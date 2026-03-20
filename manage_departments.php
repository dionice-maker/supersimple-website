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

$message = "";

// Add Department
if (isset($_POST['add_department'])) {
    $department_name = mysqli_real_escape_string($conn, $_POST['department_name']);
    $sql = "INSERT INTO departments (department_name) VALUES ('$department_name')";
    if (mysqli_query($conn, $sql)) {
        $message = "✅ Department added successfully!";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}

// Update Department
if (isset($_POST['update_department'])) {
    $dept_id = intval($_POST['dept_id']);
    $department_name = mysqli_real_escape_string($conn, $_POST['department_name']);
    $sql = "UPDATE departments SET department_name='$department_name' WHERE id='$dept_id'";
    if (mysqli_query($conn, $sql)) {
        $message = "✅ Department updated successfully!";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}

// Delete Department
if (isset($_POST['delete_department'])) {
    $dept_id = intval($_POST['dept_id']);
    $sql = "DELETE FROM departments WHERE id='$dept_id'";
    if (mysqli_query($conn, $sql)) {
        $message = "✅ Department deleted successfully!";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}

// Fetch all departments
$departments = mysqli_query($conn, "SELECT * FROM departments ORDER BY department_name ASC");
?>

<?php include 'header.php'; ?>
<h2>Manage Departments</h2>
<p class="message"><?php echo $message; ?></p>

<!-- Add Department Form -->
<div class="form-container">
    <form method="POST" class="form-box">
        <label>Department Name:</label>
        <input type="text" name="department_name" required>
        <button type="submit" name="add_department">Add Department ▶</button>
    </form>
</div>

<!-- Departments Table -->
<table>
    <tr>
        <th>ID</th>
        <th>Department Name</th>
        <th>Actions</th>
    </tr>
    <?php if ($departments && mysqli_num_rows($departments) > 0) { ?>
        <?php while ($dept = mysqli_fetch_assoc($departments)) { ?>
            <tr>
                <td><?php echo $dept['id']; ?></td>
                <td><?php echo htmlspecialchars($dept['department_name']); ?></td>
                <td>
                    <!-- Update Form -->
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="dept_id" value="<?php echo $dept['id']; ?>">
                        <input type="text" name="department_name" value="<?php echo htmlspecialchars($dept['department_name']); ?>" required>
                        <button type="submit" name="update_department">Update</button>
                    </form>

                    <!-- Delete Form -->
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="dept_id" value="<?php echo $dept['id']; ?>">
                        <button type="submit" name="delete_department" style="background:red;">Delete</button>
                    </form>
                </td
            </tr>
        <?php } ?>
    <?php } else { ?>
        <tr>
            <td colspan="3" style="text-align:center; color:#555;">No departments found.</td>
        </tr>
    <?php } ?>
</table>

<?php include 'footer.php'; ?>

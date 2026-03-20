<?php
include 'db_connect.php';
session_start();

// Hakikisha user ame-login
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$department_id = isset($_SESSION['department_id']) ? $_SESSION['department_id'] : null;

$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, trim($_GET['q'])) : "";
$filter_department = isset($_GET['department']) ? intval($_GET['department']) : 0;

/* ------------------------------------
   BUILD QUERY BASED ON USER ROLE
------------------------------------ */
$where = "WHERE u.role='students'";

// Search
if ($search != "") {
    $where .= " AND (u.full_name LIKE '%$search%' OR u.username LIKE '%$search%')";
}

// Admin → anaweza kuona departments zote
if ($role == "admin") {
    if ($filter_department > 0) {
        $where .= " AND u.department_id = $filter_department";
    }
}

// Officer → aone wanafunzi wa department yake tu
if ($role == "department_officers") {
    $where .= " AND u.department_id = '$department_id'";
}

/* ------------------------------------
   FETCH STUDENTS FROM USERS TABLE
------------------------------------ */
$students = mysqli_query($conn, "
    SELECT u.id, u.full_name, u.username, d.department_name
    FROM users u
    LEFT JOIN departments d ON u.department_id = d.id
    $where
    ORDER BY u.full_name ASC
");

/* ------------------------------------
   FETCH DEPARTMENTS (Admin only)
------------------------------------ */
$departments = mysqli_query($conn, "SELECT * FROM departments ORDER BY department_name ASC");

include 'header.php';
?>

<h2>View Students</h2>

<!-- SEARCH & FILTER FORM -->
<form method="GET" style="margin-bottom:20px; display:flex; gap:15px; flex-wrap:wrap;">
    <div>
        <label><strong>Search:</strong></label>
        <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>" placeholder="Name or Username">
    </div>

    <?php if ($role == "admin") { ?>
        <div>
            <label><strong>Department:</strong></label>
            <select name="department" onchange="this.form.submit()">
                <option value="0">-- All Departments --</option>
                <?php while ($dept = mysqli_fetch_assoc($departments)) { ?>
                    <option value="<?php echo $dept['id']; ?>"
                        <?php if ($filter_department == $dept['id']) echo "selected"; ?>>
                        <?php echo htmlspecialchars($dept['department_name']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>
    <?php } ?>

    <div>
        <button type="submit">Filter</button>
    </div>
</form>

<!-- STUDENTS TABLE -->
<table border="1" cellpadding="6" cellspacing="0" style="width:100%; border-collapse:collapse;">
    <tr style="background:#f0f0f0;">
        <th>ID</th>
        <th>Full Name</th>
        <th>Username</th>
        
    </tr>

    <?php if ($students && mysqli_num_rows($students) > 0) { ?>
        <?php while ($s = mysqli_fetch_assoc($students)) { ?>
            <tr>
                <td><?php echo $s['id']; ?></td>
                <td><?php echo htmlspecialchars($s['full_name']); ?></td>
                <td><?php echo htmlspecialchars($s['username']); ?></td>
                
            </tr>
        <?php } ?>
    <?php } else { ?>
        <tr>
            <td colspan="4" style="text-align:center; color:#555;">No students found.</td>
        </tr>
    <?php } ?>
</table>

<div style="margin-top:20px;">
    <?php if ($role == "admin") { ?>
        <a href="admin_dashboard.php">⬅ Back to Dashboard</a>
    <?php } else { ?>
        <a href="officer_dashboard.php">⬅ Back to Dashboard</a>
    <?php } ?>
</div>

<?php include 'footer.php'; ?>

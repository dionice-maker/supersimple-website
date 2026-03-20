<?php
include 'db_connect.php';
session_start();

// Only department officer allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'department_officers') {
    header("Location: login.php");
    exit;
}

$department_id = $_SESSION['department_id'];
$search        = isset($_GET['q']) ? mysqli_real_escape_string($conn, trim($_GET['q'])) : "";

/* ------------------------------------
   STEP 1: GET STUDENTS FROM USERS TABLE
------------------------------------ */
$where = "WHERE role='student' AND department_id='$department_id'";

if ($search != "") {
    $where .= " AND (full_name LIKE '%$search%' OR username LIKE '%$search%')";
}

$students_q = mysqli_query($conn, "
    SELECT id, full_name, username, department_id
    FROM users
    $where
    ORDER BY full_name ASC
");

/* ------------------------------------
   STEP 2: LOOP THROUGH STUDENTS AND FETCH DEPARTMENT NAME
------------------------------------ */
$students = [];
if ($students_q && mysqli_num_rows($students_q) > 0) {
    while ($row = mysqli_fetch_assoc($students_q)) {
        $dept_id = $row['department_id'];

        // Get department name
        $dept_q = mysqli_query($conn, "SELECT department_name FROM departments WHERE id='$dept_id'");
        $dept   = mysqli_fetch_assoc($dept_q);

        $students[] = [
            'id'              => $row['id'],
            'full_name'       => $row['full_name'],
            'username'        => $row['username'],
            'department_name' => $dept ? $dept['department_name'] : "Unknown"
        ];
    }
}

/* ------------------------------------
   GET DEPARTMENT NAME (for page title)
------------------------------------ */
$dept = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT department_name FROM departments WHERE id='$department_id'
"));
$department_name = $dept ? $dept['department_name'] : "Unknown";

include 'header.php';
?>

<h2>Students in Your Department</h2>

<p><strong>Department:</strong> <?php echo htmlspecialchars($department_name); ?></p>

<!-- SEARCH FORM -->
<form method="GET" style="margin-bottom:20px;">
    <input type="text" name="q" placeholder="Search student..." 
           value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
</form>

<!-- STUDENTS TABLE -->
<table border="1" cellpadding="6" cellspacing="0" style="width:100%; border-collapse:collapse;">
    <tr style="background:#f0f0f0;">
        <th>ID</th>
        <th>Full Name</th>
        <th>Username</th>
        <th>Department</th>
    </tr>

    <?php if (!empty($students)) { ?>
        <?php foreach ($students as $s) { ?>
            <tr>
                <td><?php echo $s['id']; ?></td>
                <td><?php echo htmlspecialchars($s['full_name']); ?></td>
                <td><?php echo htmlspecialchars($s['username']); ?></td>
                <td><?php echo htmlspecialchars($s['department_name']); ?></td>
            </tr>
        <?php } ?>
    <?php } else { ?>
        <tr>
            <td colspan="4" style="text-align:center; color:#555;">No students found.</td>
        </tr>
    <?php } ?>
</table>

<div style="margin-top:20px;">
    <a href="officer_dashboard.php">⬅ Back to Dashboard</a>
</div>

<?php include 'footer.php'; ?>

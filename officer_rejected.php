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
   STEP 1: GET REJECTED CLEARANCE REQUESTS
------------------------------------ */
$requests_q = mysqli_query($conn, "
    SELECT id AS request_id, student_id, department_id, status, request_date, reason
    FROM clearance_requests
    WHERE department_id='$department_id' AND status='Rejected'
    ORDER BY id DESC
");

/* ------------------------------------
   STEP 2: LOOP THROUGH REQUESTS AND FETCH STUDENT INFO + DEPARTMENT NAME
------------------------------------ */
$requests = [];
if ($requests_q && mysqli_num_rows($requests_q) > 0) {
    while ($row = mysqli_fetch_assoc($requests_q)) {
        $student_id = $row['student_id'];
        $dept_id    = $row['department_id'];

        // Get student info (from users table)
        $student_q = mysqli_query($conn, "SELECT full_name, username FROM users WHERE  role='students'");
        $student   = mysqli_fetch_assoc($student_q);

        // Get department name (from departments table)
        $dept_q = mysqli_query($conn, "SELECT department_name FROM departments WHERE id='$dept_id'");
        $dept   = mysqli_fetch_assoc($dept_q);

        $requests[] = [
            'request_id'      => $row['request_id'],
            'status'          => $row['status'],
            'request_date'    => $row['request_date'],
            'reason'          => $row['reason'],
            'student_id'      => $student_id,
            'full_name'       => $student ? $student['full_name'] : "Unknown",
            'username'        => $student ? $student['username'] : "Unknown",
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

<h2>Rejected Clearance Requests – <?php echo htmlspecialchars($department_name); ?></h2>

<!-- SEARCH FORM -->
<form method="GET" style="margin-bottom:20px;">
    <input type="text" name="q" placeholder="Search student..." 
           value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
</form>

<!-- REJECTED REQUESTS TABLE -->
<table border="1" cellpadding="6" cellspacing="0" style="width:100%; border-collapse:collapse;">
    <tr style="background:#ffebee;">
        <th>ID</th>
        <th>Student Name</th>
        <th>Username</th>
        <th>Department (Clearance Applied)</th>
        <th>Status</th>
        <th>Reason</th>
    </tr>

    <?php if (!empty($requests)) { ?>
        <?php foreach ($requests as $r) { 
            // Apply search filter manually
            if ($search != "" && stripos($r['full_name'], $search) === false && stripos($r['username'], $search) === false) {
                continue;
            }
        ?>
            <tr>
                <td><?php echo $r['request_id']; ?></td>
                <td><?php echo htmlspecialchars($r['full_name']); ?></td>
                <td><?php echo htmlspecialchars($r['username']); ?></td>
                <td><?php echo htmlspecialchars($r['department_name']); ?></td>
                <td><span style="color:red; font-weight:bold;">Rejected</span></td>
                <td><?php echo htmlspecialchars($r['reason']); ?></td>
            </tr>
        <?php } ?>
    <?php } else { ?>
        <tr>
            <td colspan="6" style="text-align:center; color:#555;">No rejected requests found.</td>
        </tr>
    <?php } ?>
</table>

<div style="margin-top:20px;">
    <a href="officer_dashboard.php">⬅ Back to Dashboard</a>
</div>

<?php include 'footer.php'; ?>

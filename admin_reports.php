<?php
include 'db_connect.php';
session_start();

// Only admin allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";

// ==============================
// HANDLE FINAL CONFIRMATION
// ==============================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['final_confirm'])) {
    // Update all requests with status 'Approved' to final_confirmed = 1
    $update_sql = "UPDATE clearance_requests 
                   SET final_confirmed = 1 
                   WHERE status='Approved' AND (final_confirmed IS NULL OR final_confirmed=0)";
    
    if (mysqli_query($conn, $update_sql)) {
        $message = "✅ All approved students have been finally confirmed!";
    } else {
        $message = "❌ Error confirming students: " . mysqli_error($conn);
    }
}

// Filters
$search = isset($_GET['q']) ? mysqli_real_escape_string($conn, trim($_GET['q'])) : "";
$filter_status = isset($_GET['status']) ? mysqli_real_escape_string($conn, trim($_GET['status'])) : "";
$filter_department = isset($_GET['department']) ? intval($_GET['department']) : 0;

/* ------------------------------------
   STEP 1: GET ALL CLEARANCE REQUESTS
------------------------------------ */
$where = "WHERE 1=1";
if ($filter_status != "") {
    $where .= " AND status='$filter_status'";
}
if ($filter_department > 0) {
    $where .= " AND department_id='$filter_department'";
}

$requests_q = mysqli_query($conn, "
    SELECT id AS request_id, student_id, department_id, status, request_date, reason, final_confirmed
    FROM clearance_requests
    $where
    ORDER BY request_date DESC
");

/* ------------------------------------
   STEP 2: LOOP THROUGH REQUESTS AND FETCH USER + DEPARTMENT INFO
------------------------------------ */
$requests = [];
if ($requests_q && mysqli_num_rows($requests_q) > 0) {
    while ($row = mysqli_fetch_assoc($requests_q)) {
        $student_id = $row['student_id'];
        $dept_id    = $row['department_id'];

        // Get student info
        $student_q = mysqli_query($conn, "SELECT full_name, username FROM users WHERE role='students' ");
        $student   = mysqli_fetch_assoc($student_q);

        // Get department info
        $dept_q = mysqli_query($conn, "SELECT department_name FROM departments WHERE id='$dept_id'");
        $dept   = mysqli_fetch_assoc($dept_q);

        // Apply search filter manually
        if ($search != "" && $student) {
            if (stripos($student['full_name'], $search) === false && stripos($student['username'], $search) === false) {
                continue;
            }
        }

        $requests[] = [
            'request_id'      => $row['request_id'],
            'status'          => $row['status'],
            'request_date'    => $row['request_date'],
            'reason'          => $row['reason'],
            'full_name'       => $student ? $student['full_name'] : "Unknown",
            'username'        => $student ? $student['username'] : "Unknown",
            'department_name' => $dept ? $dept['department_name'] : "Unknown",
            'final_confirmed' => $row['final_confirmed']
        ];
    }
}

/* ------------------------------------
   STEP 3: LOAD DEPARTMENTS FOR FILTER
------------------------------------ */
$departments = mysqli_query($conn, "SELECT * FROM departments ORDER BY department_name ASC");

include 'header.php';
?>

<h2>All Clearance Requests Report</h2>

<p class="message" style="color:green; font-weight:bold;"><?php echo $message; ?></p>

<!-- FILTER FORM -->
<form method="GET" style="margin-bottom:20px; display:flex; gap:15px; flex-wrap:wrap;">
    <div>
        <label><strong>Search:</strong></label>
        <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>" placeholder="Name or Username">
    </div>

    <div>
        <label><strong>Status:</strong></label>
        <select name="status" onchange="this.form.submit()">
            <option value="">-- All --</option>
            <option value="Approved" <?php if($filter_status=='Approved') echo 'selected'; ?>>Approved</option>
            <option value="Pending" <?php if($filter_status=='Pending') echo 'selected'; ?>>Pending</option>
            <option value="Rejected" <?php if($filter_status=='Rejected') echo 'selected'; ?>>Rejected</option>
        </select>
    </div>

    <div>
        <label><strong>Department:</strong></label>
        <select name="department" onchange="this.form.submit()">
            <option value="0">-- All Departments --</option>
            <?php while ($dept = mysqli_fetch_assoc($departments)) { ?>
                <option value="<?php echo $dept['id']; ?>"
                    <?php if ($filter_department == $dept['id']) echo "selected"; ?> >
                    <?php echo htmlspecialchars($dept['department_name']); ?>
                </option>
            <?php } ?>
        </select>
    </div>
</form>

<!-- FINAL CONFIRMATION BUTTON -->
<?php if (!empty($requests)) { 
    $approved_exist = false;
    foreach ($requests as $r) {
        if ($r['status'] == 'Approved' && !$r['final_confirmed']) {
            $approved_exist = true;
            break;
        }
    }
?>
    <?php if ($approved_exist) { ?>
        <form method="POST" style="margin-bottom:15px;">
            <button type="submit" name="final_confirm" 
                style="padding:8px 15px; background:green; color:white; border:none; cursor:pointer;">
                ✅ Final Confirmation of Approved Students
            </button>
        </form>
    <?php } ?>
<?php } ?>

<!-- REPORT TABLE -->
<table border="1" cellpadding="6" cellspacing="0" style="width:100%; border-collapse:collapse;">
    <tr style="background:#f0f0f0;">
        <th>Request ID</th>
        <th>Student Name</th>
        <th>Username</th>
        <th>Clearance Department</th>
        <th>Status</th>
        <th>Reason (if Rejected)</th>
        <th>Request Date</th>
        <th>Final Confirmation</th>
    </tr>

    <?php if (!empty($requests)) { ?>
        <?php foreach ($requests as $r) { ?>
            <tr>
                <td><?php echo $r['request_id']; ?></td>
                <td><?php echo htmlspecialchars($r['full_name']); ?></td>
                <td><?php echo htmlspecialchars($r['username']); ?></td>
                <td><?php echo htmlspecialchars($r['department_name']); ?></td>
                <td>
                    <?php 
                        if ($r['status'] == 'Approved') 
                            echo "<span style='color:green; font-weight:bold;'>Approved</span>";
                        elseif ($r['status'] == 'Rejected') 
                            echo "<span style='color:red; font-weight:bold;'>Rejected</span>";
                        elseif ($r['status'] == 'Pending') 
                            echo "<span style='color:orange; font-weight:bold;'>Pending</span>";
                        else
                            echo "<span style='color:#555;'>Unknown</span>";
                    ?>
                </td>
                <td>
                    <?php echo $r['status']=='Rejected' ? htmlspecialchars($r['reason']) : "-"; ?>
                </td>
                <td><?php echo htmlspecialchars($r['request_date']); ?></td>
                <td>
                    <?php 
                        echo $r['final_confirmed'] ? "<span style='color:blue;font-weight:bold;'>Confirmed</span>" : "Pending";
                    ?>
                </td>
            </tr>
        <?php } ?>
    <?php } else { ?>
        <tr>
            <td colspan="8" style="text-align:center; color:#555;">No clearance requests found.</td>
        </tr>
    <?php } ?>
</table>

<div style="margin-top:20px;">
    <a href="admin_dashboard.php">⬅ Back to Dashboard</a>
</div>

<?php include 'footer.php'; ?>

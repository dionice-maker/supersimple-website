<?php
include 'db_connect.php';
session_start();

// Only department officer allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'department_officers') {
    header("Location: login.php");
    exit;
}

$department_id = $_SESSION['department_id'];
$message = "";

/* ------------------------------------
   HANDLE APPROVE / REJECT ACTION
------------------------------------ */
if (isset($_POST['update_status'])) {
    $request_id = intval($_POST['request_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    $reason     = "";

    if ($new_status == "Rejected") {
        $reason = mysqli_real_escape_string($conn, $_POST['reason']);
    }

    mysqli_query($conn, "
        UPDATE clearance_requests 
        SET status='$new_status', reason='$reason'
        WHERE id='$request_id' AND department_id='$department_id'
    ");

    $message = "✅ Clearance request updated successfully!";
}

/* ------------------------------------
   STEP 1: GET CLEARANCE REQUESTS
------------------------------------ */
$requests_q = mysqli_query($conn, "
    SELECT id AS request_id, student_id, department_id, status, request_date, reason
    FROM clearance_requests
    WHERE department_id='$department_id'
    ORDER BY id DESC
");

/* ------------------------------------
   STEP 2: LOOP THROUGH REQUESTS AND FETCH STUDENT INFO
------------------------------------ */
$requests = [];
if ($requests_q && mysqli_num_rows($requests_q) > 0) {
    while ($row = mysqli_fetch_assoc($requests_q)) {
        $student_id = $row['student_id'];
        $dept_id    = $row['department_id'];

        // Get student info including class and year
        $student_q = mysqli_query($conn, "SELECT full_name, username, class, year 
                                          FROM users 
                                          WHERE student_id='$student_id' AND role='students' LIMIT 1");
        $student   = mysqli_fetch_assoc($student_q);

        // Get department name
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
            'class'           => $student ? $student['class'] : "Unknown",
            'year'            => $student ? $student['year'] : "Unknown",
            'department_name' => $dept ? $dept['department_name'] : "Unknown"
        ];
    }
}

/* ------------------------------------
   GET DEPARTMENT NAME
------------------------------------ */
$dept = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT department_name FROM departments WHERE id='$department_id'
"));
$department_name = $dept ? $dept['department_name'] : "Unknown";

include 'header.php';
?>

<h2>Clearance Requests – <?php echo htmlspecialchars($department_name); ?></h2>

<?php if (!empty($message)) { ?>
    <p style="color:green; font-weight:bold;"><?php echo $message; ?></p>
<?php } ?>

<!-- REQUESTS TABLE -->
<table border="1" cellpadding="6" cellspacing="0" style="width:100%; border-collapse:collapse;">
    <tr style="background:#f0f0f0;">
        <th>ID</th>
        <th>Student Name</th>
        <th>Username</th>
        <th>Class</th>
        <th>Year</th>
        <th>Department (Clearance Applied)</th>
        <th>Status</th>
        <th>Reason (if Rejected)</th>
        <th>Action</th>
    </tr>

    <?php if (!empty($requests)) { ?>
        <?php foreach ($requests as $r) { ?>
            <tr>
                <td><?php echo $r['request_id']; ?></td>
                <td><?php echo htmlspecialchars($r['full_name']); ?></td>
                <td><?php echo htmlspecialchars($r['username']); ?></td>
                <td><?php echo htmlspecialchars($r['class']); ?></td>
                <td><?php echo htmlspecialchars($r['year']); ?></td>
                <td><?php echo htmlspecialchars($r['department_name']); ?></td>
                <td>
                    <?php 
                        if ($r['status'] == 'Approved') 
                            echo "<span style='color:green; font-weight:bold;'>Approved</span>";
                        elseif ($r['status'] == 'Rejected') 
                            echo "<span style='color:red; font-weight:bold;'>Rejected</span>";
                        else 
                            echo "<span style='color:orange; font-weight:bold;'>Pending</span>";
                    ?>
                </td>
                <td><?php echo htmlspecialchars($r['reason']); ?></td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="request_id" value="<?php echo $r['request_id']; ?>">

                        <select name="status" onchange="toggleReason(this, <?php echo $r['request_id']; ?>)">
                            <option value="Pending"  <?php if($r['status']=='Pending')  echo 'selected'; ?>>Pending</option>
                            <option value="Approved" <?php if($r['status']=='Approved') echo 'selected'; ?>>Approved</option>
                            <option value="Rejected" <?php if($r['status']=='Rejected') echo 'selected'; ?>>Rejected</option>
                        </select>

                        <!-- Reason field (hidden unless Rejected) -->
                        <div id="reason_<?php echo $r['request_id']; ?>" style="display:<?php echo ($r['status']=='Rejected')?'block':'none'; ?>; margin-top:5px;">
                            <input type="text" name="reason" placeholder="Enter reason for rejection" value="<?php echo htmlspecialchars($r['reason']); ?>">
                        </div>

                        <button type="submit" name="update_status">Update</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    <?php } else { ?>
        <tr>
            <td colspan="9" style="text-align:center; color:#555;">No clearance requests found.</td>
        </tr>
    <?php } ?>
</table>

<script>
function toggleReason(select, id) {
    var reasonDiv = document.getElementById('reason_' + id);
    if (select.value === 'Rejected') {
        reasonDiv.style.display = 'block';
    } else {
        reasonDiv.style.display = 'none';
    }
}
</script>

<div style="margin-top:20px;">
    <a href="officer_dashboard.php">⬅ Back to Dashboard</a>
</div>

<?php include 'footer.php'; ?>

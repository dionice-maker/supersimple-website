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

$student_id = $_SESSION['student_id'];
$full_name  = $_SESSION['full_name'];

// Fetch clearance requests za mwanafunzi huyu
$sql = "SELECT cr.id, d.department_name, cr.reason, cr.status, cr.request_date
        FROM clearance_requests cr
        JOIN departments d ON cr.department_id = d.id
        WHERE cr.student_id = '$student_id'
        ORDER BY cr.request_date DESC";

$result = mysqli_query($conn, $sql);
?>

<?php include 'header.php'; ?>
<h2>Clearance Status</h2>
<p style="text-align:center;">Tracking clearance requests for <?php echo htmlspecialchars($full_name); ?> (<?php echo htmlspecialchars($student_id); ?>)</p>

<table>
    <tr>
        <th>Department</th>
        <th>Reason</th>
        <th>Status</th>
        <th>Request Date</th>
    </tr>
    <?php if ($result && mysqli_num_rows($result) > 0) { ?>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['department_name']); ?></td>
                <td><?php echo htmlspecialchars($row['reason']); ?></td>
                <td>
                    <?php
                        if ($row['status'] == 'Pending') {
                            echo "<span style='color:orange; font-weight:bold;'>Pending</span>";
                        } elseif ($row['status'] == 'Approved') {
                            echo "<span style='color:green; font-weight:bold;'>Approved</span>";
                        } elseif ($row['status'] == 'Rejected') {
                            echo "<span style='color:red; font-weight:bold;'>Rejected</span>";
                        }
                    ?>
                </td>
                <td><?php echo date("d M Y H:i", strtotime($row['request_date'])); ?></td>
            </tr>
        <?php } ?>
    <?php } else { ?>
        <tr>
            <td colspan="4" style="text-align:center; color:#555;">No clearance requests found.</td>
        </tr>
    <?php } ?>
</table>
<div style="margin-top:20px;"> <a href="student_dashboard.php">⬅ Back to Dashboard</a> </div>
<?php include 'footer.php'; ?>

<?php
include 'db_connect.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Hakikisha student ame-login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'students') {
    header("Location: login.php");
    exit;
}

$message = "";
$student_id = $_SESSION['student_id'];
$full_name  = $_SESSION['full_name'];

// ===============================
// Send SMS using Infobip
// ===============================
function sendSMS($phone, $text) {
    $api_key = "9c16d440ee357b41a75ac14a5cba9008-711adafa-c785-4a2b-874d-0cc2e8db9c17";
    $base_url = "https://z4d1vk.api.infobip.com/sms/2/text/advanced";

    $data = [
        "messages" => [
            [
                "destinations" => [["to" => $phone]],
                "from" => "InfoSMS",
                "text" => $text,
                "notifyUrl" => "https://yourdomain.com/sms_webhook.php"
            ]
        ]
    ];

    $ch = curl_init($base_url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: App $api_key",
        "Content-Type: application/json",
        "Accept: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);

    return $response;
}

// ===============================
// Process Form
// ===============================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $department_id = mysqli_real_escape_string($conn, $_POST['department_id']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);

    $sql = "INSERT INTO clearance_requests (student_id, full_name, department_id, reason) 
            VALUES ('$student_id','$full_name','$department_id','$reason')";
    
    if (mysqli_query($conn, $sql)) {
        // Fetch officer phone
        $officer_q = mysqli_query($conn, "SELECT phone_number FROM users WHERE role='department_officers' AND department_id='$department_id' LIMIT 1");
        $officer = mysqli_fetch_assoc($officer_q);
        $officer_phone = $officer ? $officer['phone_number'] : null;

        if ($officer_phone) {
            // Fetch department name
            $dept_q = mysqli_query($conn, "SELECT department_name FROM departments WHERE id='$department_id' LIMIT 1");
            $dept = mysqli_fetch_assoc($dept_q);
            $dept_name = $dept ? $dept['department_name'] : "selected department";

            $sms_text = "New clearance request from $full_name (ID: $student_id) for $dept_name. Please check the system.";

            sendSMS($officer_phone, $sms_text);
        }

        $message = "✅ Clearance request submitted successfully!";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}

// Fetch departments
$departments = mysqli_query($conn, "SELECT * FROM departments ORDER BY department_name ASC");

// Fetch student's requests and SMS status
$requests = mysqli_query($conn, "SELECT cr.*, d.department_name 
                                FROM clearance_requests cr 
                                LEFT JOIN departments d ON cr.department_id = d.id
                                WHERE cr.student_id='$student_id'
                                ORDER BY cr.request_date DESC");
?>

<?php include 'header.php'; ?>
<h2>Request Clearance</h2>

<div class="form-container">
    <form method="POST" class="form-box">
        <label>Student ID:</label>
        <input type="text" value="<?php echo htmlspecialchars($student_id); ?>" readonly>

        <label>Full Name:</label>
        <input type="text" value="<?php echo htmlspecialchars($full_name); ?>" readonly>

        <label>Department:</label>
        <select name="department_id" required>
            <option value="">-- Select Department --</option>
            <?php while ($dept = mysqli_fetch_assoc($departments)) { ?>
                <option value="<?php echo $dept['id']; ?>"><?php echo htmlspecialchars($dept['department_name']); ?></option>
            <?php } ?>
        </select>

        <label>Reason for Clearance:</label>
        <textarea name="reason" rows="4" required></textarea>

        <button type="submit">Submit Request ▶</button>
    </form>
</div>

<p class="message"><?php echo $message; ?></p>

<div style="margin-top:20px;"> <a href="student_dashboard.php">⬅ Back to Dashboard</a> </div>

<?php include 'footer.php'; ?>

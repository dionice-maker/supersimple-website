<?php
include 'db_connect.php';

// Infobip sends POST JSON
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (isset($data['results'])) {
    foreach ($data['results'] as $msg) {
        $to = $msg['to'];
        $status = $msg['status']['groupName'];

        // Update latest PENDING request for this phone
        $update_sql = "UPDATE clearance_requests 
                       SET sms_status='$status' 
                       WHERE sms_status='PENDING' 
                       ORDER BY id DESC LIMIT 1";
        mysqli_query($conn, $update_sql);
    }
}

http_response_code(200);
echo "OK";

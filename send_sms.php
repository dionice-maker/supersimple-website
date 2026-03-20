<?php
include 'db_connect.php';
require __DIR__ . '/vendor/autoload.php';

use AfricasTalking\SDK\AfricasTalking;

// Officer details
$department_id = 1; // mfano, unaweza kuchukua kutoka session
$officer_id    = 10; // mfano, unaweza kuchukua kutoka session

// Get officer phone number
$officer_q = mysqli_query($conn, "SELECT phone_number FROM users WHERE id='$officer_id'");
$officer   = mysqli_fetch_assoc($officer_q);
$officer_phone = $officer ? $officer['phone_number'] : null;

// Check new clearance requests
$new_requests_q = mysqli_query($conn, "
    SELECT id, student_id, request_date 
    FROM clearance_requests 
    WHERE department_id='$department_id' AND status='Pending'
    ORDER BY request_date DESC LIMIT 1
");

if ($new_requests_q && mysqli_num_rows($new_requests_q) > 0 && $officer_phone) {
    $request = mysqli_fetch_assoc($new_requests_q);

    // Get student info
    $student_q = mysqli_query($conn, "SELECT full_name, username FROM users WHERE id='{$request['student_id']}'");
    $student   = mysqli_fetch_assoc($student_q);

    $student_name = $student ? $student['full_name'] : "Unknown";
    $student_username = $student ? $student['username'] : "Unknown";

    // SMS content
    $message_body = "New clearance request!\n"
                  . "Student: $student_name ($student_username)\n"
                  . "Date: {$request['request_date']}\n"
                  . "Please review promptly.";

    // Africa's Talking credentials
    $username   = "YOUR_AT_USERNAME";   // e.g. sandbox or your app username
    $apiKey     = "YOUR_AT_API_KEY";    // your Africa's Talking API key

    $AT = new AfricasTalking($username, $apiKey);
    $sms = $AT->sms();

    try {
        $result = $sms->send([
            "to"      => $officer_phone,
            "message" => $message_body
        ]);
        echo "Notification SMS sent to officer.";
    } catch (Exception $e) {
        echo "Error sending SMS: " . $e->getMessage();
    }
}
?>

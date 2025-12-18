<?php
session_start();
$conn = new mysqli("localhost:4307", "root", "", "bonafide_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure user is logged in
if (!isset($_SESSION['username'])) {
    echo "User not logged in.";
    exit();
}

$username = $_SESSION['username'];
$reason = isset($_POST['reason']) ? $conn->real_escape_string($_POST['reason']) : '';
$status = 'Pending'; // Set default status explicitly

if (empty($reason)) {
    echo "Please provide a valid reason.";
    exit();
}

// Get the current date and the first day of the current month
$currentDate = new DateTime();
$firstDayOfMonth = $currentDate->format('Y-m-01');

// Prepare statement to check the number of approved requests this month
$sql = "SELECT COUNT(*) AS request_count 
        FROM bonafide_requests 
        WHERE username = ? 
        AND applied_on >= ? 
        AND status = 'Approved'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $firstDayOfMonth);  // Bind parameters to prevent SQL injection

if ($stmt->execute()) {
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $requestCount = $row['request_count'];

    // If the student has made 3 approved requests already, deny further requests
    if ($requestCount >= 3) {
        echo "You have already applied for 3 Bonafide certificates this month and all have been approved. You cannot apply again until the next month.";
        exit();
    }
} else {
    echo "Error checking request count: " . $stmt->error;
    exit();
}

// Insert request into the database
$sql = "INSERT INTO bonafide_requests (username, reason, status) 
        VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $reason, $status);  // Bind parameters to prevent SQL injection

if ($stmt->execute()) {
    echo "Application submitted successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$conn->close();
?>

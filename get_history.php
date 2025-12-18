<?php
session_start();

$host = 'localhost:4307';
$dbUser = 'root';
$dbPassword = '';
$dbName = 'bonafide_db';

$conn = new mysqli($host, $dbUser, $dbPassword, $dbName);

// ✅ Set content type to JSON
header('Content-Type: application/json');

// ✅ Check DB connection
if ($conn->connect_error) {
    echo json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]);
    exit;
}

// ✅ Get username from session
$username = $_SESSION['username'] ?? '';

if (!$username) {
    echo json_encode(['error' => 'User not logged in']);
    exit;
}

// ✅ Query using session username
$sql = "SELECT request_id, reason, status, applied_on FROM bonafide_requests WHERE username = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(['error' => 'Database error: ' . $conn->error]);
    exit;
}

$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

$history = [];
while ($row = $result->fetch_assoc()) {
    $history[] = $row;
}

echo json_encode($history);
?>

<?php
session_start();
header('Content-Type: application/json');

$host = "localhost:4307";
$user = "root";
$password = "";
$database = "bonafide_db";

// Database connection
$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Check login
if (!isset($_SESSION['username'])) {
    echo json_encode(['error' => 'User not logged in']);
    exit;
}

$username = $_SESSION['username'];

// Query for student data
$sql = "SELECT full_name, username, course, class, year, email, phone, profile_photo FROM student_info WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if (!empty($row['profile_photo'])) {
        // Detect MIME type of the blob image
        $finfo = finfo_open();
        $mime = finfo_buffer($finfo, $row['profile_photo'], FILEINFO_MIME_TYPE);
        finfo_close($finfo);

        // Convert BLOB to base64 and add proper MIME type
        $row['profile_photo'] = 'data:' . $mime . ';base64,' . base64_encode($row['profile_photo']);
    } else {
        $row['profile_photo'] = ''; // fallback
    }

    echo json_encode($row);
} else {
    echo json_encode(['error' => 'Student not found']);
}

$stmt->close();
$conn->close();
?>

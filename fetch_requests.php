<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

// DB credentials
$servername = "localhost:4307";
$username = "root";
$password = "";
$dbname = "bonafide_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(["error" => "Connection failed", "details" => $conn->connect_error]);
    exit();
}

// SQL query with proper join
$sql = "
    SELECT 
        br.request_id,
        si.full_name as name,
        si.username as student_username,
        si.course,
        si.class as year,
        si.email,
        br.reason,
        br.status,
        br.applied_on
    FROM bonafide_requests AS br
    INNER JOIN student_info AS si ON br.username = si.username
    ORDER BY br.applied_on DESC
";

// Execute the query directly (no need to use prepared statements here as there are no parameters)
$result = $conn->query($sql);

// Error handling
if (!$result) {
    echo json_encode(["error" => "Query failed", "details" => $conn->error]);
    exit();
}

// Fetch results
$requests = [];
while ($row = $result->fetch_assoc()) {
    $requests[] = $row;
}


// Close connection
$conn->close();
header('Content-Type: application/json');
echo json_encode($requests, JSON_PRETTY_PRINT);
exit();


// Output JSON
echo json_encode($requests);
?>

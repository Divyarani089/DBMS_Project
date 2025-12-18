<?php
// db_connection.php
$host = "localhost";
$dbname = "bonafide_db";
$username = "root"; 
$password = "";     
$port = 4307;       

$conn = new mysqli($host, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check request method
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect text inputs
    $username = $_POST['username'];
    $full_name = $_POST['full_name'];
    $course = $_POST['course'];
    $class = $_POST['class'];
    $year = $_POST['year'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // If image is uploaded
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === 0) {
        $imageData = file_get_contents($_FILES['profile_photo']['tmp_name']);

        // Use prepare & send_long_data for BLOB
        $stmt = $conn->prepare("UPDATE student_info SET full_name=?, course=?, class=?, year=?, email=?, phone=?, profile_photo=? WHERE username=?");
        $null = NULL; // Placeholder for blob
        $stmt->bind_param("ssssssbs", $full_name, $course, $class, $year, $email, $phone, $null, $username);
        $stmt->send_long_data(6, $imageData); // Index 6 is the 7th bind param (profile_photo)
    } else {
        // No image uploaded
        $stmt = $conn->prepare("UPDATE student_info SET full_name=?, course=?, class=?, year=?, email=?, phone=? WHERE username=?");
        $stmt->bind_param("sssssss", $full_name, $course, $class, $year, $email, $phone, $username);
    }

    if ($stmt->execute()) {
        echo "Profile updated successfully!";
    } else {
        echo "Failed to update profile: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

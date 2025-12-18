<?php
session_start();

// DATABASE CONNECTION
$servername = "localhost:4307";
$username_db = "root";
$password_db = "";
$dbname = "bonafide_db";

$conn = mysqli_connect($servername, $username_db, $password_db, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// CHECK IF USER IS LOGGED IN
if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
    echo "<script>alert('Username is missing. Please log in again.'); window.location.href='login.html';</script>";
    exit;
}

$username = $_SESSION['username'];

// FORM HANDLING
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name  = trim($_POST['full_name']);
    $course     = trim($_POST['department']);
    $class      = trim($_POST['class']);
    $year       = trim($_POST['year']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);

    // 🖼️ Handle profile photo
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === 0) {
        $profile_photo = $_FILES['profile_photo']['tmp_name'];
        $profile_photo_type = $_FILES['profile_photo']['type'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];

        // Check if the file type is allowed
        if (!in_array($profile_photo_type, $allowedTypes)) {
            echo "<script>alert('Only JPEG, PNG, and JPG images are allowed.'); window.history.back();</script>";
            exit;
        }

        // Read the image file content (binary data)
        $profile_photo_content = file_get_contents($profile_photo);

        // Include photo in the update query
        $updateQuery = "UPDATE student_info SET 
            full_name = ?, 
            course = ?, 
            class = ?, 
            year = ?, 
            email = ?, 
            phone = ?, 
            profile_photo = ?, 
            basic_info_filled = 1 
            WHERE username = ?";

        $stmt = mysqli_prepare($conn, $updateQuery);
        mysqli_stmt_bind_param($stmt, "ssssssss", $full_name, $course, $class, $year, $email, $phone, $profile_photo_content, $username);
    } else {
        // If no photo uploaded, don't update that column
        $updateQuery = "UPDATE student_info SET 
            full_name = ?, 
            course = ?, 
            class = ?, 
            year = ?, 
            email = ?, 
            phone = ?, 
            basic_info_filled = 1 
            WHERE username = ?";

        $stmt = mysqli_prepare($conn, $updateQuery);
        mysqli_stmt_bind_param($stmt, "sssssss", $full_name, $course, $class, $year, $email, $phone, $username);
    }

    if ($stmt) {
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>alert('Information submitted successfully.'); window.location.href='bonafide.html';</script>";
        } else {
            echo "<script>alert('Failed to update information. Please try again.'); window.history.back();</script>";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "<script>alert('Something went wrong. Please try again later.'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Invalid request.'); window.location.href='student_form.html';</script>";
}

mysqli_close($conn);
?>

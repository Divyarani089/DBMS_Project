<?php
session_start();

// DATABASE CONNECTION
$servername = "localhost:4307";
$username_db = "root";               // ✅ your MySQL username
$password_db = "";                   // ✅ your MySQL password (set this if needed)
$dbname = "bonafide_db";

$conn = mysqli_connect($servername, $username_db, $password_db, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// LOGIN HANDLING
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $role     = isset($_POST['role']) ? trim($_POST['role']) : '';

    if (empty($username) || empty($password) || empty($role)) {
        echo "Missing required fields.";
        exit;
    }

    // Fetch user from users table
    $query = "SELECT * FROM users WHERE username = ? AND role = ?";
    $stmt = mysqli_prepare($conn, $query);
    if (!$stmt) {
        echo "Query error!";
        exit;
    }

    mysqli_stmt_bind_param($stmt, "ss", $username, $role);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        // Check password
        if ($password === $row['password']) {
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;

            if ($role === "admin") {
                echo "admin";
                exit;
            }

            if ($role === "student") {
                // Check student_info status
                $infoQuery = "SELECT basic_info_filled FROM student_info WHERE username = ?";
                $infoStmt = mysqli_prepare($conn, $infoQuery);
                mysqli_stmt_bind_param($infoStmt, "s", $username);
                mysqli_stmt_execute($infoStmt);
                $infoResult = mysqli_stmt_get_result($infoStmt);

                if ($infoRow = mysqli_fetch_assoc($infoResult)) {
                    echo ($infoRow['basic_info_filled'] == 1) ? "student" : "info_form";
                    exit;
                } else {
                    // First-time login student – insert record
                    $insert = mysqli_prepare($conn, "INSERT INTO student_info (username, basic_info_filled) VALUES (?, 0)");
                    mysqli_stmt_bind_param($insert, "s", $username);
                    mysqli_stmt_execute($insert);
                    echo "info_form";
                    exit;
                }
            }
        } else {
            echo "Incorrect password!";
            exit;
        }
    } else {
        echo "User not found or role mismatch!";
        exit;
    }
}

echo "Invalid request!";
?>

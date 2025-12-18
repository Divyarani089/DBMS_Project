<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB connection
$host = "localhost:4307";
$username = "root";
$password = "";
$database = "bonafide_db";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;
    $status = isset($_POST['status']) ? $_POST['status'] : null;

    if (!$id || !$status) {
        echo "Missing ID or status";
        exit;
    }

    if (!in_array($status, ['Approved', 'Rejected'])) {
        echo "Invalid status";
        exit;
    }

    // Update status in bonafide_requests table
    $stmt = $conn->prepare("UPDATE bonafide_requests SET status = ? WHERE request_id = ?");
    if (!$stmt) {
        echo "Prepare failed: " . $conn->error;
        exit;
    }

    $stmt->bind_param("si", $status, $id);
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            if ($status === 'Approved') {
                // Get username and reason from bonafide_requests table
                $fetchReq = $conn->prepare("SELECT username, reason FROM bonafide_requests WHERE request_id = ?");
                $fetchReq->bind_param("i", $id);
                $fetchReq->execute();
                $resultReq = $fetchReq->get_result();
                $reqData = $resultReq->fetch_assoc();
                $username = $reqData['username'];
                $reason = $reqData['reason'];
                $fetchReq->close();

                // Get student info from student_info table
                $fetchStudent = $conn->prepare("SELECT full_name, email, username, course, class FROM student_info WHERE username = ?");
                $fetchStudent->bind_param("s", $username);
                $fetchStudent->execute();
                $resultStudent = $fetchStudent->get_result();
                $student = $resultStudent->fetch_assoc();
                $fetchStudent->close();

                if ($student) {
                    $student['reason'] = $reason; // Add reason to the student data

                    // Include the mail function and send the email
                    include 'E:/xampp/htdocs/DBMS_CP/CP/send_mail.php';
                    $mailSent = sendBonafideEmail($student);

                    if ($mailSent) {
                        echo "Status Updated Successfully and Email Sent";
                    } else {
                        echo "Status Updated Successfully but Email Failed";
                    }
                } else {
                    echo "Status Updated Successfully but Student Info Not Found";
                }
            } else {
                echo "Status Updated Successfully";
            }
        } else {
            echo "No rows updated";
        }
    } else {
        echo "Execute failed: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Invalid request method";
}

$conn->close();
?>

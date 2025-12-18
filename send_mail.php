<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require("generate_pdf.php");

require 'E:/xampp/htdocs/DBMS_CP/CP/PHPMailer/PHPMailer/PHPMailer-PHPMailer-2128d99/src/PHPMailer.php';
require 'E:/xampp/htdocs/DBMS_CP/CP/PHPMailer/PHPMailer/PHPMailer-PHPMailer-2128d99/src/SMTP.php';
require 'E:/xampp/htdocs/DBMS_CP/CP/PHPMailer/PHPMailer/PHPMailer-PHPMailer-2128d99/src/Exception.php';

function sendBonafideEmail($student) {
    // Assuming $student contains the necessary data like email, name, reason, etc.
    $email = $student['email'];
    $name = $student['full_name'];
    $reason = isset($student['reason']) ? $student['reason'] : 'No reason provided'; // Default if no reason

    // Generate PDF for Bonafide certificate (assuming this function exists)
    $pdfPath = generateBonafidePDF($student); // This function should return the file path of the generated PDF

    $mail = new PHPMailer(true);
    try {
        // SMTP configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'shrutika8846@gmail.com';  // Your Gmail address
        $mail->Password = 'meoakxsftjxaermz';  // App-specific password for your Gmail account
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Sender and recipient details
        $mail->setFrom('shrutika8846@gmail.com', 'Vishwakarma Institute Of Technology, Pune');
        $mail->addAddress($email, $name);

        // Email content
        $mail->isHTML(true);
        $mail->Subject = 'Your Bonafide Certificate';
        $mail->Body = "Dear {$name},<br><br>Your Bonafide Certificate has been approved. Please find the certificate attached.<br><br>Reason for Approval: {$reason}<br><br>Regards,<br>Admin";

        // Attach the generated PDF
        $mail->addAttachment($pdfPath);

        // Send the email
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email sending failed: " . $mail->ErrorInfo);
        return false;
    }
}

?>

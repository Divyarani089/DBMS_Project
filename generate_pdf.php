<?php
require('fpdf/fpdf.php');

function generateBonafidePDF($student) {
    $pdf = new FPDF();
    $pdf->AddPage();

    // Set page margins and fonts
    $pdf->SetMargins(20, 20);
    $pdf->SetAutoPageBreak(true, 20);
    $pdf->SetFont('Arial', '', 12);

    // ----- Page Border -----
    $pdf->Rect(10, 10, 190, 277); // (x, y, width, height)

    // ----- Full-Width Logo -----
    $pdf->Image('Images/logo.jpg', 15, 12, 180); // (x, y, width)

    // Spacer below logo
    $pdf->Ln(50); // Adjust if your logo is taller or shorter

    // ----- Header Info -----
    $refNo = 'REF.NO: B-2/2024-25/' . strtoupper(substr($student['username'], 0, 4));
    $date = date("d-M-Y");

    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(0, 10, $refNo, 0, 0, 'L');
    $pdf->Cell(0, 10, "Date: $date", 0, 1, 'R');
    $pdf->Ln(10);

    // ----- Title -----
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, 'BONAFIDE CERTIFICATE', 0, 1, 'C');
    $pdf->Ln(10);

    // ----- Certificate Body -----
    $pdf->SetFont('Arial', '', 14);
    $studentName = strtoupper($student['full_name']);
    $course = strtoupper($student['course']);
    $year=strtoupper($student['year']);
    $class = strtoupper($student['class']);
    
    $reason = ucfirst($student['reason']);
    $academicYear = "2024-25";

    $bodyText = "This is to certify that Mr./Ms. $studentName (G.R. No. {$student['username']}) is a bonafide student of this institute, studying in $year Year of BACHELOR OF TECHNOLOGY in $course during the academic year $academicYear.";

    $pdf->MultiCell(0, 8, $bodyText);
    $pdf->Ln(5);

    $reasonText = "This certificate is issued to him/her on his/her own request for the purpose of $reason.";
    $pdf->MultiCell(0, 8, $reasonText);
    $pdf->Ln(25);

    // ----- Signature -----
    $pdf->Image('Images/signature.jpg', 140, $pdf->GetY(), 50); // Adjust path and size
    $pdf->Ln(25);
    $pdf->Cell(0, 10, 'Registrar', 0, 1, 'R');

    // ----- Output -----
    $filePath = 'E:/xampp/htdocs/DBMS_CP/CP/Bonafide_Pdfs/' . $student['username'] . '_bonafide_certificate.pdf';
    $pdf->Output('F', $filePath);

    return $filePath;
}
?>

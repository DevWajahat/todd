<?php
ob_start();
require_once 'config.php';
require_once '../vendor/autoload.php';
    
if ($_FILES['files']) {
    $i = 1;
    $results = uploadFiles($_FILES['files']);
    foreach ($results as $key => $file) {
        $_POST['files'][] = '<a href="' . uploadUrl($file) . '">File ' . $i . '</a>';
        $i++;
    }
}

unset($_POST['g-recaptcha-response']);

// Sending Email
$subject = 'Patient List';

$message = '';
$message .= '<center><h3>' . $subject . '</h3></center>';
$message .= '<table style="border-color:#666;width:100%" cellpadding="10">';
foreach ($_POST as $key => $value) {
    if ($value) {
        if (is_array($value)) {
            $message .= "<tr style='background: #eee;'><td><strong>" . ucwords(str_replace(array('_', '-'), ' ', $key)) . ":</strong> </td><td>" . ucwords(implode(', ', $value)) . "</td></tr>";
        } else {
            $message .= "<tr style='background: #eee;'><td><strong>" . ucwords(str_replace(array('_', '-'), ' ', $key)) . ":</strong> </td><td>" . ucwords($value) . "</td></tr>";
        }
    }
}
$message .= "</table>";

$pdfAttachment = generatePDF($message);

$result = send_email('', $subject, $message, $pdfAttachment);

if ($result === true) {
    $_SESSION['success_message'] = "Email sent successfully!";
} else {
    $_SESSION['error_message'] = "Something went wrong!";
}

header("location: ../patient-list.php");

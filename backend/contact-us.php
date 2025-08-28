<?php

require_once 'config.php';
require_once '../vendor/autoload.php';

if(isset($_POST['spamCheck']) && !empty($_POST['spamCheck'])) {
    http_response_code(400);
}

unset($_POST['g-recaptcha-response']);

$subject = 'Contact Us';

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

if($_POST['requirements'] == 'I am a current patient and need clinical support'){
    $to = 'nurse@telematehealth.com';
}elseif($_POST['requirements'] == 'I am a current patient and need device support'){
    $to = 'support@telematehealth.com';
}elseif($_POST['requirements'] == 'I am a current patient and want to leave a review'){
    $to = 'leadership@telematehealth.com';
}else{
    $to = 'info@telematehealth.com';
}


$result = send_email($to, $subject, $message, $pdfAttachment);
if ($result === true) {
    $_SESSION['success_message'] = "Email sent successfully!";
} else {
    $_SESSION['error_message'] = "Something went wrong!";
}

header("location: ../contact-us.php");

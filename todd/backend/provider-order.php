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

if (@$_POST['provider_signature']) {
    $provider_signature = 'provider_signature_' . uniqid(time()) . '.png';
    base64_to_png($_POST['provider_signature'], '../uploads/' . $provider_signature);
    $_POST['provider_signature'] = '<a href="' . uploadUrl($provider_signature) . '">Provider Signature</a>';
}

// if (@$_POST['nurse_signature']) {
//     $nurse_signature = 'nurse_signature_' . uniqid(time()) . '.png';
//     base64_to_png($_POST['nurse_signature'], '../uploads/' . $nurse_signature);
//     $_POST['nurse_signature'] = '<a href="' . uploadUrl($nurse_signature) . '">Nurse Signature</a>';
// }

setCookieValue('data', $_POST);

unset($_POST['g-recaptcha-response']);

// Sending Email
$subject = 'Program Provider Order';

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

// $result = send_email('', $subject, $message, $pdfAttachment);

// if ($result === true) {
//     $_SESSION['success_message'] = "Fax sent successfully!";
// } else {
//     $_SESSION['error_message'] = "Fax sending failed!";
// }

// Sending Fax if files exist
// if ($_FILES['files']) {
    $fax_result = send_fax('+16155231336', $pdfAttachment);
    if ($fax_result) {
        $_SESSION['success_message'] = " Fax sent successfully!";
    } else {
        $_SESSION['error_message'] = " Fax sending failed!";
    }
// }

header("location: ../provider-order.php");

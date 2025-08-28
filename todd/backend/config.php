<?php
ob_start();
session_start();

use Dompdf\Dompdf;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

define('Admin_Email', 'webforms@telematehealth.com');

function send_email($to = null, $subject, $message, $attachment = null)
{
    require_once '../vendor/autoload.php';

    $mail = new PHPMailer(true);

    try {

        // Set PHPMailer to use SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.office365.com';
        $mail->SMTPAuth = true;
        // $mail->Username = 'todd@telematehealth.com';
        // $mail->Password = 'L@kehome56';
        $mail->Username = 'webforms@telematehealth.com';
        $mail->Password = 'T3leM@t.e';
        $mail->SMTPSecure = ''; //ssl //tls
        $mail->Port = 587; //465 //587
        // $mail->SMTPDebug = 1;

        $mail->setFrom('webforms@telematehealth.com', 'Telemate Health');
        if ($to) {
            $mail->addAddress($to, 'Telemate Health');
        } else {
            $mail->addAddress(Admin_Email, 'Telemate Health');
        }

        if ($attachment) {
            $mail->addAttachment($attachment, $subject);
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;

        if ($mail->send()) {
            return true;
        }

    } catch (Exception $e) {
        // return "Error: {$mail->ErrorInfo}";
        return false;
    }
}

function uploadFiles($files, $options = [])
{
    // Default configuration
    $defaults = [
        'targetDir' => '../uploads/', // Default directory for uploads
        'maxSize' => 5000000, // Default maximum file size (5 MB)
        'allowedTypes' => ['jpg', 'jpeg', 'png', 'gif'], // Default allowed file types
        'overwrite' => true, // Overwrite existing files by default?
    ];

    // Merge defaults with user provided options
    $settings = array_merge($defaults, $options);

    // Ensure target directory exists
    if (!is_dir($settings['targetDir'])) {
        mkdir($settings['targetDir'], 0777, true);
    }

    $responses = [];

    // Process each file
    foreach ($files['name'] as $key => $name) {
        if ($files['error'][$key] == 0) {
            $fileType = strtolower(pathinfo($name, PATHINFO_EXTENSION));

            // Generate a new filename to avoid conflicts and ensure uniqueness
            $newFileName = uniqid(time()) . '.' . $fileType;
            $targetFile = $settings['targetDir'] . $newFileName;

            // Initialize uploadOk to true
            $uploadOk = true;

            // Check if file already exists
            if (!$settings['overwrite'] && file_exists($targetFile)) {
                $responses[$name] = "Sorry, file already exists: $name.";
                $uploadOk = false;
            }

            // Check file size
            if ($files['size'][$key] > $settings['maxSize']) {
                $responses[$name] = "Sorry, your file is too large: $name.";
                $uploadOk = false;
            }

            // Check if file type is allowed
            if (!in_array($fileType, $settings['allowedTypes'])) {
                $responses[$name] = "Sorry, only " . implode(', ', $settings['allowedTypes']) . " files are allowed: $name.";
                $uploadOk = false;
            }

            // Try to upload file if all checks are ok
            if ($uploadOk) {
                if (move_uploaded_file($files['tmp_name'][$key], $targetFile)) {
                    $responses[$name] = htmlspecialchars(basename($newFileName));
                } else {
                    $responses[$name] = "Sorry, there was an error uploading your file: $name.";
                }
            }
        } else {
            $responses[$name] = "Error uploading file: $name.";
        }
    }

    return $responses;
}

function base64_to_png($base64_string, $output_file)
{
    // Sanitize the base64 string by removing "data:image/png;base64,"
    $base64_string = preg_replace('#^data:image/\w+;base64,#i', '', $base64_string);

    // Decode the base64 string
    $data = base64_decode($base64_string);

    // Check if decoding was successful
    if ($data === false) {
        throw new Exception("Base64 decoding failed");
    }

    // Write the data to a file
    if (file_put_contents($output_file, $data)) {
        return true;
    } else {
        throw new Exception("Failed to write data to file");
    }
}

function uploadUrl($file)
{
    $root = (!empty($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/';
    return $root . 'uploads/' . $file;
}

function generatePDF($html)
{
    require_once '../vendor/autoload.php';

    $pdfDirectory = '../pdf/';
    $pdfFilePath = $pdfDirectory . uniqid(time()) . '.pdf';

    if (!is_dir($pdfDirectory)) {
        mkdir($pdfDirectory, 0777, true);
    }

    // Instantiate and use the Dompdf class
    $dompdf = new Dompdf();

    // Load HTML content
    $dompdf->loadHtml($html);

    // (Optional) Set up the paper size and orientation
    $dompdf->setPaper('A4', 'portrait');

    // Render the HTML as PDF
    $dompdf->render();

    // Save the PDF to a file
    $output = $dompdf->output();
    file_put_contents($pdfFilePath, $output);

    return $pdfFilePath;
}

function send_fax($fax_number, $file)
{
    $app_id = 'b71b3ee0-140d-4643-9a36-fbfa017ce8b9';
    $api_key = 'nlsAmuRdZBs0denu';
    $auth_string = base64_encode($app_id . ':' . $api_key);

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.securedocex.com/tokens",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => "grant_type=client_credentials",
        CURLOPT_HTTPHEADER => [
            "Accept: application/json",
            "Authorization: Basic $auth_string",
            "Content-Type: application/x-www-form-urlencoded;charset=UTF-8",
        ],
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    if ($err) {

        // return "cURL Error #:" . $err;
        return false;

    } else {

        $response = json_decode($response, true);
        $token = $response['access_token'];

        $curl = curl_init();

        curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.securedocex.com/faxes",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode([
            'destinations' => [
                [
                    'to_name' => 'TeleMate Health',
                    'to_company' => 'TeleMate Health - to EMR',
                    'fax_number' => $fax_number // Internationalized format
                ]
            ],
            // 'fax_options' => [
            //     'image_resolution' => 'STANDARD',
            //     'include_cover_page' => null,
            //     'cover_page_options' => [
            //         'from_name' => 'Mary Adams',
            //         'subject' => 'Endorsement',
            //         'message' => 'Excepteur sint occaecat cupidatat non proident'
            //     ],
            //     'retry_options' => [
            //         'non_billable' => 2,
            //         'billable' => 3,
            //         'human_answer' => 1
            //     ]
            // ],
            // 'client_data' => [
            //     'client_code' => 'aliquip sit proident',
            //     'client_id' => 'occaecat tempor',
            //     'client_matter' => 'ut occaecat qui est aliquip',
            //     'client_name' => 'nisi consectetur',
            //     'client_reference_id' => 'minim ex in',
            //     'billing_code' => 'eu occaecat aliquip in'
            // ],
            'documents' => [
                [
                    'document_type' => 'PDF',
                    'document_content' => convertDocumentToBase64($file)
                ]
            ]
        ]),
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer " . $token,
            "Content-Type: application/json",
            "user-id: 4cad1b48-e2c8-4106-8934-9f84dca2700e"
        ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            // return "cURL Error #:" . $err;
            return false;
        } else {
            
            logMessage($response);
            // return $response;
            return true;
        }
    }
}

function convertDocumentToBase64($filePath) {
    // Check if the file exists
    if (file_exists($filePath)) {
        // Read the file content
        $fileContent = file_get_contents($filePath);
        
        // Encode the file content to Base64
        $base64Content = base64_encode($fileContent);
        
        return $base64Content;
    } else {
        return false;
    }
}

function logMessage($message)
{
    $logFile = '../fax_log.log';
    error_log($message . "\n", 3, $logFile);
}

function setCookieValue($name, $value) {
    $expiry = time() + (86400 * 30);
    setcookie($name, json_encode($value), $expiry, "/"); // "/" makes it available across the entire domain
}

function getCookieValue($name) {
    if (isset($_COOKIE[$name])) {
        return json_decode($_COOKIE[$name], true);
    } else {
        return null; // Return null if cookie doesn't exist
    }
}
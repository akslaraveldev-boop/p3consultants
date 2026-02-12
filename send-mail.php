<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Sanitize Data
    $firstName = htmlspecialchars($_POST['first_name'] ?? '');
    $lastName = htmlspecialchars($_POST['last_name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $phone = htmlspecialchars($_POST['phone'] ?? '');
    $city = htmlspecialchars($_POST['city'] ?? '');
    $state = htmlspecialchars($_POST['state'] ?? '');
    $company = htmlspecialchars($_POST['company'] ?? '');
    $ctc = htmlspecialchars($_POST['ctc'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');

    $applicantName = "$firstName $lastName";

    // 2. Setup PHPMailer
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->SMTPDebug = 2; // Enable verbose debug output
        $mail->Debugoutput = function ($str, $level) {
            file_put_contents('email_debug.log', date('Y-m-d H:i:s') . " - $str\n", FILE_APPEND);
        };

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'sandeep@aksindia.com';
        $mail->Password = 'dfsfocwqtsikxpgu'; // App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Use TLS as requested
        $mail->Port = 587; // Use Port 587 as requested

        // Recipients
        $mail->setFrom('sandeep@aksindia.com', 'P3 Consultants');
        $mail->Sender = 'sandeep@aksindia.com'; // Important for passing SPF checks
        $mail->addAddress('sandeep@aksindia.com');     // Add a recipient
        $mail->addReplyTo($email, $applicantName);     // Reply to Applicant

        // Content
        $mail->isHTML(false);
        $mail->Subject = "New Career Application from $applicantName";
        $mail->Body = "New Application Details:\n\n" .
            "Name: $applicantName\n" .
            "Email: $email\n" .
            "Phone: $phone\n" .
            "City: $city\n" .
            "State: $state\n" .
            "Current Company: $company\n" .
            "Current CTC: $ctc\n" .
            "Message:\n$message\n";

        // Attachments
        if (isset($_FILES['resume']) && $_FILES['resume']['error'] == UPLOAD_ERR_OK) {
            $mail->addAttachment($_FILES['resume']['tmp_name'], $_FILES['resume']['name']);
        }

        $mail->send();

        // Success
        header("Location: career.html?status=success");
        exit();

    } catch (Exception $e) {
        // Error
        $errorMessage = urlencode($mail->ErrorInfo);
        header("Location: career.html?status=error&message=$errorMessage");
        exit();
    }
} else {
    header("Location: career.html");
    exit();
}
?>
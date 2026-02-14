<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader (if using Composer)
// require 'vendor/autoload.php';

// OR include PHPMailer files manually (if not using Composer)
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize and validate inputs
    $name = htmlspecialchars(trim($_POST['name'] ?? ''), ENT_QUOTES, 'UTF-8');
    $location = htmlspecialchars(trim($_POST['location'] ?? ''), ENT_QUOTES, 'UTF-8');
    $telephone = htmlspecialchars(trim($_POST['telephone'] ?? ''), ENT_QUOTES, 'UTF-8');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars(trim($_POST['message'] ?? ''), ENT_QUOTES, 'UTF-8');
    $consent = isset($_POST['consent']) ? "Yes" : "No";
    $services = isset($_POST['services']) ? implode(", ", array_map('htmlspecialchars', $_POST['services'])) : "None";

    // Validate required fields
    if (empty($name) || empty($email)) {
        header("Location: index.php?status=error&msg=" . urlencode("Name and Email are required"));
        exit;
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.php?status=error&msg=" . urlencode("Invalid email address"));
        exit;
    }

    // Prevent email header injection
    $email = str_replace(array("\r", "\n", "%0a", "%0d"), '', $email);
    $name = str_replace(array("\r", "\n", "%0a", "%0d"), '', $name);

    // Create PHPMailer instance
    $mail = new PHPMailer(true);

    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'kp.codedesigner@gmail.com';  // Your Gmail address
        $mail->Password   = 'your-app-password-here';      // Your Gmail App Password (NOT your regular password)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('kp.codedesigner@gmail.com', 'Ramavi India Website');
        $mail->addAddress('kp.codedesigner@gmail.com', 'Ramavi India');
        $mail->addReplyTo($email, $name);

        // Email Content
        $mail->isHTML(false);
        $mail->Subject = 'New Lead Form Submission - Ramavi India';

        $emailBody = "New Enquiry Details:\n\n";
        $emailBody .= "Name: " . $name . "\n";
        $emailBody .= "Location: " . $location . "\n";
        $emailBody .= "Telephone: " . $telephone . "\n";
        $emailBody .= "Email: " . $email . "\n";
        $emailBody .= "Message: " . $message . "\n";
        $emailBody .= "Services Requested: " . $services . "\n";
        $emailBody .= "Marketing Consent: " . $consent . "\n";
        $emailBody .= "\n---\n";
        $emailBody .= "Submitted: " . date('Y-m-d H:i:s') . "\n";

        $mail->Body = $emailBody;

        // Send email
        $mail->send();
        header("Location: index.php?status=success");
        exit;

    } catch (Exception $e) {
        error_log("Email Error: " . $mail->ErrorInfo);
        header("Location: index.php?status=error&msg=" . urlencode("Failed to send message. Please try again later."));
        exit;
    }

} else {
    // Redirect if accessed directly
    header("Location: index.php");
    exit;
}
?>

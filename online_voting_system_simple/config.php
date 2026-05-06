<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'online_voting_system'); // Pointing to the new database

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to utf8
mysqli_set_charset($conn, "utf8");

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Email Configuration (Gmail SMTP)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'sparshagrawal50495@gmail.com');
define('SMTP_PASS', 'jwysmfwfgvhxjzkh'); // App password (spaces removed)
define('SENDER_EMAIL', 'sparshagrawal50495@gmail.com');
define('SENDER_NAME', 'Online Voting System');

// Function to send OTP via email using PHPMailer
function sendOtpEmail($recipient_email, $recipient_name, $otp) {
    try {

        if (file_exists(__DIR__ . '/vendor/autoload.php')) {

            require __DIR__ . '/vendor/autoload.php';

            $mail = new PHPMailer\PHPMailer\PHPMailer();

            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USER;
            $mail->Password = SMTP_PASS;
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = SMTP_PORT;

            $mail->setFrom(SENDER_EMAIL, SENDER_NAME);
            $mail->addAddress($recipient_email, $recipient_name);

            $mail->isHTML(true);
            $mail->Subject = 'Your OTP for Online Voting System';

            $mail->Body = "
            <html><body>
            <div style='font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;'>
                <div style='background-color: white; padding: 30px; border-radius: 8px; max-width: 500px; margin: 0 auto;'>
                    <h2 style='color: #333; text-align: center;'>Online Voting System</h2>

                    <p style='color: #666; text-align: center;'>Hello <strong>" . htmlspecialchars($recipient_name) . "</strong>,</p>

                    <p style='color: #666; text-align: center; margin: 20px 0;'>Your One-Time Password (OTP) for login is:</p>

                    <div style='background-color: #f0f0f0; padding: 15px; text-align: center; border-radius: 5px; margin: 20px 0;'>
                        <p style='font-size: 28px; font-weight: bold; color: #2196F3; letter-spacing: 5px; margin: 0;'>" . htmlspecialchars($otp) . "</p>
                    </div>

                    <p style='color: #666; text-align: center;'>This OTP is valid for <strong>10 minutes</strong>.</p>
                    <p style='color: #d32f2f; text-align: center; font-weight: bold;'>Do not share this OTP with anyone.</p>

                    <hr style='border: none; border-top: 1px solid #ddd; margin: 20px 0;'>

                    <p style='color: #999; text-align: center; font-size: 12px;'>
                        If you did not request this OTP, please ignore this email.
                    </p>
                </div>
            </div>
            </body></html>
            ";

            $mail->AltBody = 'Your OTP is: ' . $otp;

            if ($mail->send()) {
                return array('success' => true, 'message' => 'OTP sent successfully');
            } else {
                return array('success' => false, 'message' => 'Failed to send OTP: ' . $mail->ErrorInfo);
            }

        } else {

            return sendOtpEmailFallback($recipient_email, $recipient_name, $otp);

        }

    } catch (Exception $e) {

        return array('success' => false, 'message' => 'Error: ' . $e->getMessage());

    }
}

// Fallback email function using PHP mail()
function sendOtpEmailFallback($recipient_email, $recipient_name, $otp) {

    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
    $headers .= "From: " . SENDER_NAME . " <" . SENDER_EMAIL . ">" . "\r\n";

    $subject = "Your OTP for Online Voting System";

    $message = "
    <html><body>
    <h2>Online Voting System</h2>
    <p>Hello <strong>" . htmlspecialchars($recipient_name) . "</strong></p>
    <p>Your OTP is:</p>
    <h1>" . htmlspecialchars($otp) . "</h1>
    <p>This OTP is valid for 10 minutes.</p>
    </body></html>
    ";

    if (mail($recipient_email, $subject, $message, $headers)) {
        return array('success' => true, 'message' => 'OTP sent successfully');
    } else {
        return array('success' => false, 'message' => 'Failed to send OTP via mail()');
    }
}
?>

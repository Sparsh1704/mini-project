<?php
require 'config.php';

// Check if OTP has been generated
if (!isset($_SESSION['otp_generated'])) {
    header("Location: login.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Resend OTP request
    if (isset($_POST['resend']) && $_POST['resend'] === '1') {
        if (isset($_SESSION['admin_email'], $_SESSION['admin_id'])) {
            $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
            $_SESSION['otp'] = $otp;
            $_SESSION['otp_generated'] = true;

            $email_result = sendOtpEmail($_SESSION['admin_email'], 'Admin', $otp);
            $_SESSION['email_sent'] = $email_result['success'];
            $_SESSION['email_message'] = $email_result['message'];
        }
    } else {
        // Normal OTP verification
        $entered_otp = trim($_POST['otp'] ?? '');
        $correct_otp = $_SESSION['otp'] ?? '';

        if ($entered_otp === $correct_otp && !empty($correct_otp)) {
            $_SESSION['is_admin'] = true;
            unset($_SESSION['otp']);
            unset($_SESSION['otp_generated']);

            header("Location: admin.php");
            exit();
        } else {
            $error = 'Invalid OTP!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Voting System - OTP Verification</title>
    <link rel="stylesheet" href="static/style.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="container">
        <div class="card otp-box login-box">
            <h2>Admin OTP Verification</h2>
            <p class="subtitle">Enter the OTP sent to your registered email address</p>
            
            <?php if (isset($_SESSION['email_sent']) && $_SESSION['email_sent']): ?>
                <div style="background-color: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 12px; border-radius: 4px; margin-bottom: 15px;">
                    <strong>✓ Success:</strong> OTP has been sent to your email. Please check your inbox.
                </div>
            <?php elseif (isset($_SESSION['email_sent']) && !$_SESSION['email_sent']): ?>
                <div class="error-message">
                    <strong>Email Issue:</strong> <?php echo isset($_SESSION['email_message']) ? htmlspecialchars($_SESSION['email_message']) : 'Could not send OTP via email'; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" id="admin-otp-form">
                <div class="form-group">
                    <label for="otp">Enter OTP:</label>
                    <input type="text" id="otp" name="otp" maxlength="6" 
                           placeholder="000000" required pattern="\d{6}">
                </div>
                <div class="button-group">
                    <button type="submit" name="verify" class="btn btn-primary">Verify OTP</button>
                    <button type="submit" name="resend" value="1" formnovalidate class="btn btn-secondary">Resend OTP</button>
                    <a href="login.php" class="btn btn-secondary">Back to Login</a>
                </div>
                
                <div class="info-box">
                    <p><strong>ℹ️ Note:</strong> The OTP is valid for a short time. If you did not receive it, click <strong>Resend OTP</strong>.</p>
                </div>
            </form>
        </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="static/script.js"></script>
</body>
</html>

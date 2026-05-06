<?php
require 'config.php';

if (!isset($_SESSION['otp_generated'])) {
    header("Location: login.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $entered_otp = $_POST['otp'] ?? '';

    if ($entered_otp === $_SESSION['otp']) {
        // OTP matches
        $_SESSION['user_id'] = $_SESSION['voter_id']; // Log them in fully
        unset($_SESSION['otp']);
        unset($_SESSION['otp_generated']);
        header("Location: vote.php");
        exit();
    } else {
        $error = 'Invalid OTP. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify OTP - Online Voting System</title>
    <link rel="stylesheet" href="static/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="main-content">
        <div class="container">
            <div class="login-box card-panel">
                <h2>Verify OTP</h2>
                <p>An OTP has been sent to your email.</p>
                <?php if ($error): ?>
                    <div class="error-message"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Enter 6-digit OTP:</label>
                        <input type="text" name="otp" required maxlength="6" pattern="\d{6}">
                    </div>
                    <button type="submit" class="btn btn-primary">Verify</button>
                </form>
            </div>
        </div>
    </div>
    <?php include 'includes/footer.php'; ?>
</body>
</html>

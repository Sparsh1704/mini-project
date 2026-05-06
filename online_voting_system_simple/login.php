<?php
require 'config.php';

// If already logged in, redirect to appropriate page
if (isset($_SESSION['admin_id'])) {
    header("Location: admin.php");
    exit();
}
if (isset($_SESSION['user_id'])) {
    // Check if already voted
    $check_voted_sql = "SELECT voted FROM voters WHERE id = " . $_SESSION['user_id'];
    $check_voted_result = mysqli_query($conn, $check_voted_sql);
    if ($check_voted_result && $row = mysqli_fetch_assoc($check_voted_result)) {
        if ((int)$row['voted'] === 1) {
            header("Location: vote_success.php");
        } else {
            header("Location: vote.php");
        }
        exit();
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'All fields are required';
    } else {
        // ADMIN LOGIN
        $stmt = $conn->prepare("SELECT id, username, password, email FROM admins WHERE username = ?");
        if ($stmt) {
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $admin_result = $stmt->get_result();
            $admin = ($admin_result && $admin_result->num_rows > 0) ? $admin_result->fetch_assoc() : null;
            $stmt->close();

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['is_admin'] = true;
                $_SESSION['username'] = $admin['username'];

                // Update admin login stats
                $update = $conn->prepare("UPDATE admins SET last_login = NOW(), login_count = COALESCE(login_count,0) + 1 WHERE id = ?");
                if ($update) {
                    $update->bind_param('i', $admin['id']);
                    $update->execute();
                    $update->close();
                }

                $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
                $_SESSION['otp'] = $otp;
                $_SESSION['otp_generated'] = true;
                $_SESSION['admin_email'] = $admin['email'];

                sendOtpEmail($admin['email'], $admin['username'], $otp);

                header("Location: verify_otp.php");
                exit();
            }
        }

        // VOTER LOGIN
        $stmt = $conn->prepare("SELECT id, username, email, password, voted, status FROM voters WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $voter_result = $stmt->get_result();
        $voter = ($voter_result && $voter_result->num_rows > 0) ? $voter_result->fetch_assoc() : null;
        $stmt->close();

        if ($voter && password_verify($password, $voter['password'])) {
            if ((int)$voter['voted'] === 1) {
                $error = 'You have already voted!';
            } else {
                // Update voter login stats
                $update = $conn->prepare("UPDATE voters SET last_login = NOW(), login_count = COALESCE(login_count,0) + 1 WHERE id = ?");
                if ($update) {
                    $update->bind_param('i', $voter['id']);
                    $update->execute();
                    $update->close();
                }

                $otp = str_pad(rand(0,999999),6,'0',STR_PAD_LEFT);
                $_SESSION['otp'] = $otp;
                $_SESSION['otp_generated'] = true;
                $_SESSION['voter_id'] = $voter['id'];
                $_SESSION['voter_email'] = $voter['email'];
                $_SESSION['username'] = $voter['username'];

                sendOtpEmail($voter['email'], $voter['username'], $otp);

                header("Location: verify_voter_otp.php");
                exit();
            }
        } else {
            $error = 'Invalid username or password';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Voting System - Login</title>
    <link rel="stylesheet" href="static/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="main-content">
        <div class="container">
            <div class="login-box">
                <h2>Login</h2>
                <p class="subtitle">Secure Voting Platform</p>

                <?php if ($error): ?>
                    <div class="error-message"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label for="username">Username:</label>
                        <input type="text" id="username" name="username" required placeholder="Enter username">
                    </div>

                    <div class="form-group">
                        <label for="password">Password:</label>
                        <div style="position: relative; display: flex; align-items: center;">
                            <input type="password" id="password" name="password" required placeholder="Enter password" style="width: 100%; padding-right: 50px;">
                            <button type="button" id="togglePassword" class="btn btn-secondary btn-sm" style="position:absolute; right:4px; top:4px; height:30px; width:34px; padding:0;">
                                👁
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Login</button>
                </form>

                <div class="info-box">
                    <p>Don't have an account? <a href="signup.php">Register here</a></p>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="static/script.js"></script>
</body>
</html>

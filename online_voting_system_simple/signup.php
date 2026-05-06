<?php
require 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $dob = trim($_POST['dob'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $phone_no = trim($_POST['phone_no'] ?? '');
    $voter_id_no = trim($_POST['voter_id_no'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Calculate age from DOB
    $age = 0;
    if (!empty($dob)) {
        $birthDate = new DateTime($dob);
        $today = new DateTime();
        $age = $today->diff($birthDate)->y;
    }

    // Validation
    if (empty($name) || empty($surname) || empty($username) || empty($dob) || empty($state) || empty($city) || empty($phone_no) || empty($voter_id_no) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'All fields are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address';
    } elseif ($age < 18) {
        $error = 'You must be at least 18 years old to vote';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        // Step 1: Verify ALL details against pre-recorded eligible voters data
        // We use REPLACE to strip hyphens/spaces from the database phone_no for flexible matching
        $clean_phone = preg_replace('/[^0-9]/', '', $phone_no);
        $check_eligible = $conn->prepare("SELECT id FROM eligible_voters WHERE name = ? AND surname = ? AND REPLACE(REPLACE(REPLACE(phone_no, '-', ''), ' ', ''), '(', '') = ? AND dob = ? AND voter_id_no = ? AND email = ?");
        $check_eligible->bind_param('ssssss', $name, $surname, $clean_phone, $dob, $voter_id_no, $email);
        $check_eligible->execute();
        $eligible_result = $check_eligible->get_result();

        if ($eligible_result->num_rows === 0) {
            $error = 'The details provided do not match our official records. Please ensure your Name, Surname, Phone, DOB, Voter ID, and Email are correct.';
            $check_eligible->close();
        } else {
            $check_eligible->close();
            
            // Step 2: Check if voter ID, email, or username already exists in the voters table
            $stmt = $conn->prepare("SELECT id FROM voters WHERE voter_id_no = ? OR email = ? OR username = ?");
            $stmt->bind_param('sss', $voter_id_no, $email, $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $error = 'A user with this Voter ID, Email, or Username already exists.';
            } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert new voter
            $insert_stmt = $conn->prepare("INSERT INTO voters (name, surname, username, age, dob, state, city, phone_no, voter_id_no, email, password, voted, status, document_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, 'approved', '')");
            
            if ($insert_stmt === false) {
                die("Error in query preparation: " . $conn->error);
            }

            $insert_stmt->bind_param('sssisssssss', $name, $surname, $username, $age, $dob, $state, $city, $phone_no, $voter_id_no, $email, $hashed_password);

            if ($insert_stmt->execute()) {
                $success = 'Registration successful! You can now log in to cast your vote.';
                // Clear form fields
                $name = $surname = $username = $dob = $state = $city = $phone_no = $voter_id_no = $email = '';
            } else {
                $error = 'Registration failed. Please try again.';
            }

            $insert_stmt->close();
        }

        $stmt->close();
    }
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Voting System - Voter Registration</title>
    <link rel="stylesheet" href="static/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="main-content">
        <div class="container">
            <div class="card signup-box login-box">
                <h1>Voter Registration</h1>
                <p class="subtitle">Create your account to vote</p>

                <?php if ($error): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div style="background:#d4edda;border:1px solid #c3e6cb;color:#155724;padding:12px;border-radius:4px;margin-bottom:15px;">
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-row" style="display: flex; gap: 1rem;">
                        <div class="form-group" style="flex: 1;">
                            <label>First Name</label>
                            <input type="text" name="name" required placeholder="Enter your first name" value="<?php echo htmlspecialchars($name ?? ''); ?>">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>Surname</label>
                            <input type="text" name="surname" required placeholder="Enter your surname" value="<?php echo htmlspecialchars($surname ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" required placeholder="Enter your username" value="<?php echo htmlspecialchars($username ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" name="dob" required value="<?php echo htmlspecialchars($dob ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>State</label>
                        <select name="state" required>
                            <option value="" disabled selected>Select your state</option>
                            <option value="Andhra Pradesh">Andhra Pradesh</option>
                            <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                            <option value="Assam">Assam</option>
                            <option value="Bihar">Bihar</option>
                            <option value="Chhattisgarh">Chhattisgarh</option>
                            <option value="Goa">Goa</option>
                            <option value="Gujarat">Gujarat</option>
                            <option value="Haryana">Haryana</option>
                            <option value="Himachal Pradesh">Himachal Pradesh</option>
                            <option value="Jharkhand">Jharkhand</option>
                            <option value="Karnataka">Karnataka</option>
                            <option value="Kerala">Kerala</option>
                            <option value="Madhya Pradesh">Madhya Pradesh</option>
                            <option value="Maharashtra">Maharashtra</option>
                            <option value="Manipur">Manipur</option>
                            <option value="Meghalaya">Meghalaya</option>
                            <option value="Mizoram">Mizoram</option>
                            <option value="Nagaland">Nagaland</option>
                            <option value="Odisha">Odisha</option>
                            <option value="Punjab">Punjab</option>
                            <option value="Rajasthan">Rajasthan</option>
                            <option value="Sikkim">Sikkim</option>
                            <option value="Tamil Nadu">Tamil Nadu</option>
                            <option value="Telangana">Telangana</option>
                            <option value="Tripura">Tripura</option>
                            <option value="Uttar Pradesh">Uttar Pradesh</option>
                            <option value="Uttarakhand">Uttarakhand</option>
                            <option value="West Bengal">West Bengal</option>
                            <option value="Delhi">Delhi</option>
                            <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                            <option value="Ladakh">Ladakh</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city" required placeholder="Enter your city" value="<?php echo htmlspecialchars($city ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>Phone No.</label>
                        <input type="text" name="phone_no" required placeholder="Enter your phone number" value="<?php echo htmlspecialchars($phone_no ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>Voter ID No.</label>
                        <input type="text" name="voter_id_no" required placeholder="Enter your Voter ID" value="<?php echo htmlspecialchars($voter_id_no ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required placeholder="Enter your email" value="<?php echo htmlspecialchars($email ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <div style="position: relative; display: flex; align-items: center;">
                            <input type="password" id="password" name="password" required placeholder="Enter password (min 6 characters)" style="width: 100%; padding-right: 50px;">
                            <button type="button" class="btn btn-secondary btn-sm" onclick="togglePassword('password', this)" style="position:absolute; right:4px; top:4px; height:30px; width:34px; padding:0;">
                                👁
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Confirm Password</label>
                        <div style="position: relative; display: flex; align-items: center;">
                            <input type="password" id="confirm_password" name="confirm_password" required placeholder="Re-enter password" style="width: 100%; padding-right: 50px;">
                            <button type="button" class="btn btn-secondary btn-sm" onclick="togglePassword('confirm_password', this)" style="position:absolute; right:4px; top:4px; height:30px; width:34px; padding:0;">
                                👁
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Create Account</button>
                </form>

                <div class="info-box">
                    <p>Already have an account? <a href="login.php">Login here</a></p>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script>
    function togglePassword(id, btn) {
        var x = document.getElementById(id);
        if (x.type === "password") {
            x.type = "text";
            btn.textContent = "🙈";
        } else {
            x.type = "password";
            btn.textContent = "👁";
        }
    }
    </script>
</body>
</html>

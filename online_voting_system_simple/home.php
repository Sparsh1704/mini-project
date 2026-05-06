<?php
require 'config.php';

// If already logged in, send to the right place
if (isset($_SESSION['user_id'])) {
    // Check if already voted
    $check_voted_sql = "SELECT voted FROM voters WHERE id = " . $_SESSION['user_id'];
    $check_voted_result = mysqli_query($conn, $check_voted_sql);
    if ($check_voted_result && $row = mysqli_fetch_assoc($check_voted_result)) {
        if ((int)$row['voted'] === 0) {
            header("Location: vote.php");
            exit();
        }
    }
}
if (isset($_SESSION['is_admin'])) {
    header("Location: admin.php");
    exit();
}

// Aggregate vote information for the home page
$voting_date_home = null;

// Get voting date and results toggle
$voting_date_home = null;
$results_enabled_home = 0;

$voting_date_sql = "SELECT voting_date, results_enabled FROM voting_dates WHERE id = 1";
$voting_date_result = mysqli_query($conn, $voting_date_sql);
if ($voting_date_result && $row = mysqli_fetch_assoc($voting_date_result)) {
    $voting_date_home = $row['voting_date'];
    $results_enabled_home = (int)$row['results_enabled'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Online Voting System - Home</title>
    <link rel="stylesheet" href="static/style.css" />
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="gov-page">
        <div class="gov-container">
            <section class="gov-hero" style="background-image: url(static/hero-image.png);">
                <div class="gov-hero-left">
                    <h2>Welcome to the official voting portal</h2>
                    <p>
                        Use this portal to authenticate securely using OTP and cast your vote on the configured voting date.
                    </p>
                    <div class="gov-hero-actions">
                        <a class="btn btn-primary" href="login.php">Login to Vote</a>
                        <a class="btn btn-secondary" href="signup.php">New Voter Registration</a>
                    </div>
                </div>
                <div class="gov-hero-right">
                    <div class="gov-notice">
                        <h3>Important Notice</h3>
                        <ul>
                            <li>Keep your email accessible for OTP verification.</li>
                            <li>Voting is allowed only on the configured date.</li>
                            <li>Each voter can vote only once.</li>
                        </ul>
                    </div>
                </div>
            </section>

            <?php if ($voting_date_home): ?>
            <?php 
                $today = date('Y-m-d');
                $is_past = $today > $voting_date_home;
                $is_today = $today === $voting_date_home;
            ?>
            <section class="gov-section">
                <div class="gov-notice <?php echo $is_today ? 'notice-success' : ($is_past ? 'notice-danger' : 'notice-info'); ?>" style="border-radius: 12px; padding: 1.5rem; display: flex; align-items: center; gap: 1.5rem; background: #f8fafc; border: 1px solid var(--border-subtle);">
                    <div style="font-size: 2.5rem;"><?php echo $is_today ? '🗳️' : ($is_past ? '🚫' : '📅'); ?></div>
                    <div>
                        <h4 style="margin: 0; color: var(--text-main); font-size: 1.2rem;">
                            <?php 
                                if ($is_today) echo "Voting is LIVE Now!";
                                elseif ($is_past) echo "Voting is Closed";
                                else echo "Voting is on " . date('F j, Y', strtotime($voting_date_home));
                            ?>
                        </h4>
                        <p style="margin: 0.5rem 0 0; color: var(--text-muted);">
                            <?php 
                                if ($is_today) echo "Please login to cast your vote securely.";
                                elseif ($is_past) echo "the voter is closed. The voting period has ended.";
                                else echo "Prepare your credentials and return on " . date('F j, Y', strtotime($voting_date_home)) . " to vote.";
                            ?>
                        </p>
                    </div>
                </div>
            </section>
            <?php endif; ?>

            <section class="gov-section">
                <div class="gov-section-head">
                    <h3>Announcements</h3>
                </div>

                <div class="gov-carousel" data-carousel="ads">
                    <div class="gov-slide is-active">
                        <div class="gov-slide-inner">
                            <span class="gov-slide-kicker">Announcement</span>
                            <h4>Check your registered email for OTP</h4>
                            <p>Use the “Resend OTP” button if you don’t receive it within a minute.</p>
                        </div>
                    </div>
                    <div class="gov-slide">
                        <div class="gov-slide-inner">
                            <span class="gov-slide-kicker">Security</span>
                            <h4>Do not share OTP with anyone</h4>
                            <p>OTP is confidential and valid only for a short time.</p>
                        </div>
                    </div>
                    <div class="gov-slide">
                        <div class="gov-slide-inner">
                            <span class="gov-slide-kicker">Help</span>
                            <h4>Need assistance?</h4>
                            <p>Contact the administrator to confirm your voting date configuration.</p>
                        </div>
                    </div>

                    <div class="gov-carousel-dots" aria-label="Carousel pagination"></div>
                </div>
            </section>

            <section class="gov-section gov-grid-3">
                <a class="gov-tile" href="login.php">
                    <div class="gov-tile-icon" aria-hidden="true">🔐</div>
                    <div>
                        <h4>Login</h4>
                        <p>Voter/Admin login with OTP verification.</p>
                    </div>
                </a>
                <a class="gov-tile" href="signup.php">
                    <div class="gov-tile-icon" aria-hidden="true">🧾</div>
                    <div>
                        <h4>Register</h4>
                        <p>Create a voter account (one vote per voter).</p>
                    </div>
                </a>
                <?php if ($results_enabled_home): ?>
                <a class="gov-tile" href="live_results.php">
                    <div class="gov-tile-icon" aria-hidden="true">📊</div>
                    <div>
                        <h4>Live Results</h4>
                        <p>See real-time vote counts and candidate percentages.</p>
                    </div>
                </a>
                <?php endif; ?>
                <div class="gov-tile" role="note">
                    <div class="gov-tile-icon" aria-hidden="true">📅</div>
                    <div>
                        <h4>Voting Date</h4>
                        <?php if ($voting_date_home): ?>
                            <p><?php echo htmlspecialchars($voting_date_home); ?></p>
                        <?php else: ?>
                            <p>No election near way</p>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="static/script.js"></script>
</body>
</html>

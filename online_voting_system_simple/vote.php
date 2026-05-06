<?php
require 'config.php';

// Check if user is logged in
if (!isset($_SESSION['voter_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['voter_id'];

// Check if user has already voted and if status is approved
$check_sql = "SELECT voted, status FROM voters WHERE id = $user_id";
$check_result = mysqli_query($conn, $check_sql);
$voter_data = mysqli_fetch_assoc($check_result);
if ($voter_data['status'] !== 'approved') {
    header("Location: login.php?error=not_approved");
    exit();
}
if ((int)$voter_data['voted'] === 1) {
    header("Location: vote_success.php");
    exit();
}

// Check voting date -- only allow voting on the configured date
$date_sql = "SELECT voting_date FROM voting_dates WHERE id = 1";
$date_result = mysqli_query($conn, $date_sql);
$voting_date = null;
if ($date_result && $row = mysqli_fetch_assoc($date_result)) {
    $voting_date = $row['voting_date'];
}

if (empty($voting_date)) {
    // no date has been set yet; block voting
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Voting Closed - Online Voting System</title>
        <link rel="stylesheet" href="static/style.css">
    </head>
    <body class="vote-page-override">
    <?php include 'includes/header.php'; ?>
    <main class='gov-page'>
        <div class='gov-container'>
            <div class='vote-box status-card'>
                <div class='success-icon' style='background: linear-gradient(135deg, var(--accent-warning), #d97706); -webkit-background-clip: text; -webkit-text-fill-color: transparent;'>⚠️</div>
                <h1>Voting Closed</h1>
                <p class='user-info'>Voting date is not configured yet.</p>
                <p>Please contact the system administrator to check the election schedule.</p>
                <div class='btn-group' style='margin-top: 2rem;'>
                    <a href='logout.php' class='btn btn-danger'>Logout</a>
                </div>
            </div>
        </div>
    </main>
    <?php include 'includes/footer.php'; ?>
    </body>
    </html>
    <?php
    exit();
}
$today = date('Y-m-d');
if ($today !== $voting_date) {
    $is_past = $today > $voting_date;
    // show a friendly message and prevent access
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Voting <?php echo $is_past ? 'Closed' : 'Not Open'; ?> - Online Voting System</title>
        <link rel="stylesheet" href="static/style.css">
    </head>
    <body class="vote-page-override">
    <?php include 'includes/header.php'; ?>
    <main class='gov-page'>
        <div class='gov-container'>
            <div class='vote-box status-card'>
                <div class='success-icon' style='background: linear-gradient(135deg, var(--accent), #1d4ed8); -webkit-background-clip: text; -webkit-text-fill-color: transparent;'>
                    <?php echo $is_past ? '🚫' : '📅'; ?>
                </div>
                <h1><?php echo $is_past ? 'Voting is Closed' : 'Voting is Not Open Yet'; ?></h1>
                <?php if ($is_past): ?>
                    <p class='user-info'>The voting period for this election has ended.</p>
                <?php else: ?>
                    <p class='user-info'>Voting is scheduled for <strong style='color: var(--accent-secondary);'><?php echo date('F j, Y', strtotime($voting_date)); ?></strong>.</p>
                    <p>Please return on the scheduled date to cast your vote securely.</p>
                <?php endif; ?>
                <div class='btn-group' style='margin-top: 2rem;'>
                    <a href='logout.php' class='btn btn-danger'>Logout</a>
                </div>
            </div>
        </div>
    </main>
    <?php include 'includes/footer.php'; ?>
    </body>
    </html>
    <?php
    exit();
}

// Get candidates
$sql = "SELECT * FROM candidates";
$result = mysqli_query($conn, $sql);
$candidates = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $candidates[] = $row;
    }
}

// Handle vote submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $candidate_id = mysqli_real_escape_string($conn, $_POST['candidate_id']);
    
    // Start transaction
    mysqli_begin_transaction($conn);

    try {
        // Record the vote
        $vote_sql = "INSERT INTO votes (voter_id, candidate_id) VALUES ($user_id, $candidate_id)";
        mysqli_query($conn, $vote_sql);

        // Update voter status
        $update_sql = "UPDATE voters SET voted = 1 WHERE id = $user_id";
        mysqli_query($conn, $update_sql);

        mysqli_commit($conn);
        header("Location: vote_success.php");
        exit();
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $error = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Voting System - Cast Your Vote</title>
    <link rel="stylesheet" href="static/style.css">
</head>
<body class="vote-page-override">
    <?php include 'includes/header.php'; ?>
    
    <main class="gov-page">
        <div class="gov-container">
            <div class="vote-box">
                <h1>Cast Your Vote</h1>
                <p class="user-info">Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
                <p class="subtitle" style="margin-bottom: 2.5rem;">Please select one candidate from the list below and click "Submit Vote".</p>

                <?php if (isset($error)): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="POST" id="vote-form">
                    <div class="candidate-list">
                        <?php if (!empty($candidates)): ?>
                            <?php foreach ($candidates as $candidate): ?>
                                <div class="candidate-option">
                                    <input type="radio" id="candidate_<?php echo $candidate['id']; ?>" 
                                           name="candidate_id" value="<?php echo $candidate['id']; ?>" required>
                                    <label for="candidate_<?php echo $candidate['id']; ?>" class="candidate-label">
                                        <div class="candidate-details">
                                            <span class="candidate-name"><?php echo htmlspecialchars($candidate['name']); ?></span>
                                        </div>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="info-box" style="grid-column: 1 / -1; text-align: center;">No candidates available at the moment.</div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="button-group">
                        <button type="submit" class="btn btn-primary">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="m9 12 2 2 4-4"/></svg>
                            Submit Vote
                        </button>
                        <a href="logout.php" class="btn btn-secondary">Cancel</a>
                    </div>
                    
                    <div class="info-box warning" style="margin-top: 3rem;">
                        <p style="margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            <strong>Important Notice:</strong> Your vote is final and cannot be changed once submitted.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
    
    <script>
        document.getElementById('vote-form').addEventListener('submit', function(e) {
            const selected = document.querySelector('input[name="candidate_id"]:checked');
            if (!selected) {
                e.preventDefault();
                alert('Please select a candidate!');
            } else {
                const candidateName = selected.nextElementSibling.querySelector('.candidate-name').textContent;
                if (!confirm('Are you sure you want to vote for ' + candidateName + '?\n\nNote: You can only vote once!')) {
                    e.preventDefault();
                }
            }
        });
    </script>
</body>
</html>

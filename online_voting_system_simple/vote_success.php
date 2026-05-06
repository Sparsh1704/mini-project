<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote Success - Online Voting System</title>
    <link rel="stylesheet" href="static/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="gov-page">
        <div class="gov-container">
            <div class="vote-box status-card">
                <div class="success-icon" aria-hidden="true">✓</div>
                <h1>Vote Cast Successfully!</h1>
                <p class="subtitle">Thank you for participating in the election.</p>
                <p>Your vote has been recorded securely. Your participation helps strengthen our democracy.</p>
                
                <div class="btn-group">
                    <a href="live_results.php" class="btn btn-primary">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
                        View Results
                    </a>
                    <a href="home.php" class="btn btn-secondary">Return Home</a>
                    <a href="logout.php" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>

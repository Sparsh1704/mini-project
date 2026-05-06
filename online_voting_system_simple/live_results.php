<?php
require 'config.php';

// Prepare data for dashboard
$results = [];
$total_votes = 0;
$results_enabled = 0;

// Check if results are enabled
$config_sql = "SELECT results_enabled FROM voting_dates WHERE id = 1";
$config_result = mysqli_query($conn, $config_sql);
if ($config_result && $row = mysqli_fetch_assoc($config_result)) {
    $results_enabled = (int)$row['results_enabled'];
}

if ($results_enabled) {
    // Get vote results and total votes
    $results_sql = "SELECT c.id, c.name, COUNT(v.id) AS votes
                    FROM candidates c
                    LEFT JOIN votes v ON c.id = v.candidate_id
                    GROUP BY c.id, c.name
                    ORDER BY votes DESC, c.name ASC";
    $results_result = mysqli_query($conn, $results_sql);
    if ($results_result) {
        while ($row = mysqli_fetch_assoc($results_result)) {
            $results[] = $row;
            $total_votes += (int)$row['votes'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Vote Count - Online Voting System</title>
    <link rel="stylesheet" href="static/style.css">
    <style>
        .results-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .live-indicator {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 16px;
        }
        .live-dot {
            width: 8px;
            height: 8px;
            background: #ef4444;
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(0.95); opacity: 0.7; }
            50% { transform: scale(1.1); opacity: 1; }
            100% { transform: scale(0.95); opacity: 0.7; }
        }
        .refresh-info {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 8px;
        }
    </style>
    <!-- Auto refresh every 30 seconds -->
    <meta http-equiv="refresh" content="30">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="gov-page">
        <div class="gov-container">
            <div class="results-container">
                <?php if ($results_enabled): ?>
                    <div class="live-indicator">
                        <div class="live-dot"></div>
                        LIVE RESULTS
                    </div>
                    
                    <section class="gov-section">
                        <div class="card-header">
                            <h2>Live Vote Count</h2>
                            <p>Real-time results from the ongoing election.</p>
                        </div>

                        <div class="results-summary mt-lg" style="margin-top: 2rem; margin-bottom: 2rem;">
                            <div class="summary-item" style="background: #fff; border: 1px solid #ddd; padding: 1.5rem; border-radius: 8px; display: flex; justify-content: space-between; align-items: center;">
                                <span class="summary-label" style="font-weight: 600; color: #666;">Total Votes Cast</span>
                                <span class="summary-value" style="font-size: 2rem; font-weight: 700; color: #2563eb;"><?php echo $total_votes; ?></span>
                            </div>
                        </div>

                        <?php if (!empty($results)): ?>
                            <div class="table-wrapper">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Candidate</th>
                                            <th style="width: 140px;">Votes</th>
                                            <th style="width: 200px;">Percentage</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($results as $result): ?>
                                            <?php
                                                if ($total_votes > 0) {
                                                    $percentage = ($result['votes'] / $total_votes) * 100;
                                                } else {
                                                    $percentage = 0;
                                                }
                                            ?>
                                            <tr>
                                                <td>
                                                    <div style="font-weight: 600; font-size: 14px;">
                                                        <?php echo htmlspecialchars($result['name']); ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge badge-soft-dark" style="background: #f1f5f9; padding: 4px 8px; border-radius: 4px; font-weight: 600;">
                                                        <?php echo $result['votes']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="progress" style="background: #f1f5f9; height: 8px; border-radius: 4px; margin-bottom: 4px;">
                                                        <div class="progress-bar" style="width: <?php echo $percentage; ?>%; background: #2563eb; height: 100%; border-radius: 4px;"></div>
                                                    </div>
                                                    <span class="progress-label" style="font-size: 12px; color: #666;"><?php echo number_format($percentage, 2); ?>%</span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <p class="refresh-info">Page auto-refreshes every 30 seconds to show latest counts.</p>
                        <?php else: ?>
                            <p class="empty-state">No votes have been cast yet or no candidates registered.</p>
                        <?php endif; ?>
                    </section>
                <?php else: ?>
                    <section class="gov-section" style="text-align: center; padding: 4rem 2rem;">
                        <div style="font-size: 4rem; margin-bottom: 1.5rem;">🔒</div>
                        <h2>Results are currently hidden</h2>
                        <p style="color: var(--text-soft); max-width: 500px; margin: 0 auto;">The administrator has disabled live results visibility. Please check back after the election is complete.</p>
                    </section>
                <?php endif; ?>
                
                <div style="text-align: center; margin-top: 24px;">
                    <a href="home.php" class="btn btn-secondary">Back to Home</a>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>

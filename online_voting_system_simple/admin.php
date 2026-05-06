<?php
require 'config.php';

// Ensure only admins can access this page
if (!isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit();
}

// Handle add candidate
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $candidate_name = trim($_POST['candidate_name'] ?? '');
    if ($candidate_name !== '') {
        $candidate_name_safe = mysqli_real_escape_string($conn, $candidate_name);
        $sql = "INSERT INTO candidates (name) VALUES ('" . $candidate_name_safe . "')";
        mysqli_query($conn, $sql);
    }
}

// Handle set voting date
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'set_date') {
    $voting_date_input = trim($_POST['voting_date'] ?? '');
    if ($voting_date_input !== '') {
        $voting_date_safe = mysqli_real_escape_string($conn, $voting_date_input);
        // update only voting_date
        $sql = "UPDATE voting_dates SET voting_date = '$voting_date_safe' WHERE id = 1";
        mysqli_query($conn, $sql);
    }
}

// Handle results toggle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_results') {
    $results_enabled = isset($_POST['results_enabled']) ? 1 : 0;
    $sql = "UPDATE voting_dates SET results_enabled = $results_enabled WHERE id = 1";
    mysqli_query($conn, $sql);
}

// Handle remove candidate
if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'remove') {
    $candidate_id = mysqli_real_escape_string($conn, $_GET['id']);
    mysqli_query($conn, "DELETE FROM candidates WHERE id = '" . $candidate_id . "'");
    header("Location: admin.php");
    exit();
}

// Prepare data for dashboard
$candidates = [];
$results = [];
$total_votes = 0;
$voting_date = '';
$results_enabled = 0;

// Get all candidates
$candidates_sql = "SELECT * FROM candidates";
$candidates_result = mysqli_query($conn, $candidates_sql);
if ($candidates_result) {
    while ($row = mysqli_fetch_assoc($candidates_result)) {
        $candidates[] = $row;
    }
}

// Get current voting date and results toggle (single row with id=1)
$voting_date_sql = "SELECT voting_date, results_enabled FROM voting_dates WHERE id = 1";
$voting_date_result = mysqli_query($conn, $voting_date_sql);
if ($voting_date_result && $row = mysqli_fetch_assoc($voting_date_result)) {
    $voting_date = $row['voting_date'];
    $results_enabled = (int)$row['results_enabled'];
}

// Get vote results and total votes
$results_sql = "SELECT c.id, c.name, COUNT(v.id) AS votes
                FROM candidates c
                LEFT JOIN votes v ON c.id = v.candidate_id
                GROUP BY c.id, c.name";
$results_result = mysqli_query($conn, $results_sql);
if ($results_result) {
    while ($row = mysqli_fetch_assoc($results_result)) {
        $results[] = $row;
        $total_votes += (int)$row['votes'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Voting System - Admin Panel</title>
    <link rel="stylesheet" href="static/style.css">
</head>
<body class="admin-override">
    <?php include 'includes/header.php'; ?>

    <main class="gov-page">
        <div class="gov-container">
            <section class="admin-hero">
                <div class="gov-hero-left">
                    <h2>Admin dashboard</h2>
                    <p>Configure candidates, voting dates, and monitor results from a single, secure interface.</p>
                    <div class="gov-hero-actions">
                        <a class="btn btn-primary" href="#section-add">Add Candidate</a>
                        <a class="btn btn-secondary" href="#section-results">View Results</a>
                    </div>
                </div>
                <div class="gov-hero-right">
                    <div class="gov-notice">
                        <h3>Current voting status</h3>
                        <ul>
                            <li>
                                Voting date:
                                <?php if (!empty($voting_date)): ?>
                                    <strong><?php echo htmlspecialchars($voting_date); ?></strong>
                                <?php else: ?>
                                    <strong>Not set</strong>
                                <?php endif; ?>
                            </li>
                            <li>
                                Live Results:
                                <?php if ($results_enabled): ?>
                                    <strong style="color: #22c55e;">Enabled</strong>
                                <?php else: ?>
                                    <strong style="color: #ef4444;">Disabled</strong>
                                <?php endif; ?>
                            </li>
                            <li>Total registered candidates: <strong><?php echo count($candidates); ?></strong></li>
                            <li>Total votes cast so far: <strong><?php echo $total_votes; ?></strong></li>
                        </ul>
                    </div>
                </div>
            </section>

            <section class="gov-section gov-grid-2">
                <a class="gov-tile" href="#section-add">
                    <div class="gov-tile-icon" aria-hidden="true">➕</div>
                    <div>
                        <h4>Add Candidate</h4>
                        <p>Create a new candidate record for the ballot.</p>
                    </div>
                </a>
                <a class="gov-tile" href="#section-date">
                    <div class="gov-tile-icon" aria-hidden="true">📅</div>
                    <div>
                        <h4>Voting Date</h4>
                        <p>Configure the official date on which voting is allowed.</p>
                    </div>
                </a>
                <a class="gov-tile" href="#section-toggle">
                    <div class="gov-tile-icon" aria-hidden="true">🔒</div>
                    <div>
                        <h4>Results Toggle</h4>
                        <p>Turn live results visibility on or off.</p>
                    </div>
                </a>
                <a class="gov-tile" href="#section-manage">
                    <div class="gov-tile-icon" aria-hidden="true">📋</div>
                    <div>
                        <h4>Manage Candidates</h4>
                        <p>View and remove candidates from the ballot.</p>
                    </div>
                </a>
            </section>

            <section class="gov-section gov-grid-2">
                <!-- Add Candidate -->
                <section class="card-panel" id="section-add">
                    <div class="card-header">
                        <h2>Add New Candidate</h2>
                        <p>Add candidates who will appear on the ballot.</p>
                    </div>
                    <form method="POST" class="form-vertical">
                        <input type="hidden" name="action" value="add">
                        <label class="form-label">
                            Candidate Name
                            <input type="text" name="candidate_name" class="input" placeholder="Enter candidate name" required>
                        </label>
                        <button type="submit" class="btn btn-primary">Add Candidate</button>
                    </form>
                </section>

                <!-- Set Voting Date -->
                <section class="card-panel" id="section-date">
                    <div class="card-header">
                        <h2>Set Voting Date</h2>
                        <p>Choose the date when voting will be open.</p>
                    </div>
                    <form method="POST" class="form-vertical">
                        <input type="hidden" name="action" value="set_date">
                        <div class="form-group">
                            <label class="form-label">Voting Date</label>
                            <input type="date" name="voting_date" class="input" value="<?php echo htmlspecialchars($voting_date); ?>" required>
                        </div>
                        <button type="submit" class="btn btn-secondary">Save Date</button>
                    </form>
                </section>
            </section>

            <!-- Live Results Toggle Section -->
            <section class="gov-section" id="section-toggle">
                <section class="card-panel" style="border-left: 5px solid <?php echo $results_enabled ? '#22c55e' : '#ef4444'; ?>;">
                    <div class="card-header">
                        <h2>Live Results Visibility</h2>
                        <p>Toggle whether voters can see real-time results on the home and results page.</p>
                    </div>
                    <form method="POST">
                        <input type="hidden" name="action" value="toggle_results">
                        <div class="results-toggle-ui" style="display: flex; align-items: center; justify-content: space-between; padding: 1.5rem; background: var(--bg-card-soft); border-radius: 8px;">
                            <div>
                                <h3 style="margin: 0; color: <?php echo $results_enabled ? '#22c55e' : '#ef4444'; ?>;">
                                    <?php echo $results_enabled ? 'PUBLIC RESULTS: ON' : 'PUBLIC RESULTS: OFF'; ?>
                                </h3>
                                <p style="margin: 5px 0 0; font-size: 13px; color: var(--text-soft);">
                                    Currently: <?php echo $results_enabled ? 'Voters can see results' : 'Results are hidden from voters'; ?>
                                </p>
                            </div>
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <label class="switch" style="position: relative; display: inline-block; width: 60px; height: 34px;">
                                    <input type="checkbox" name="results_enabled" value="1" <?php echo $results_enabled ? 'checked' : ''; ?> onchange="this.form.submit()" style="opacity: 0; width: 0; height: 0;">
                                    <span class="slider round" style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: <?php echo $results_enabled ? '#22c55e' : '#ccc'; ?>; transition: .4s; border-radius: 34px;">
                                        <span style="position: absolute; content: ''; height: 26px; width: 26px; left: <?php echo $results_enabled ? '26px' : '4px'; ?>; bottom: 4px; background-color: white; transition: .4s; border-radius: 50%;"></span>
                                    </span>
                                </label>
                                <button type="submit" class="btn <?php echo $results_enabled ? 'btn-danger' : 'btn-success'; ?>" style="min-width: 120px;">
                                    <?php echo $results_enabled ? 'Turn OFF' : 'Turn ON'; ?>
                                </button>
                            </div>
                        </div>
                    </form>
                </section>
            </section>

            <!-- Manage Candidates -->
            <section class="gov-section" id="section-manage">
                <div class="card-header">
                    <h2>Manage Candidates</h2>
                    <p>View and remove candidates from the ballot.</p>
                </div>

                <?php if (!empty($candidates)): ?>
                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 80px;">ID</th>
                                    <th>Candidate Name</th>
                                    <th style="width: 130px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($candidates as $candidate): ?>
                                    <tr>
                                        <td>#<?php echo $candidate['id']; ?></td>
                                        <td><?php echo htmlspecialchars($candidate['name']); ?></td>
                                        <td>
                                            <a href="admin.php?action=remove&id=<?php echo $candidate['id']; ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Delete this candidate?');">
                                                Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="empty-state">No candidates available yet. Add one above to get started.</p>
                <?php endif; ?>
            </section>

            <!-- Vote Results -->
            <section class="gov-section" id="section-results">
                <div class="card-header">
                    <h2>Vote Results</h2>
                    <p>See live vote counts and percentages for each candidate.</p>
                </div>

                <?php if (!empty($results)): ?>
                    <div class="results-summary">
                        <div class="summary-item">
                            <span class="summary-label">Total Votes Cast</span>
                            <span class="summary-value"><?php echo $total_votes; ?></span>
                        </div>
                    </div>

                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Candidate</th>
                                    <th style="width: 140px;">Votes</th>
                                    <th style="width: 160px;">Percentage</th>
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
                                        <td><?php echo htmlspecialchars($result['name']); ?></td>
                                        <td>
                                            <span class="badge badge-soft-dark">
                                                <?php echo $result['votes']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="progress">
                                                <div class="progress-bar" style="width: <?php echo $percentage; ?>%;"></div>
                                            </div>
                                            <span class="progress-label"><?php echo number_format($percentage, 2); ?>%</span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="empty-state">No votes have been cast yet.</p>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>

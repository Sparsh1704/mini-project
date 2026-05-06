<header class="header gov-header">
    <div class="gov-header-inner">
        <div class="gov-brand">
            <div class="gov-emblem" aria-hidden="true">Vote</div>
            <div class="gov-brand-text">
                <h1 class="gov-title">Online Voting System</h1>
                <p class="gov-tagline">Securely cast your ballot</p>
            </div>
        </div>
        <nav class="gov-nav">
            <a class="gov-nav-link" href="home.php">Home</a>
            <a class="gov-nav-link" href="live_results.php">Live Results</a>
            <?php if (isset($_SESSION['is_admin'])): ?>
                <a class="gov-nav-link" href="admin.php">Admin Panel</a>
            <?php endif; ?>
            <?php if (isset($_SESSION['username'])): ?>
                <a class="gov-nav-link" href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
            <?php else: ?>
                <a class="gov-nav-link" href="login.php">Login</a>
                <a class="gov-nav-link" href="signup.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

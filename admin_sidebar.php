<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar premium-sidebar">
    <div class="sidebar-top">
        <div class="brand-box">
            <div class="brand-logo">💖</div>
            <div class="brand-text">
                <h2>SupportCircle</h2>
                <span>Admin Panel</span>
            </div>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li class="<?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>">
            <a href="dashboard.php">
                <span class="menu-icon">📊</span>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="<?php echo ($currentPage == 'manage_requests.php') ? 'active' : ''; ?>">
            <a href="manage_requests.php">
                <span class="menu-icon">📂</span>
                <span>Manage Requests</span>
            </a>
        </li>

        <li class="<?php echo ($currentPage == 'verify_requests.php') ? 'active' : ''; ?>">
            <a href="verify_requests.php">
                <span class="menu-icon">✅</span>
                <span>Verify Requests</span>
            </a>
        </li>

        <li class="<?php echo ($currentPage == 'donations.php') ? 'active' : ''; ?>">
            <a href="donations.php">
                <span class="menu-icon">💰</span>
                <span>Donations</span>
            </a>
        </li>

        <li class="<?php echo ($currentPage == 'users.php') ? 'active' : ''; ?>">
            <a href="users.php">
                <span class="menu-icon">👥</span>
                <span>Users</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-bottom">
        <a href="logout.php" class="logout-btn">
            <span class="menu-icon">🚪</span>
            <span>Logout</span>
        </a>
    </div>
</div>

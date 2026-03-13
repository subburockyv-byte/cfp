<?php
session_start();
include('../includes/db.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include('../includes/admin_header.php');   
include('../includes/admin_sidebar.php');

/* =========================
   DASHBOARD SUMMARY QUERIES
========================= */

$totalRequests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM help_requests"))['total'];

$pendingRequests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM help_requests WHERE status='pending'"))['total'];

$verifiedRequests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM help_requests WHERE status='verified'"))['total'];

$rejectedRequests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM help_requests WHERE status='rejected'"))['total'];

$totalDonationsCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM donations WHERE payment_status='success'"))['total'];

$totalAmountRaised = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(amount),0) AS total FROM donations WHERE payment_status='success'"))['total'];

$activeCampaigns = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM help_requests WHERE status='verified' AND amount_raised < required_amount"))['total'];

$emergencyCases = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM help_requests WHERE category='Emergency'"))['total'];

$totalUsers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];

$completedCampaigns = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM help_requests WHERE status='completed'"))['total'];

$recentRequests = mysqli_query($conn, "
    SELECT hr.*, u.full_name 
    FROM help_requests hr
    JOIN users u ON hr.user_id = u.id
    ORDER BY hr.created_at DESC
    LIMIT 5
");
?>

<div class="main-content">

    <!-- PREMIUM PAGE TITLE -->
    <div class="premium-admin-title">
        <div class="title-left">
            <h1>💖 SupportCircle Admin Panel</h1>
            <p>Smart monitoring for trusted crowdfunding campaigns</p>
        </div>
    </div>

    <!-- TOPBAR -->
    <div class="topbar premium-topbar">
        <div>
            <h1>📊 Admin Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['admin_name']); ?> 👋</p>
        </div>
    </div>

    <!-- HERO -->
    <div class="hero-banner premium-hero">
        <div class="hero-text">
            <h2>SupportCircle – Verified Micro Donation Platform</h2>
            <p>
                Empowering people through trusted crowdfunding for health, education, and emergency needs.
                Small donations create a big impact.
            </p>
        </div>
        <div class="hero-stats">
            <span>₹<?php echo number_format($totalAmountRaised, 2); ?> Raised</span>
        </div>
    </div>

    <!-- PREMIUM CARDS -->
    <div class="cards-grid premium-cards-grid">

        <div class="card luxury-card glass-card glow-blue floating-card">
            <div class="card-icon">📂</div>
            <h3>Total Requests Submitted</h3>
            <p><?php echo $totalRequests; ?></p>
            <span>All submitted campaigns</span>
        </div>

        <div class="card luxury-card glass-card glow-orange floating-card">
            <div class="card-icon">⏳</div>
            <h3>Pending Verifications</h3>
            <p><?php echo $pendingRequests; ?></p>
            <span>Need admin review</span>
        </div>

        <div class="card luxury-card glass-card glow-green floating-card">
            <div class="card-icon">✅</div>
            <h3>Verified Cases</h3>
            <p><?php echo $verifiedRequests; ?></p>
            <span>Approved by admin</span>
        </div>

        <div class="card luxury-card glass-card glow-red floating-card">
            <div class="card-icon">❌</div>
            <h3>Rejected Cases</h3>
            <p><?php echo $rejectedRequests; ?></p>
            <span>Requests not approved</span>
        </div>

        <div class="card luxury-card glass-card glow-purple floating-card">
            <div class="card-icon">💰</div>
            <h3>Total Donations Count</h3>
            <p><?php echo $totalDonationsCount; ?></p>
            <span>Successful contributions</span>
        </div>

        <div class="card luxury-card glass-card glow-dark floating-card featured-card">
            <div class="card-icon">💎</div>
            <h3>Total Amount Raised</h3>
            <p>₹<?php echo number_format($totalAmountRaised, 2); ?></p>
            <span>Successful UPI contributions</span>
        </div>

        <div class="card luxury-card glass-card glow-pink floating-card">
            <div class="card-icon">🚀</div>
            <h3>Active Campaigns</h3>
            <p><?php echo $activeCampaigns; ?></p>
            <span>Currently collecting donations</span>
        </div>

        <div class="card luxury-card glass-card glow-teal floating-card">
            <div class="card-icon">🚨</div>
            <h3>Emergency Cases</h3>
            <p><?php echo $emergencyCases; ?></p>
            <span>Urgent support needed</span>
        </div>

        <div class="card luxury-card glass-card glow-indigo floating-card">
            <div class="card-icon">👥</div>
            <h3>Total Users</h3>
            <p><?php echo $totalUsers; ?></p>
            <span>Registered platform members</span>
        </div>

        <div class="card luxury-card glass-card glow-gold floating-card">
            <div class="card-icon">🏆</div>
            <h3>Completed Campaigns</h3>
            <p><?php echo $completedCampaigns; ?></p>
            <span>Target achieved</span>
        </div>
    </div>

    <div class="dashboard-sections">
        <!-- LEFT PANEL -->
        <div class="panel large-panel premium-panel glass-panel">
            <div class="panel-header">
                <h2>📌 Recent Campaign Requests</h2>
                <span>Latest 5 submissions</span>
            </div>

            <div class="table-wrapper premium-table-wrapper">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Requester</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Target</th>
                            <th>Raised</th>
                            <th>Status</th>
                            <th>Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($recentRequests)) { 
                            $progress = 0;
                            if ($row['required_amount'] > 0) {
                                $progress = ($row['amount_raised'] / $row['required_amount']) * 100;
                            }
                            if ($progress > 100) $progress = 100;
                        ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo htmlspecialchars($row['category']); ?></td>
                            <td>₹<?php echo number_format($row['required_amount'], 2); ?></td>
                            <td>₹<?php echo number_format($row['amount_raised'], 2); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo strtolower($row['status']); ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td>
                                <div class="progress-box premium-progress-box">
                                    <div class="progress-bar premium-progress-bar" style="width: <?php echo $progress; ?>%;"></div>
                                </div>
                                <small><?php echo round($progress); ?>%</small>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="panel small-panel premium-panel glass-panel">
            <div class="panel-header">
                <h2>💡 Project Highlights</h2>
            </div>

            <div class="highlight-box premium-highlight-box">
                <div class="highlight-item">
                    <h4>🔐 Verified Requests Only</h4>
                    <p>Admin checks proof before campaign goes live.</p>
                </div>

                <div class="highlight-item">
                    <h4>💸 Micro Donations</h4>
                    <p>Even ₹1 / ₹2 donations can make a big impact.</p>
                </div>

                <div class="highlight-item">
    <h4>📊 Fund Progress Simulation</h4>
    <p>Safe demo mode for hackathon — no real transactions required.</p>

    <?php
        $demoProgress = 76; // you can change this value manually
    ?>
    
    <div class="sim-progress-wrap">
        <div class="sim-progress-bar" style="width: <?php echo $demoProgress; ?>%;"></div>
    </div>
    <small><?php echo $demoProgress; ?>% Demo Funding Progress</small>
</div>

                <div class="highlight-item">
                    <h4>🤝 Community Trust</h4>
                    <p>Helpers today can receive support tomorrow.</p>
                </div>

                <div class="highlight-item">
                    <h4>🚨 Emergency First</h4>
                    <p>Emergency campaigns can be highlighted for urgent needs.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/admin_footer.php'); ?>

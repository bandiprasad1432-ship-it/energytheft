<?php
require_once 'db.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user's consumption statistics
$stmt = $pdo->prepare("SELECT SUM(consumption_kwh) as total_consumption, COUNT(*) as readings_count FROM energy_consumption WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$stats = $stmt->fetch();

// Get recent theft reports
$stmt = $pdo->prepare("SELECT * FROM theft_reports WHERE user_id = ? ORDER BY reported_date DESC LIMIT 5");
$stmt->execute([$_SESSION['user_id']]);
$reports = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Energy Theft System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <h2>Energy Theft Detection</h2>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="energy.php">Energy Monitor</a>
            <a href="theft.php">Theft Reports</a>
            <a href="logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a>
        </div>
    </nav>
    
    <div class="dashboard-container">
        <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Consumption</h3>
                <p class="stat-value"><?php echo number_format($stats['total_consumption'] ?? 0, 2); ?> kWh</p>
            </div>
            <div class="stat-card">
                <h3>Readings Count</h3>
                <p class="stat-value"><?php echo $stats['readings_count'] ?? 0; ?></p>
            </div>
            <div class="stat-card">
                <h3>Theft Alerts</h3>
                <p class="stat-value"><?php echo count($reports); ?></p>
            </div>
        </div>
        
        <div class="reports-section">
            <h2>Recent Theft Reports</h2>
            <?php if(count($reports) > 0): ?>
                <table class="data-table">
                    <thead>
                        <tr><th>Date</th><th>Anomaly Score</th><th>Status</th><th>Description</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($reports as $report): ?>
                        <tr>
                            <td><?php echo $report['reported_date']; ?></td>
                            <td><?php echo $report['anomaly_score']; ?>%</td>
                            <td><?php echo $report['status']; ?></td>
                            <td><?php echo $report['description']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No theft reports found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
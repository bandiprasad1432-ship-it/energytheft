<?php
require_once 'db.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get all theft reports
$stmt = $pdo->prepare("SELECT * FROM theft_reports WHERE user_id = ? ORDER BY reported_date DESC");
$stmt->execute([$_SESSION['user_id']]);
$reports = $stmt->fetchAll();

// Get statistics
$stmt = $pdo->prepare("SELECT status, COUNT(*) as count FROM theft_reports WHERE user_id = ? GROUP BY status");
$stmt->execute([$_SESSION['user_id']]);
$stats = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Theft Reports</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <h2>Theft Detection Reports</h2>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="energy.php">Energy Monitor</a>
            <a href="theft.php">Theft Reports</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>
    
    <div class="container">
        <h1>Energy Theft Analysis</h1>
        
        <div class="stats-grid">
            <?php foreach($stats as $stat): ?>
            <div class="stat-card">
                <h3><?php echo ucfirst($stat['status']); ?></h3>
                <p class="stat-value"><?php echo $stat['count']; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        
        <h2>Detailed Reports</h2>
        <?php if(count($reports) > 0): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Meter Number</th>
                        <th>Anomaly Score</th>
                        <th>Status</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($reports as $report): ?>
                    <tr>
                        <td><?php echo $report['reported_date']; ?></td>
                        <td><?php echo $report['meter_number']; ?></td>
                        <td>
                            <div class="anomaly-bar">
                                <div class="anomaly-fill" style="width: <?php echo $report['anomaly_score']; ?>%"></div>
                                <span><?php echo $report['anomaly_score']; ?>%</span>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo $report['status']; ?>">
                                <?php echo ucfirst($report['status']); ?>
                            </span>
                        </td>
                        <td><?php echo $report['description']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No theft reports generated yet.</p>
        <?php endif; ?>
    </div>
</body>
</html>
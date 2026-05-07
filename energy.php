<?php
require_once 'db.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $meter_reading = $_POST['meter_reading'];
    $reading_date = $_POST['reading_date'];
    
    // Get previous reading
    $stmt = $pdo->prepare("SELECT meter_reading FROM energy_consumption WHERE user_id = ? ORDER BY reading_date DESC LIMIT 1");
    $stmt->execute([$_SESSION['user_id']]);
    $previous = $stmt->fetch();
    
    $consumption = 0;
    if($previous) {
        $consumption = $meter_reading - $previous['meter_reading'];
    }
    
    $stmt = $pdo->prepare("INSERT INTO energy_consumption (user_id, meter_reading, reading_date, consumption_kwh) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $meter_reading, $reading_date, $consumption]);
    
    // Theft detection logic
    if($consumption > 1000) {
        $stmt = $pdo->prepare("INSERT INTO theft_reports (user_id, meter_number, anomaly_score, description) VALUES (?, (SELECT meter_number FROM users WHERE id = ?), ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $_SESSION['user_id'], 85, "Unusually high consumption detected: $consumption kWh"]);
    }
    
    $success = "Energy reading recorded successfully!";
}

// Get consumption history
$stmt = $pdo->prepare("SELECT * FROM energy_consumption WHERE user_id = ? ORDER BY reading_date DESC LIMIT 10");
$stmt->execute([$_SESSION['user_id']]);
$history = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Energy Monitor</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <h2>Energy Monitor</h2>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="energy.php">Energy Monitor</a>
            <a href="theft.php">Theft Reports</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>
    
    <div class="container">
        <h1>Submit Energy Reading</h1>
        <?php if(isset($success)): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <input type="number" step="0.01" name="meter_reading" placeholder="Current Meter Reading (kWh)" required>
            <input type="date" name="reading_date" required>
            <button type="submit" class="btn btn-primary">Submit Reading</button>
        </form>
        
        <h2>Consumption History</h2>
        <table class="data-table">
            <thead>
                <tr><th>Date</th><th>Meter Reading</th><th>Consumption (kWh)</th></tr>
            </thead>
            <tbody>
                <?php foreach($history as $record): ?>
                <tr>
                    <td><?php echo $record['reading_date']; ?></td>
                    <td><?php echo number_format($record['meter_reading'], 2); ?></td>
                    <td><?php echo number_format($record['consumption_kwh'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
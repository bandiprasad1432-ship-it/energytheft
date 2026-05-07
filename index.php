<?php
require_once 'db.php';

if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Energy Theft Detection System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="hero">
            <h1>Energy Theft Detection System</h1>
            <p>Monitor, Detect, and Prevent Energy Theft</p>
            <div class="buttons">
                <a href="login.php" class="btn btn-primary">Login</a>
                <a href="register.php" class="btn btn-secondary">Register</a>
            </div>
        </div>
        
        <div class="features">
            <div class="feature">
                <h3>Real-time Monitoring</h3>
                <p>Track energy consumption patterns in real-time</p>
            </div>
            <div class="feature">
                <h3>Anomaly Detection</h3>
                <p>AI-powered detection of unusual consumption</p>
            </div>
            <div class="feature">
                <h3>Reports & Analytics</h3>
                <p>Generate detailed theft analysis reports</p>
            </div>
        </div>
    </div>
</body>
</html>
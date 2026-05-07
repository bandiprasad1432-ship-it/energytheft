<?php
require_once 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $address = $_POST['address'];
    $meter_number = $_POST['meter_number'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, address, meter_number) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$username, $email, $password, $address, $meter_number]);
        header("Location: login.php?registered=1");
        exit();
    } catch(PDOException $e) {
        $error = "Username, email, or meter number already exists!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Energy Theft System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="register-container">
        <h2>Create New Account</h2>
        <?php if(isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <textarea name="address" placeholder="Your Address" required></textarea>
            <input type="text" name="meter_number" placeholder="Meter Number" required>
            <button type="submit" class="btn btn-primary">Register</button>
        </form>
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>
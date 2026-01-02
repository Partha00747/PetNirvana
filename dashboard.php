<?php
// Start session and include DB connection
session_start();
include 'connection.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Pet Nirvana</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 40px 20px;
            background: #f4f4f4;
            text-align: center;
        }

        h1 {
            color: #333;
        }

        .welcome-box {
            background: #fff;
            padding: 30px;
            margin: auto;
            max-width: 500px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-radius: 10px;
        }

        .button {
            background: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            margin-top: 20px;
            display: inline-block;
            border-radius: 5px;
            font-weight: bold;
        }

        .button.logout {
            background: #f44336;
        }
    </style>
</head>
<body>

<div class="welcome-box">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h1>
    <p>You are successfully logged in to your Pet Nirvana dashboard.</p>

    <a href="logout.php" class="button logout">Logout</a>
</div>

</body>
</html>

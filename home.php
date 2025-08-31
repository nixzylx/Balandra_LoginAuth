<?php
require 'database.php';
require 'auth.php';

//session_start();

$db = (new Database())->connect();
$auth = new Auth($db);

if (!$auth->check()) {
    header("Location: login.php");
    exit;
}

$user = $auth->student();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background: #333;
            color: #fff;
            padding: 1rem;
        }
        .navbar h2 {
            margin: 0;
            display: inline-block;
        }
        .navbar a {
            color: #fff;
            text-decoration: none;
            float: right;
            margin-left: 20px;
        }
        .container {
            margin: 2rem;
            background: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0px 2px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        .profile-img {
            display: block;
            margin: -1rem auto;
            width: 170px;   /* make it smaller */
            height: 170px;
            border-radius: 20%; 
            object-fit: cover;  /* crops nicely inside the circle */
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>Home</h2>
        <a href="logout.php">Logout</a>
    </div>

    <div class="container">
        <h3>Welcome, <?php echo htmlspecialchars($user); ?> 👋</h3>
        <p>You have successfully logged in.</p>
        <img src="51gk0qxOyfL._UF350,350_QL80_.jpg" alt="Profile Picture" class="profile-img">
    </div>

</body>
</html>

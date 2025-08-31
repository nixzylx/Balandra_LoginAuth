<?php 
require 'database.php';
require 'auth.php';

$db = (new Database())->connect();
$auth = new Auth($db);

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($auth->register($email, $password)) {
        header("Location: login.php"); // go back to login after successful register
        exit;
    } else {
        $message = "Registration failed. Try again";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
      
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #74b9ff, #a29bfe);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background: #fff;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 400px;
            text-align: center;
            animation: fadeIn 0.8s ease;
        }

        .card h2 {
            margin-bottom: 20px;
            color: #2d3436;
        }

        form input {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            font-size: 15px;
            transition: border 0.3s;
        }

        form input:focus {
            border: 1px solid #0984e3;
            box-shadow: 0 0 5px rgba(9,132,227,0.3);
        }

        button {
            width: 95%;
            padding: 12px;
            background: #0984e3;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
        }

        button:hover {
            background: #0652dd;
        }

        p {
            color: red;
            margin: 10px 0;
        }

        a {
            display: inline-block;
            margin-top: 10px;
            color: #0984e3;
            text-decoration: none;
            font-size: 14px;
        }

        a:hover {
            text-decoration: underline;
        }

        
        
    </style>
</head>
<body>

<div class="card">
    <h2>Create Account</h2>
    <form method="post">
        <input type="email" name="email" placeholder="Email" required> 
        <input type="password" name="password" placeholder="Password" required> 
        <button type="submit">Register</button>
    </form>

    <?php if ($message): ?>
        <p><?= $message; ?></p>
    <?php endif; ?>

    <a href="login.php">Already have an account? Login</a>
</div>
    
</body>
</html>

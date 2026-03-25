<?php
session_start();
include 'connect.php';

// Check if admin is already logged in
if(isset($_SESSION['admin'])){
    header("Location: admin_dashboard.php");
    exit();
}

// Handle login form submission
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    if(!$stmt){
        die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){
        $admin = $result->fetch_assoc();

        if(password_verify($password, $admin['password'])){
            $_SESSION['admin'] = $admin['username'];

            // Remember Me
            if(isset($_POST['remember'])){
                setcookie('admin_user', $username, time() + (30*24*60*60), "/");
            } else {
                setcookie('admin_user', "", time() - 3600, "/");
            }

            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Wrong password!";
        }
    } else {
        $error = "Admin not found!";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body {
            margin:0;
            padding:0;
            font-family:'Segoe UI', sans-serif;
            background: linear-gradient(to right,#1e3c72,#2a5298);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-form {
            width:320px;
            padding:30px;
            border-radius:15px;
            background:#ffffff;
            box-shadow:0 10px 25px rgba(0,0,0,0.2);
            text-align:center;
        }

        .logo {
            width:80px;
            height:80px;
            margin-bottom:10px;
        }

        h2 {
            margin-bottom:20px;
            color:#333;
        }

        input {
            width:100%;
            padding:12px;
            margin:8px 0;
            border-radius:8px;
            border:1px solid #ccc;
            outline:none;
            transition:0.3s;
        }

        input:focus {
            border-color:#2a5298;
            box-shadow:0 0 5px rgba(42,82,152,0.3);
        }

        .checkbox-container {
            display:flex;
            align-items:center;
            justify-content:flex-start;
            margin:10px 0;
        }

        .checkbox-container input[type="checkbox"] {
            margin-right:8px;
        }

        button {
            width:100%;
            padding:12px;
            margin-top:10px;
            border:none;
            border-radius:8px;
            background:#2a5298;
            color:white;
            font-size:15px;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover {
            background:#1e3c72;
        }

        .back-button {
            display:block;
            width:100%;
            padding:12px;
            margin-top:10px;
            text-align:center;
            border-radius:8px;
            background-color:#f1f1f1;
            color:#333;
            border:1px solid #ccc;
            text-decoration:none;
            font-size:14px;
        }

        .back-button:hover {
            background-color:#ddd;
        }

        .footer {
            margin-top:15px;
            font-size:12px;
            color:#777;
        }

        .error {
            color:red;
            font-size:13px;
            margin-bottom:10px;
        }
    </style>
</head>
<body>

<div class="login-form">

    <img src="school.jpg" alt="School Logo" class="logo">

    <h2>Admin Login</h2>

    <!-- Display error message -->
    <?php if(isset($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <!-- Login form -->
    <form method="POST">
        <input type="text" name="username" placeholder="Username"
        value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>" required>

        <input type="password" name="password" placeholder="Password" required>

        <div class="checkbox-container">
            <input type="checkbox" name="remember" id="remember"
            <?= isset($_COOKIE['admin_user']) ? 'checked' : '' ?>>
            <label for="remember">Remember Me</label>
        </div>

        <button type="submit" name="login">Login</button>
    </form>

    <!-- Back to home button -->
    <a href="index.php" class="back-button">Back to Home</a>

    <div class="footer">
        School Management System
    </div>

</div>

</body>
</html>
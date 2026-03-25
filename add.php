<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php"); // Redirect to login if not admin
    exit();
}

include 'connect.php';

if(isset($_POST['submit'])){
    $stmt = $conn->prepare("INSERT INTO students (name, surname, grade) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $_POST['name'], $_POST['surname'], $_POST['grade']);
    $stmt->execute();

    // ✅ Make sure this matches your dashboard file exactly
    header("Location: admin_dashboard.php"); 
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Register Student</h2>

<form method="POST">
<input type="text" name="name" placeholder="Name" required><br>
<input type="text" name="surname" placeholder="Surname" required><br>
<input type="text" name="grade" placeholder="Grade" required><br>
<button type="submit" name="submit" class="add">Register</button>
</form>

</div>

</body>
</html>

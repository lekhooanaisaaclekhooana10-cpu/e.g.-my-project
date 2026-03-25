<?php
include 'connect.php';

// Initialize message
$msg = "";

// Check if form submitted
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $grade = $_POST['grade'];

    // Prepare statement safely
    $stmt = $conn->prepare("INSERT INTO students (name, surname, grade) VALUES (?, ?, ?)");

    // Check if prepare() succeeded
    if(!$stmt){
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sss", $name, $surname, $grade);

    if($stmt->execute()){
        $msg = "Registration successful!";
    } else {
        $msg = "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>Student Registration</h2>
<form method="POST">
<input type="text" name="name" placeholder="Name" required><br>
<input type="text" name="surname" placeholder="Surname" required><br>
<input type="text" name="grade" placeholder="Grade" required><br>
<button name="register" class="btn">Register</button>
</form>
<p><?php echo $msg; ?></p>
<a href="index.php">Back to Home</a>
</div>
</body>
</html>

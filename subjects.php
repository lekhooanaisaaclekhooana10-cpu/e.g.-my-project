<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
include 'connect.php';

$msg = "";
if(isset($_POST['add'])){
    $subject = $_POST['subject'];
    $stmt = $conn->prepare("INSERT INTO subjects (subject_name) VALUES (?)");
    $stmt->bind_param("s", $subject);
    if($stmt->execute()){
        $msg = "Subject Added Successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>Manage Subjects</title>
</head>
<body>
<div class="container">
<h2>Manage Subjects</h2>

<a href="index.php"><button class="btn edit">Home</button></a>
<a href="admin_dashboard.php"><button class="btn edit">Back to Dashboard</button></a>

<form method="POST">
<input type="text" name="subject" placeholder="Subject Name" required>
<button type="submit" name="add" class="btn add">Add Subject</button>
</form>

<p style="color:green;"><?php echo $msg; ?></p>

<ul>
<?php
$result = $conn->query("SELECT * FROM subjects ORDER BY id DESC");
while($row = $result->fetch_assoc()){
    echo "<li>".$row['subject_name']."</li>";
}
?>
</ul>
</div>
</body>
</html>

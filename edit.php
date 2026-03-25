<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include 'connect.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$back = isset($_GET['back']) ? $_GET['back'] : 'admin_dashboard.php';

$studentRes = $conn->query("SELECT * FROM students WHERE id=$id");
if(!$studentRes || $studentRes->num_rows == 0){
    die("Student not found.");
}
$student = $studentRes->fetch_assoc();

$msg = "";

if($_SERVER['REQUEST_METHOD']=='POST'){
    $name = $conn->real_escape_string($_POST['name']);
    $surname = $conn->real_escape_string($_POST['surname']);
    $grade = $conn->real_escape_string($_POST['grade']);

    $conn->query("UPDATE students SET name='$name', surname='$surname', grade='$grade' WHERE id=$id");
    $msg = "Student updated successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1d2b64, #f8cdda);
        }

        .header {
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 22px;
            letter-spacing: 1px;
        }

        .container {
            width: 400px;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        label {
            font-weight: 500;
            color: #555;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            transition: 0.3s;
        }

        input:focus {
            border-color: #1d2b64;
            box-shadow: 0 0 5px rgba(29,43,100,0.5);
            outline: none;
        }

        .btn {
            width: 48%;
            padding: 10px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        .edit {
            background: #28a745;
            color: white;
        }

        .edit:hover {
            background: #218838;
        }

        .add {
            background: #007bff;
            color: white;
        }

        .add:hover {
            background: #0056b3;
        }

        .btn-group {
            display: flex;
            justify-content: space-between;
        }

        .message {
            text-align: center;
            padding: 10px;
            background: #e6ffed;
            color: #2e7d32;
            border-radius: 8px;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .avatar {
            width: 80px;
            height: 80px;
            background: #1d2b64;
            color: white;
            font-size: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }
    </style>
</head>

<body>

<div class="header">
    🎓 School Management System - Edit Student
</div>

<div class="container">

    <div class="avatar">
        <?= strtoupper(substr($student['name'],0,1)) ?>
    </div>

    <h2>Edit Student</h2>

    <?php if($msg): ?>
        <div class="message"><?= $msg ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>Name</label>
        <input type="text" name="name" value="<?=$student['name']?>" required>

        <label>Surname</label>
        <input type="text" name="surname" value="<?=$student['surname']?>" required>

        <label>Grade</label>
        <input type="text" name="grade" value="<?=$student['grade']?>" required>

        <div class="btn-group">
            <button type="submit" class="btn edit">✔ Update</button>
            <a href="<?=$back?>">
                <button type="button" class="btn add">⬅ Back</button>
            </a>
        </div>

    </form>

</div>

</body>
</html>
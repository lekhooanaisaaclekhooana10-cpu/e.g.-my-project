<?php
session_start();
include 'connect.php';

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}

$result = mysqli_query($conn, "SELECT * FROM students");

while($row = mysqli_fetch_assoc($result)){
    echo "<h3>".$row['name']." ".$row['surname']." (".$row['grade'].")</h3>";

    $id = $row['id'];

    $subjects = mysqli_query($conn, "
        SELECT subjects.subject_name
        FROM student_subjects
        JOIN subjects ON student_subjects.subject_id = subjects.id
        WHERE student_subjects.student_id = '$id'
    ");

    echo "Subjects: ";
    while($sub = mysqli_fetch_assoc($subjects)){
        echo $sub['subject_name'] . ", ";
    }

    echo "<hr>";
}
?>

<a href="dashboard.php">Back</a>
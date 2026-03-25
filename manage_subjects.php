<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}
include 'connect.php';
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>Manage Student Marks</h1>

<a href="admin_dashboard.php"><button class="edit-btn">Back to Registry</button></a>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Surname</th>
<th>Subjects</th>
<th>Average</th>
<th>Actions</th>
</tr>

<?php
$students=$conn->query("SELECT * FROM students ORDER BY id DESC");

while($s=$students->fetch_assoc()){
    $subj_stmt = $conn->prepare("SELECT * FROM subjects WHERE student_id=?");
    if(!$subj_stmt) die("Prepare failed: ".$conn->error);

    $subj_stmt->bind_param("i",$s['id']);
    $subj_stmt->execute();
    $subj_result=$subj_stmt->get_result();

    $total=0;
    $count=0;
    $subj_html="";

    while($row=$subj_result->fetch_assoc()){
        $subj_html .= $row['subject_name']." : ".$row['marks']."<br>";
        if($row['marks']!==null){
            $total += $row['marks'];
            $count++;
        }
    }
    $avg = $count>0 ? round($total/$count,2) : '-';

    echo "<tr>
    <td>{$s['id']}</td>
    <td>{$s['name']}</td>
    <td>{$s['surname']}</td>
    <td>$subj_html</td>
    <td>$avg</td>
    <td><a href='enter_marks.php?id={$s['id']}'><button class='add-btn'>Enter Marks</button></a></td>
    </tr>";
}
?>

</table>
</div>
</body>
</html>

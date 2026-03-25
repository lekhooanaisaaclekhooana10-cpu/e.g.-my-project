<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include 'connect.php';

$student_id = isset($_GET['student_id']) ? (int)$_GET['student_id'] : 0;
if($student_id <= 0){
    die("Invalid student ID.");
}

// Fetch student
$student_query = $conn->query("SELECT * FROM students WHERE id=$student_id");
if(!$student_query) die("Error fetching student: ".$conn->error);

$student = $student_query->fetch_assoc();
if(!$student) die("Student not found.");


// ✅ FETCH ONLY REGISTERED SUBJECTS
$subjects_res = $conn->query("
    SELECT subjects.* 
    FROM subjects
    INNER JOIN student_subjects 
        ON subjects.id = student_subjects.subject_id
    WHERE student_subjects.student_id = $student_id
    ORDER BY subjects.id ASC
");

if(!$subjects_res) die("Error fetching subjects: ".$conn->error);


// Store subjects
$subjects = [];
while($s = $subjects_res->fetch_assoc()){
    $subjects[] = $s;
}


// Fetch marks
$marks = [];
$total_marks = 0;
$subject_count = 0;

foreach($subjects as $sub){
    $sub_id = $sub['id'];

    $mark_res = $conn->query("
        SELECT course_work, exam, final_mark, entered_by 
        FROM marks 
        WHERE student_id=$student_id AND subject_id=$sub_id
    ");

    if($mark_res && $mark_res->num_rows > 0){
        $m = $mark_res->fetch_assoc();
        $marks[$sub['subject_name']] = $m;
        $total_marks += $m['final_mark'];
    } else {
        $marks[$sub['subject_name']] = [
            'course_work'=>0,
            'exam'=>0,
            'final_mark'=>0,
            'entered_by'=>''
        ];
    }

    $subject_count++;
}

// Calculate average
$average = $subject_count ? round($total_marks / $subject_count, 2) : 0;
$result = ($average >= 50) ? "PASS" : "FAIL";

function getGrade($mark){
    if($mark >= 90) return ['A+','Excellent'];
    if($mark >= 80) return ['A','Very Good'];
    if($mark >= 70) return ['B','Good'];
    if($mark >= 60) return ['C','Satisfactory'];
    if($mark >= 50) return ['D','Needs Improvement'];
    if($mark >= 40) return ['E','Must Improve'];
    return ['F','Unsatisfactory'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Report</title>

<style>
body{
    font-family: Arial, sans-serif;
    margin:10px;
    font-size:12px;
}

.report-header{
    display:flex;
    align-items:center;
    justify-content:center;
    border-bottom:1px solid black;
    padding-bottom:5px;
}

.logo img{
    width:70px;
    margin-right:15px;
}

.school-details{
    text-align:center;
}

.school-details h1{
    margin:0;
    font-size:14px;
}

.school-details h2{
    margin:2px 0;
    font-size:13px;
}

.school-details p{
    margin:0;
    font-size:11px;
}

.student-info{
    margin-top:8px;
}

.summary{
    margin-top:5px;
    padding:5px;
    font-weight:bold;
    border:1px solid black;
    display:inline-block;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:8px;
}

th, td{
    border:1px solid black;
    padding:4px;
    text-align:center;
    font-size:11px;
}

th{
    background:#4e73df;
    color:white;
}

.teacher-sign{
    height:25px;
    border-bottom:1px solid black;
}

.signature-section{
    margin-top:25px;
    display:flex;
    justify-content:space-between;
}

.signature{
    width:32%;
    text-align:center;
}

.signature-line{
    border-top:1px solid black;
    margin-top:30px;
    padding-top:3px;
    font-weight:bold;
}

.btn{
    padding:5px 10px;
    margin-top:10px;
    text-decoration:none;
    border-radius:4px;
    color:white;
    font-size:12px;
}

.print-btn{ background:#4e73df; }
.back-btn{ background:#1cc88a; }

@media print{
    .btn{ display:none; }
    body{ margin:5px; }
}
</style>
</head>

<body>

<div class="report-header">
    <div class="logo">
        <img src="school.jpg">
    </div>
    <div class="school-details">
        <h1>SEFATE SA BOPHELO ENGLISH MEDIUM HIGH SCHOOL</h1>
        <h2>Student Academic Report</h2>
        <p>P.O BOX 10949 MASERU 100 | TEL: 266 28317176</p>
    </div>
</div>

<div class="student-info">
<strong>Name:</strong> <?= $student['name']." ".$student['surname'] ?> |
<strong>Class:</strong> <?= $student['grade'] ?> |
<strong>Date:</strong> <?= date("d-M-Y") ?>
</div>

<div class="summary">
Average: <?= $average ?> |
Final Result: <?= $result ?>
</div>

<table>
<tr>
<th>Subject</th>
<th>CW</th>
<th>Exam</th>
<th>Final</th>
<th>Symbol</th>
<th>Remarks</th>
<th>Teacher Sign</th>
</tr>

<?php foreach($marks as $sub_name => $m): 
list($symbol, $remark) = getGrade($m['final_mark']);
?>
<tr>
<td><?= $sub_name ?></td>
<td><?= $m['course_work'] ?></td>
<td><?= $m['exam'] ?></td>
<td><?= $m['final_mark'] ?></td>
<td><?= $symbol ?></td>
<td><?= $remark ?></td>
<td class="teacher-sign"><?= htmlspecialchars($m['entered_by']) ?></td>
</tr>
<?php endforeach; ?>

</table>

<div class="signature-section">
<div class="signature">
<div class="signature-line"></div>
Parent / Guardian
</div>

<div class="signature">
<div class="signature-line"></div>
Class Teacher
</div>

<div class="signature">
<div class="signature-line"></div>
Principal
</div>
</div>

<br>

<a href="#" onclick="window.print()" class="btn print-btn">Print</a>
<a href="admin_dashboard.php" class="btn back-btn">Back</a>

</body>
</html>
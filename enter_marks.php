<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include 'connect.php';

$class = $_GET['class'] ?? '';

// Get all classes
$classes = [];
$res = $conn->query("SELECT DISTINCT grade FROM students ORDER BY grade ASC");
while ($r = $res->fetch_assoc()) {
    $classes[] = $r['grade'];
}

// Get all subjects
$subjects = [];
$res = $conn->query("SELECT * FROM subjects ORDER BY subject_name ASC");
while ($r = $res->fetch_assoc()) {
    $subjects[] = $r;
}

// Get students
$students = [];
if ($class) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE grade=? ORDER BY surname ASC");
    $stmt->bind_param("s", $class);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $students[] = $row;
    }
    $stmt->close();
}

// Save marks
$signature = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_marks'])) {
    foreach ($_POST['marks'] as $sid => $subjects_marks) {
        foreach ($subjects_marks as $sub_id => $mark) {
            $cw = intval($mark['cw']);
            $exam = intval($mark['exam']);
            $final = $cw + $exam;

            $sub_id = intval($sub_id);
            $tres = $conn->query("SELECT teacher_name FROM subjects WHERE id=$sub_id");
            $trow = $tres->fetch_assoc();
            $teacher = $trow['teacher_name'] ?? 'Unknown';

            $check = $conn->query("SELECT * FROM marks WHERE student_id=$sid AND subject_id=$sub_id");
            if ($check->num_rows > 0) {
                $conn->query("UPDATE marks 
                              SET course_work=$cw, exam=$exam, final_mark=$final, entered_by='$teacher' 
                              WHERE student_id=$sid AND subject_id=$sub_id");
            } else {
                $conn->query("INSERT INTO marks(student_id, subject_id, course_work, exam, final_mark, entered_by) 
                              VALUES($sid,$sub_id,$cw,$exam,$final,'$teacher')");
            }
        }
    }
    $signature = $_SESSION['admin'];
}

// Get student subjects
$studentSubjects = [];
foreach ($students as $stu) {
    $sid = $stu['id'];
    $res = $conn->query("
        SELECT subjects.id, subjects.subject_name 
        FROM student_subjects 
        JOIN subjects ON subjects.id = student_subjects.subject_id 
        WHERE student_subjects.student_id=$sid
    ");
    $subs = [];
    while ($r = $res->fetch_assoc()) {
        $subs[] = $r;
    }
    $studentSubjects[$sid] = $subs;
}

// Ranking
$subjectRanks = [];
foreach ($subjects as $s) {
    $sub_id = $s['id'];
    $res = $conn->query("SELECT student_id, final_mark FROM marks WHERE subject_id=$sub_id ORDER BY final_mark DESC");
    $pos = 1;
    while ($r = $res->fetch_assoc()) {
        $subjectRanks[$sub_id][$r['student_id']] = $pos++;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Enter Marks</title>

<style>
body {font-family:Arial;background:#f4f6f9;margin:0;}

/* SIDEBAR */
.sidebar {
    width:220px;
    height:100vh;
    position:fixed;
    background:#1e3c72;
    color:white;
    padding:20px;
}
.sidebar h2 { text-align:center; }
.sidebar a {
    display:block;
    color:white;
    padding:12px;
    margin:10px 0;
    text-decoration:none;
    border-radius:6px;
}
.sidebar a:hover { background:#2a5298; }

/* MAIN */
.main { margin-left:240px; }

/* CONTENT */
.header {background:#2c3e50;color:white;padding:15px;text-align:center;}
.container {width:95%;margin:20px auto;background:white;padding:20px;border-radius:10px;overflow-x:auto;}

select,button {padding:10px;margin:5px;}

table {width:100%;border-collapse:collapse;margin-top:15px;}
th {background:#2c3e50;color:white;white-space:nowrap;}
td,th {padding:8px;text-align:center;white-space:nowrap;}
tr:nth-child(even){background:#f2f2f2;}

input {width:60px;text-align:center;}

.btn {padding:10px;border:none;border-radius:5px;color:white;cursor:pointer;}
.save {background:#28a745;}
.back {background:#007bff;}

.tick {color:green;font-weight:bold;}
.cross {color:red;font-weight:bold;}
.rank {font-weight:bold;color:#ff9800;}
.signature {margin-top:20px;font-style:italic;color:#555;text-align:right;}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>SSB Admin</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="student_register.php">Register Student</a>
    <a href="manage_students.php">Manage Students</a>
    <a href="admin_dashboard.php">admin_dashboard</a>
    <a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<div class="header">🎓 Enter Marks + Ranking</div>

<div class="container">

<form method="GET">
<select name="class" required>
<option value="">Select Class</option>
<?php foreach($classes as $c): ?>
<option value="<?= $c ?>" <?= ($class == $c) ? 'selected' : '' ?>><?= $c ?></option>
<?php endforeach; ?>
</select>
<button>Load</button>
</form>

<?php if ($class): ?>
<form method="POST">
<table>

<tr>
<th>Name</th>
<th>Surname</th>

<?php
$allSubjectsInClass = [];
foreach ($studentSubjects as $subs) {
    foreach ($subs as $sub) {
        $allSubjectsInClass[$sub['id']] = $sub['subject_name'];
    }
}
foreach ($allSubjectsInClass as $sub_id => $sub_name): ?>
<th><?= htmlspecialchars($sub_name) ?><br>CW | Exam | Total | Pos</th>
<?php endforeach; ?>

<th>Status</th>
</tr>

<?php foreach($students as $stu): 
$sid = $stu['id'];
?>

<tr>
<td><?= $stu['name'] ?></td>
<td><?= $stu['surname'] ?></td>

<?php foreach ($allSubjectsInClass as $sub_id => $sub_name):

$subsRegistered = array_column($studentSubjects[$sid],'id');
if (!in_array($sub_id,$subsRegistered)){
    echo "<td>-</td>";
    continue;
}

$mres = $conn->query("SELECT * FROM marks WHERE student_id=$sid AND subject_id=$sub_id");
$mark = $mres->num_rows ? $mres->fetch_assoc() : ['course_work'=>0,'exam'=>0,'final_mark'=>0,'entered_by'=>''];
$pos = $subjectRanks[$sub_id][$sid] ?? '-';
?>

<td>
<input type="number" name="marks[<?= $sid ?>][<?= $sub_id ?>][cw]" value="<?= $mark['course_work'] ?>" min="0" max="25">
<input type="number" name="marks[<?= $sid ?>][<?= $sub_id ?>][exam]" value="<?= $mark['exam'] ?>" min="0" max="75">
<?= $mark['final_mark'] ?><br>
<span class="rank"><?= $pos ?></span>
</td>

<?php endforeach; ?>

<td>
<?php
$enteredAll = true;
foreach ($studentSubjects[$sid] as $sub) {
    $mres = $conn->query("SELECT * FROM marks WHERE student_id=$sid AND subject_id={$sub['id']}");
    if ($mres->num_rows==0) $enteredAll=false;
}
echo $enteredAll ? "<span class='tick'>✔</span>" : "<span class='cross'>✖</span>";
?>
</td>

</tr>

<?php endforeach; ?>

</table>

<br>
<button name="save_marks" class="btn save">💾 Save</button>
</form>

<?php if ($signature): ?>
<div class="signature">✔ Marks entered and signed by: <strong><?= htmlspecialchars($signature) ?></strong></div>
<?php endif; ?>

<br>
<a href="admin_dashboard.php"><button class="btn back">⬅ Back</button></a>

<?php endif; ?>

</div>
</div>

</body>
</html>
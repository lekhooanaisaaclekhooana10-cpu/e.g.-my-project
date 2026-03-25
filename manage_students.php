<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include 'connect.php';

// GET DISTINCT GRADES
$gradesRes = $conn->query("SELECT DISTINCT grade FROM students ORDER BY grade ASC");

// HANDLE CLASS SEARCH
$search_class = $_GET['class'] ?? "";

// GET ALL SUBJECTS
$subjectsRes = $conn->query("SELECT * FROM subjects ORDER BY subject_name ASC");
$allSubjects = [];
while($row = $subjectsRes->fetch_assoc()){
    $allSubjects[$row['id']] = $row['subject_name'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Students</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    margin:0;
    font-family:'Segoe UI';
    background:#f4f6f9;
}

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
.main {
    margin-left:240px;
    padding:20px;
}

/* BUTTONS TOP */
.top-buttons {
    display:flex;
    gap:15px;
    margin-bottom:20px;
}
.btn {
    padding:10px 15px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:bold;
}
.add { background:#28a745; color:white; }
.dashboard { background:#007bff; color:white; }

/* SEARCH */
.search-form {
    margin-bottom:20px;
}
.search-form select, .search-form button {
    padding:8px;
    border-radius:6px;
}

/* TABLE */
table {
    width:100%;
    border-collapse:collapse;
    background:#fff;
}
th, td {
    padding:10px;
    border:1px solid #ccc;
    text-align:center;
}
th {
    background:#1e3c72;
    color:white;
}

/* ACTION BUTTONS INLINE */
.actions {
    display:flex;
    justify-content:center;
    gap:5px;
}

.action-btn {
    border:none;
    padding:6px 10px;
    border-radius:5px;
    cursor:pointer;
    color:white;
}

.marks { background:#ffc107; }
.edit { background:#28a745; }
.delete { background:#dc3545; }
.print { background:#17a2b8; }
.chart { background:#6f42c1; }

/* MODAL */
.modal {
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.7);
}
.modal-content {
    background:white;
    width:60%;
    margin:5% auto;
    padding:20px;
    border-radius:10px;
}
.close {
    float:right;
    cursor:pointer;
    font-size:20px;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>SSB Admin</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="student_register.php">Register Student</a>
    <a href="manage_students.php">Manage Students</a>
    <a href="enter_marks.php">enter_marks</a>
    <a href="subjects.php">subjects</a>
    <a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<h1>Manage Students</h1>

<div class="top-buttons">
    <a href="student_register.php"><button class="btn add">Register Student</button></a>
    <a href="admin_dashboard.php"><button class="btn dashboard">Dashboard</button></a>
</div>

<form method="GET" class="search-form">
    <label>Select Class:</label>
    <select name="class" required>
        <option value="">-- Choose Class --</option>
        <?php while($g = $gradesRes->fetch_assoc()): ?>
            <option value="<?= $g['grade'] ?>" <?= ($search_class==$g['grade'])?'selected':'' ?>>
                <?= $g['grade'] ?>
            </option>
        <?php endwhile; ?>
    </select>
    <button type="submit">Search</button>
</form>

<?php
if(!empty($search_class)):
$studentsRes = $conn->query("SELECT * FROM students WHERE grade='$search_class'");
?>

<table>
<tr>
    <th>No</th>
    <th>Name</th>
    <th>Surname</th>
    <?php foreach($allSubjects as $subName): ?>
        <th><?= $subName ?></th>
    <?php endforeach; ?>
    <th>Average</th>
    <th>Actions</th>
</tr>

<?php
$count = 1;
while($stu = $studentsRes->fetch_assoc()):
$sid = $stu['id'];

$total = 0;
$n = 0;
$marksBySubject = [];

foreach($allSubjects as $subId => $subName){
    $m = $conn->query("SELECT final_mark FROM marks WHERE student_id=$sid AND subject_id=$subId");
    if($m && $m->num_rows){
        $val = $m->fetch_assoc()['final_mark'];
        $marksBySubject[$subId] = $val;
        $total += $val;
        $n++;
    } else {
        $marksBySubject[$subId] = '-';
    }
}

$avg = $n ? round($total/$n,2) : '-';
$avgColor = ($avg !== '-' && $avg >= 50) ? "green" : "red";
$chartId = "chart_".$sid;
?>

<tr>
<td><?= $count++ ?></td>
<td><?= $stu['name'] ?></td>
<td><?= $stu['surname'] ?></td>

<?php foreach($allSubjects as $subId => $subName): ?>
<td><?= $marksBySubject[$subId] ?></td>
<?php endforeach; ?>

<td style="color:<?= $avgColor ?>; font-weight:bold;"><?= $avg ?></td>

<td>
    <div class="actions">
        <a href="enter_marks.php?student_id=<?= $sid ?>"><button class="action-btn marks">✏️</button></a>
        <a href="edit.php?id=<?= $sid ?>"><button class="action-btn edit">📝</button></a>
        <a href="delete_student.php?id=<?= $sid ?>"><button class="action-btn delete">🗑️</button></a>
        <a href="student_report.php?student_id=<?= $sid ?>"><button class="action-btn print">📄</button></a>
        <button class="action-btn chart" onclick="openChart('<?= $chartId ?>')">📊</button>
    </div>
</td>
</tr>

<!-- MODAL -->
<div id="<?= $chartId ?>" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeChart('<?= $chartId ?>')">&times;</span>
        <canvas id="canvas_<?= $sid ?>"></canvas>
    </div>
</div>

<script>
function openChart(id){ document.getElementById(id).style.display='block'; }
function closeChart(id){ document.getElementById(id).style.display='none'; }

new Chart(document.getElementById('canvas_<?= $sid ?>'), {
    type:'bar',
    data:{
        labels: <?= json_encode(array_values($allSubjects)) ?>,
        datasets:[{
            label:'Marks',
            data: <?= json_encode(array_values($marksBySubject)) ?>
        }]
    },
    options:{ scales:{ y:{ beginAtZero:true, max:100 } } }
});
</script>

<?php endwhile; ?>
</table>

<?php endif; ?>

</div>

</body>
</html>
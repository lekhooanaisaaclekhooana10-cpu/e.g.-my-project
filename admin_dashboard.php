<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include 'connect.php';

// SEARCH + CLASS FILTER
$search = $_GET['search'] ?? "";
$class_filter = $_GET['class'] ?? "";

// TOTAL STUDENTS
$total_students = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc()['total'];

// GET CLASSES
$classes = $conn->query("SELECT DISTINCT grade FROM students");

// CUMULATIVE FREQUENCY DATA
$chart = $conn->query("SELECT grade, COUNT(*) as total FROM students GROUP BY grade ORDER BY grade ASC");
$grades = [];
$totals = [];
$cumulative = [];
$sum = 0;
while($row = $chart->fetch_assoc()){
    $grades[] = $row['grade'];
    $totals[] = $row['total'];
    $sum += $row['total'];
    $cumulative[] = $sum;
}

// 🔍 SEARCH + FILTER QUERY
$filtered_students = null; // initialize
if(!empty($search) || !empty($class_filter)){
    $where = [];
    if(!empty($search)){
        $where[] = "(name LIKE '%$search%' OR surname LIKE '%$search%')";
    }
    if(!empty($class_filter)){
        $where[] = "grade = '$class_filter'";
    }
    $whereSQL = "WHERE " . implode(" AND ", $where);
    $filtered_students = $conn->query("SELECT * FROM students $whereSQL");
}
?>

<!DOCTYPE html>
<html>
<head>
<title> Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body { margin:0; font-family: 'Segoe UI'; background:#f4f6f9; }

/* SIDEBAR */
.sidebar { width:220px; height:100vh; position:fixed; background:#1e3c72; color:white; padding:20px; }
.sidebar h2 { text-align:center; }
.sidebar a { display:block; color:white; padding:12px; margin:10px 0; text-decoration:none; border-radius:6px; }
.sidebar a:hover { background:#2a5298; }

/* MAIN */
.main { margin-left:240px; padding:20px; }

/* CARDS */
.cards { display:flex; gap:20px; flex-wrap:wrap; }
.card { background:#007bff; color:white; padding:20px; border-radius:10px; width:200px; }

/* FILTER */
.filters { margin:20px 0; }
.filters input, .filters select { padding:8px; border-radius:6px; border:1px solid #ccc; }
.filters button { padding:8px 15px; border:none; background:#007bff; color:white; border-radius:6px; cursor:pointer; }

/* CHART */
canvas { margin-top:30px; background:#fff; padding:15px; border-radius:10px; }

/* BUTTONS */
.action-btn { border:none; padding:6px; border-radius:5px; cursor:pointer; margin-right:5px; }
.edit { background:green; color:white; }
.delete { background:red; color:white; }
.add { background:#17a2b8; color:white; }

/* STUDENT TABLE */
table { width:100%; border-collapse:collapse; margin-top:20px; background:#fff; }
table th, table td { border:1px solid #ccc; padding:10px; text-align:left; }
table th { background:#1e3c72; color:white; }
.inline-btn { display:flex; gap:5px; }
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>SSB Admin Platform</h2>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="student_register.php">student register</a>
    <a href="manage_students.php">Manage Students</a>
    <a href="enter_marks.php">enter_marks</a>
    <a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<h1>Dashboard</h1>

<!-- CARDS -->
<div class="cards">
    <div class="card">
        <h3>Total Students</h3>
        <h2><?= $total_students ?></h2>
    </div>
</div>

<!-- CUMULATIVE FREQUENCY CHART -->
<canvas id="cumChart"></canvas>

<!-- FILTER -->
<form method="GET" class="filters">
    <input type="text" name="search" placeholder="Search by name or surname..." value="<?= $search ?>">
    <select name="class">
        <option value="">All Classes</option>
        <?php
        $classes->data_seek(0); // reset pointer to beginning
        while($c = $classes->fetch_assoc()): ?>
            <option value="<?= $c['grade'] ?>" <?= ($class_filter==$c['grade'])?'selected':'' ?>>
                <?= $c['grade'] ?>
            </option>
        <?php endwhile; ?>
    </select>
    <button type="submit">Filter</button>
</form>

<!-- FILTERED STUDENTS TABLE (ONLY SHOW IF SEARCH OR FILTER APPLIED) -->
<?php if($filtered_students && $filtered_students->num_rows > 0): ?>
<h2>Search Results:</h2>
<table>
<tr>
    <th>Name</th>
    <th>Surname</th>
    <th>Grade</th>
    <th>Subjects & Marks</th>
    <th>Actions</th>
</tr>
<?php while($student = $filtered_students->fetch_assoc()): ?>
<tr>
    <td><?= $student['name'] ?></td>
    <td><?= $student['surname'] ?></td>
    <td><?= $student['grade'] ?></td>
    <td>
        <?php
        $sid = $student['id'];
        $subjects = $conn->query("SELECT s.subject_name, m.course_work, m.exam, m.final_mark 
                                  FROM subjects s 
                                  LEFT JOIN student_subjects ss ON ss.subject_id = s.id AND ss.student_id=$sid
                                  LEFT JOIN marks m ON m.student_id=$sid AND m.subject_id=s.id
                                  WHERE ss.student_id=$sid");
        while($sub = $subjects->fetch_assoc()){
            echo "<strong>{$sub['subject_name']}:</strong> CW={$sub['course_work']}, Exam={$sub['exam']}, Final={$sub['final_mark']}<br>";
        }
        ?>
    </td>
    <td class="inline-btn">
        <a href="enter_marks.php?student=<?= $sid ?>"><button class="action-btn add">Enter Marks</button></a>
        <a href="edit_student.php?id=<?= $sid ?>"><button class="action-btn edit">Edit</button></a>
        <a href="delete_student.php?id=<?= $sid ?>" onclick="return confirm('Are you sure?');"><button class="action-btn delete">Delete</button></a>
    </td>
</tr>
<?php endwhile; ?>
</table>
<?php elseif(!empty($search) || !empty($class_filter)): ?>
<p>No students found.</p>
<?php endif; ?>

</div>

<script>
const ctx = document.getElementById('cumChart');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($grades) ?>,
        datasets: [{
            label: 'Cumulative Students',
            data: <?= json_encode($cumulative) ?>,
            borderColor: '#007bff',
            backgroundColor: 'rgba(0,123,255,0.2)',
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        responsive:true,
        scales: { y: { beginAtZero:true } }
    }
});
</script>

</body>
</html>
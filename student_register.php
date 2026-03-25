<?php
include 'connect.php';
$msg = "";

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $guardian = $_POST['guardian'];
    $grade = $_POST['grade'];

    // Insert student
    $stmt = $conn->prepare("INSERT INTO students (name, surname, guardian, grade) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $surname, $guardian, $grade);

    if($stmt->execute()){

        $student_id = $stmt->insert_id;

        // Compulsory subjects
        $compulsory = [1,2,3];

        // Optional subjects
        $optional = isset($_POST['subjects']) ? $_POST['subjects'] : [];

        // Merge all
        $allSubjects = array_unique(array_merge($compulsory, $optional));

        // Insert subjects
        $stmt2 = $conn->prepare("INSERT INTO student_subjects (student_id, subject_id) VALUES (?, ?)");
        foreach($allSubjects as $sub_id){
            $stmt2->bind_param("ii", $student_id, $sub_id);
            $stmt2->execute();
        }

        $msg = "✅ Registration Successful!";
    } else {
        $msg = "❌ Error: Student not registered.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <style>
        body {
            margin:0;
            padding:0;
            font-family:'Segoe UI', sans-serif;
            background: linear-gradient(to right,#1e3c72,#2a5298);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:flex-start;
            padding-top:30px;
        }

        .container {
            background:#fff;
            padding:30px;
            border-radius:15px;
            width:800px;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
            display:flex;
            gap:30px;
            animation:fadeIn 0.5s ease;
        }

        .form-section, .preview-section {
            flex:1;
        }

        h2 {
            text-align:center;
            color:#2a5298;
            margin-bottom:20px;
        }

        input[type="text"] {
            width:100%;
            padding:12px;
            margin:8px 0;
            border-radius:8px;
            border:1px solid #ccc;
            outline:none;
            transition:0.3s;
        }

        input[type="text"]:focus {
            border-color:#2a5298;
            box-shadow:0 0 5px rgba(42,82,152,0.3);
        }

        h3 {
            color:#1e3c72;
            margin:15px 0 10px;
        }

        .subjects label {
            display:block;
            margin:5px 0;
            cursor:pointer;
        }

        .subjects input[type="checkbox"] {
            margin-right:8px;
            accent-color:#2a5298;
        }

        button.btn {
            width:100%;
            padding:12px;
            border:none;
            border-radius:8px;
            background:#2a5298;
            color:white;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
            margin-top:15px;
        }

        button.btn:hover {
            background:#1e3c72;
        }

        p.msg {
            text-align:center;
            font-weight:bold;
            margin-top:15px;
            color:green;
        }

        a {
            display:block;
            text-align:center;
            margin-top:10px;
            color:#2a5298;
            text-decoration:none;
            font-size:14px;
        }

        a:hover {
            text-decoration:underline;
        }

        table {
            width:100%;
            border-collapse:collapse;
            margin-top:10px;
        }

        th, td {
            border:1px solid #ccc;
            padding:8px;
            text-align:center;
        }

        th {
            background:#2a5298;
            color:white;
        }

        @keyframes fadeIn {
            from {opacity:0; transform:translateY(10px);}
            to {opacity:1; transform:translateY(0);}
        }

        @media(max-width:900px){
            .container { flex-direction:column; width:90%; }
        }
    </style>
</head>
<body>

<div class="container">

    <!-- Registration Form -->
    <div class="form-section">
        <h2>Student Registration</h2>
        <form method="POST" id="regForm">

            <input type="text" name="name" placeholder="Name" id="name" required>
            <input type="text" name="surname" placeholder="Surname" id="surname" required>
            <input type="text" name="guardian" placeholder="Parent / Guardian" id="guardian" required>
            <input type="text" name="grade" placeholder="Grade" id="grade" required>

            <h3>Compulsory Subjects</h3>
            <p>Maths, English & Sesotho are compulsory</p>

            <h3>Optional Subjects</h3>
            <div class="subjects">
                <label><input type="checkbox" name="subjects[]" value="4"> Biology</label>
                <label><input type="checkbox" name="subjects[]" value="5"> Physics</label>
                <label><input type="checkbox" name="subjects[]" value="6"> Chemistry</label>
                <label><input type="checkbox" name="subjects[]" value="7"> Geography</label>
                <label><input type="checkbox" name="subjects[]" value="8"> History</label>
                <label><input type="checkbox" name="subjects[]" value="9"> Agriculture</label>
                <label><input type="checkbox" name="subjects[]" value="10"> French</label>
            </div>

            <button name="register" class="btn">Register</button>
        </form>

        <p class="msg"><?php echo $msg; ?></p>
        <a href="login.php">Admin Login</a>
    </div>

    <!-- Live Preview -->
    <div class="preview-section">
        <h2>Live Preview</h2>
        <table>
            <tr>
                <th>Name</th>
                <th>Surname</th>
                <th>Guardian</th>
                <th>Grade</th>
                <th>Subjects</th>
            </tr>
            <tr>
                <td id="previewName"></td>
                <td id="previewSurname"></td>
                <td id="previewGuardian"></td>
                <td id="previewGrade"></td>
                <td id="previewSubjects"></td>
            </tr>
        </table>
    </div>

</div>

<script>
    const nameInput = document.getElementById('name');
    const surnameInput = document.getElementById('surname');
    const guardianInput = document.getElementById('guardian');
    const gradeInput = document.getElementById('grade');
    const subjectsInputs = document.querySelectorAll('input[name="subjects[]"]');

    const previewName = document.getElementById('previewName');
    const previewSurname = document.getElementById('previewSurname');
    const previewGuardian = document.getElementById('previewGuardian');
    const previewGrade = document.getElementById('previewGrade');
    const previewSubjects = document.getElementById('previewSubjects');

    function updatePreview() {
        previewName.textContent = nameInput.value;
        previewSurname.textContent = surnameInput.value;
        previewGuardian.textContent = guardianInput.value;
        previewGrade.textContent = gradeInput.value;

        let selectedSubjects = [];
        subjectsInputs.forEach(cb => {
            if(cb.checked) selectedSubjects.push(cb.parentElement.textContent.trim());
        });
        previewSubjects.textContent = selectedSubjects.join(", ");
    }

    // Event listeners
    nameInput.addEventListener('input', updatePreview);
    surnameInput.addEventListener('input', updatePreview);
    guardianInput.addEventListener('input', updatePreview);
    gradeInput.addEventListener('input', updatePreview);
    subjectsInputs.forEach(cb => cb.addEventListener('change', updatePreview));
</script>

</body>
</html>
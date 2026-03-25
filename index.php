<!DOCTYPE html>
<html>
<head>
    <title>SEFATE SA BOPHELO HIGH SCHOOL - Home</title>
    <style>
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: Arial, sans-serif;
        }

        /* Full page school image */
        body {
            background: url('school.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        /* Semi-transparent overlay for buttons */
        .overlay {
            background: rgba(0,0,0,0.6);
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        h1 {
            color: white;
            margin-bottom: 50px;
            font-size: 28px;
            text-shadow: 2px 2px 4px #000;
            text-align: center;
        }

        a.button {
            display: inline-block;
            padding: 25px 50px;
            margin: 20px;
            border-radius: 12px;
            background: #4e73df;
            color: white;
            text-decoration: none;
            font-size: 20px;
            transition: 0.3s;
            box-shadow: 2px 2px 10px #000;
        }

        a.button:hover {
            background: #2a5298;
        }

        .footer {
            position: absolute;
            bottom: 15px;
            width: 100%;
            text-align: center;
            color: white;
            font-size: 12px;
        }

        @media(max-width:600px){
            a.button {
                display:block;
                margin: 15px auto;
                padding: 20px 40px;
            }
        }
    </style>
</head>
<body>

<div class="overlay">
    <h1>SEFATE SA BOPHELO ENGLISH MEDIUM HIGH SCHOOL</h1>

    <!-- Update paths here if your files are in a subfolder -->
    <a href="login.php" class="button">Admin Login</a>
    <a href="student_register.php" class="button">Student Register</a>
</div>

<div class="footer">
    &copy; <?= date("Y") ?> SEFATE SA BOPHELO HIGH SCHOOL
</div>

</body>
</html>
<?php
include 'connect.php';  // Make sure this file connects to your database

if(isset($_POST['create'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?) 
                            ON DUPLICATE KEY UPDATE password = VALUES(password)");
    
    if(!$stmt){
        die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    }

    $stmt->bind_param("ss", $username, $password);

    if($stmt->execute()){
        echo "Admin created/updated successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!-- HTML form to create/update admin -->
<form method="POST">
    Username: <input type="text" name="username" value="admin" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit" name="create">Create / Update Admin</button>
</form>

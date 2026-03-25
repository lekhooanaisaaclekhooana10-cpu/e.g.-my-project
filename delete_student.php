<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include 'connect.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$back = isset($_GET['back']) ? $_GET['back'] : 'admin_dashboard.php';

$conn->query("DELETE FROM students WHERE id=$id");

header("Location: $back");
exit();
?>

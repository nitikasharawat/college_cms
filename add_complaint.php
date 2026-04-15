<?php
session_start();
include "db.php";

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];

/* GET FORM DATA */
$title = $_POST['title'];
$category = $_POST['category'];
$complaint = $_POST['complaint'];

/* FILE UPLOAD */
$file_name = "";

if (isset($_FILES['file']) && $_FILES['file']['name'] != "") {

    $file_name = time() . "_" . $_FILES['file']['name'];
    $temp = $_FILES['file']['tmp_name'];

    move_uploaded_file($temp, "uploads/" . $file_name);
}

/* INSERT INTO DATABASE */
$sql = "INSERT INTO complaints (user_id, title, category, complaint, file_path, status)
VALUES ('$user_id', '$title', '$category', '$complaint', '$file_name', 'Pending')";

if ($conn->query($sql)) {
    header("Location: dashboard.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>
<?php
include "db.php";

// check if values exist
if (isset($_GET['id']) && isset($_GET['status'])) {

    $id = $_GET['id'];
    $status = $_GET['status'];

    // safety (optional but good)
    $status = mysqli_real_escape_string($conn, $status);

    $sql = "UPDATE complaints SET status='$status' WHERE id=$id";

    if ($conn->query($sql)) {
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "Error updating status: " . $conn->error;
    }

} else {
    echo "Invalid request";
}
?>
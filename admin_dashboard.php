<?php
session_start();
include "db.php";

/* ONLY ADMIN ALLOWED */
if (!isset($_SESSION['id']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>College Complaint Management System - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>College Complaint Management System</h2>

    <a href="admin_dashboard.php">All Complaints</a>
    <a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<h2>Admin Dashboard</h2>

<p>Welcome, <?php echo $_SESSION['name']; ?></p>

<hr>

<h3>All Complaints</h3>

<table>
<tr>
    <th>ID</th>
    <th>Student</th>
    <th>Title</th>
    <th>Category</th>
    <th>Complaint</th>
    <th>Status</th>
    <th>File</th>
    <th>Action</th>
</tr>

<?php
$sql = "SELECT complaints.*, users.name 
        FROM complaints 
        JOIN users ON complaints.user_id = users.id
        ORDER BY complaints.id DESC";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['category']; ?></td>
    <td><?php echo $row['complaint']; ?></td>
    <td><?php echo $row['status']; ?></td>

    <td>
        <?php if (!empty($row['file_path'])) { ?>
            <a href="uploads/<?php echo $row['file_path']; ?>" target="_blank">View</a>
        <?php } else { echo "No File"; } ?>
    </td>

    <td>
        <a href="update_status.php?id=<?php echo $row['id']; ?>&status=Pending">Pending</a> |
        <a href="update_status.php?id=<?php echo $row['id']; ?>&status=In Progress">Progress</a> |
        <a href="update_status.php?id=<?php echo $row['id']; ?>&status=Solved">Solved</a>
    </td>
</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>
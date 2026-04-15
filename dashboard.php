<?php
session_start();
include "db.php";

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];

/* DASHBOARD STATS */
$total = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE user_id=$user_id")->fetch_assoc()['total'];

$pending = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE user_id=$user_id AND status='Pending'")->fetch_assoc()['total'];

$progress = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE user_id=$user_id AND status='In Progress'")->fetch_assoc()['total'];

$solved = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE user_id=$user_id AND status='Solved'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>College Complaint Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>College Complaint Management System</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="#complaint">Submit Complaint</a>
       <a href="#my">My Complaints</a>
    <a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<h2>Welcome, <?php echo $_SESSION['name']; ?></h2>

<hr>

<!-- ================= DASHBOARD STATS ================= -->
<h3 id="stats">My Dashboard</h3>

<div style="display:flex; gap:15px; flex-wrap:wrap; margin-bottom:20px;">

    <div class="box" style="flex:1; text-align:center;">
        <h3>Total</h3>
        <h2><?php echo $total; ?></h2>
    </div>

    <div class="box" style="flex:1; text-align:center;">
        <h3>Pending</h3>
        <h2 style="color:orange;"><?php echo $pending; ?></h2>
    </div>

    <div class="box" style="flex:1; text-align:center;">
        <h3>In Progress</h3>
        <h2 style="color:blue;"><?php echo $progress; ?></h2>
    </div>

    <div class="box" style="flex:1; text-align:center;">
        <h3>Solved</h3>
        <h2 style="color:green;"><?php echo $solved; ?></h2>
    </div>

</div>

<hr>

<!-- ================= COMPLAINT FORM ================= -->
<h3 id="complaint">Submit Complaint</h3>

<form method="POST" action="add_complaint.php" enctype="multipart/form-data">

    <label>Title</label>
    <input type="text" name="title" placeholder="Enter complaint title" required>

    <label>Category</label>
    <select name="category" required>
        <option value="">Select Category</option>
        <option value="Hostel Complaint">Hostel Complaint</option>
        <option value="Mess Complaint">Mess Complaint</option>
        <option value="Internet Issue">Internet Issue</option>
        <option value="Classroom Issue">Classroom Issue</option>
        <option value="Faculty Issue">Faculty Issue</option>
        <option value="Exam Issue">Exam Issue</option>
        <option value="Maintenance">Maintenance</option>
        <option value="Library Issue">Library Issue</option>
        <option value="Security Issue">Security Issue</option>
        <option value="Other">Other</option>
    </select>

    <label>Description</label>
    <textarea name="complaint" placeholder="Write your complaint..." required></textarea>

    <label>Upload File (Optional)</label>
    <input type="file" name="file">

    <button type="submit">Submit Complaint</button>

</form>

<hr>

<!-- ================= MY COMPLAINTS ================= -->
<h3 id="my">My Complaints</h3>

<?php
$sql = "SELECT * FROM complaints WHERE user_id=$user_id ORDER BY id DESC";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
?>

<div class="box">

    <b>ID:</b> <?php echo $row['id']; ?><br>
    <b>Title:</b> <?php echo $row['title']; ?><br>
    <b>Category:</b> <?php echo $row['category']; ?><br>
    <b>Complaint:</b> <?php echo $row['complaint']; ?><br>
    <b>Status:</b> <?php echo $row['status']; ?><br>

    <?php if (!empty($row['file_path'])) { ?>
        <b>File:</b>
        <a href="uploads/<?php echo $row['file_path']; ?>" target="_blank">
            View Attachment
        </a>
    <?php } ?>

</div>

<?php } ?>

</div>
</div>

</body>
</html>
<?php
session_start();
include('db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employee') {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM leaves WHERE user_id = $uid"))['c'];
$approved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM leaves WHERE status='approved' AND user_id=$uid"))['c'];
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM leaves WHERE status='pending' AND user_id=$uid"))['c'];
$rejected = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM leaves WHERE status='rejected' AND user_id=$uid"))['c'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>Welcome, <?php echo $_SESSION['name']; ?>!</h2>
    <p>This is your employee dashboard.</p>
    <p>Total Leaves: <?= $total ?> | Approved: <?= $approved ?> | Pending: <?= $pending ?> | Rejected: <?= $rejected ?></p>
    <a href="apply_leave.php" class="btn btn-primary">Apply for Leave</a>
    <a href="leave_history.php" class="btn btn-info">View Leave History</a>
    <a href="logout.php" class="btn btn-danger">Logout</a>
</div>
</body>
</html>

<?php
session_start();
include('db.php');

// Restrict access to employees only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employee') {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];
$name = htmlspecialchars($_SESSION['name']);

$total   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM leaves WHERE user_id = $uid"))['c'];
$approved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM leaves WHERE status='approved' AND user_id=$uid"))['c'];
$pending  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM leaves WHERE status='pending' AND user_id=$uid"))['c'];
$rejected = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM leaves WHERE status='rejected' AND user_id=$uid"))['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .dashboard-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            max-width: 700px;
            width: 100%;
        }
        .dashboard-card h2 {
            font-weight: bold;
            margin-bottom: 20px;
        }
        .stat-box {
            background: rgba(255, 255, 255, 0.2);
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin: 10px;
        }
        .stat-box h5 {
            margin-bottom: 10px;
            color: #e0e0e0;
        }
        .stat-box span {
            font-size: 22px;
            font-weight: bold;
            color: #fff;
        }
        .btn-custom {
            margin: 10px 5px 0;
            border-radius: 30px;
        }
    </style>
</head>
<body>
<div class="dashboard-card text-center">
    <h2>👋 Welcome, <?= $name ?>!</h2>
    <p class="mb-4">Here’s a snapshot of your leave activity:</p>

    <div class="row">
        <div class="col-md-3 col-sm-6 stat-box">
            <h5>Total Leaves</h5>
            <span><?= $total ?></span>
        </div>
        <div class="col-md-3 col-sm-6 stat-box">
            <h5>Approved</h5>
            <span><?= $approved ?></span>
        </div>
        <div class="col-md-3 col-sm-6 stat-box">
            <h5>Pending</h5>
            <span><?= $pending ?></span>
        </div>
        <div class="col-md-3 col-sm-6 stat-box">
            <h5>Rejected</h5>
            <span><?= $rejected ?></span>
        </div>
    </div>

    <div class="mt-4">
        <a href="apply_leave.php" class="btn btn-light btn-custom">📝 Apply for Leave</a>
        <a href="leave_history.php" class="btn btn-outline-light btn-custom">📄 Leave History</a>
        <a href="logout.php" class="btn btn-danger btn-custom">🚪 Logout</a>
    </div>
</div>
</body>
</html>

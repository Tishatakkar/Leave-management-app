<?php
session_start();
include('db.php'); // Ensure your DB connection file is included

// Access control
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employee') {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];

// Leave stats for the current user
$where = "WHERE user_id = $uid";
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM leaves $where"))['c'];
$approved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM leaves WHERE status='approved' AND user_id=$uid"))['c'];
$pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM leaves WHERE status='pending' AND user_id=$uid"))['c'];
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
            background: linear-gradient(to right, #00c6ff, #0072ff);
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .dashboard-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 800px;
        }
        .dashboard-card h2 {
            font-weight: bold;
            color: #fff;
        }
        .btn-custom {
            margin: 5px;
            border-radius: 30px;
        }
        .stat-box {
            background: rgba(255, 255, 255, 0.15);
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin: 10px 0;
        }
        .stat-box h4 {
            color: #fff;
            margin-bottom: 5px;
        }
        .stat-box p {
            font-size: 20px;
            font-weight: bold;
            color: #ffffff;
        }
    </style>
</head>
<body>
<div class="dashboard-card text-center">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> 👋</h2>
    <p class="mb-4">Here’s a quick summary of your leave activity.</p>

    <div class="row">
        <div class="col-md-3 col-sm-6 stat-box">
            <h4>Total Leaves</h4>
            <p><?= $total ?></p>
        </div>
        <div class="col-md-3 col-sm-6 stat-box">
            <h4>Approved</h4>
            <p><?= $approved ?></p>
        </div>
        <div class="col-md-3 col-sm-6 stat-box">
            <h4>Pending</h4>
            <p><?= $pending ?></p>
        </div>
        <div class="col-md-3 col-sm-6 stat-box">
            <h4>Rejected</h4>
            <p><?= $rejected ?></p>
        </div>
    </div>

    <div class="mt-4">
        <a href="apply_leave.php" class="btn btn-light btn-custom">📝 Apply for Leave</a>
        <a href="leave_history.php" class="btn btn-outline-light btn-custom">📄 View Leave History</a>
        <a href="logout.php" class="btn btn-danger btn-custom">🚪 Logout</a>
        <a href="profile.php">☺️ My Profile</a>
        <a href="report.php">Leave Report</a>

    </div>
</div>
</body>
</html>

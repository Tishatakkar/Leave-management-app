<?php
session_start();
include('db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employee') {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['user_id'];
$query = "SELECT * FROM leaves WHERE user_id = $uid";

// Filters
if (isset($_GET['filter'])) {
    $type = $_GET['leave_type'];
    $status = $_GET['status'];
    $from = $_GET['from_date'];
    $to = $_GET['to_date'];
    $sort = $_GET['sort'];

    if (!empty($type)) $query .= " AND leave_type = '$type'";
    if (!empty($status)) $query .= " AND status = '$status'";
    if (!empty($from) && !empty($to)) $query .= " AND from_date BETWEEN '$from' AND '$to'";
    $query .= " ORDER BY from_date " . ($sort == 'oldest' ? "ASC" : "DESC");
} else {
    $query .= " ORDER BY from_date DESC";
}

$data = mysqli_query($conn, $query);
if (!$data) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>📜 Leave History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #4facfe, #00f2fe);
            font-family: 'Segoe UI', sans-serif;
            color: #fff;
            min-height: 100vh;
            padding: 30px;
        }

        .card-glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(8px);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h3 {
            text-align: center;
            font-weight: 700;
            margin-bottom: 30px;
        }

        .form-select, .form-control, .btn {
            border-radius: 25px;
        }

        table {
            margin-top: 20px;
            background: rgba(255, 255, 255, 0.85);
            border-radius: 10px;
            overflow: hidden;
            color: #333;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        td {
            background-color: #f9f9f9;
        }

        .btn-info {
            background-color: #17a2b8;
            border: none;
        }
    </style>
</head>
<body>
<div class="container card-glass">
    <h3>🗓️ Your Leave History</h3>

    <form method="get" class="row mb-3 g-2">
        <div class="col-md-2">
            <select name="leave_type" class="form-select">
                <option value="">All Types</option>
                <option value="Casual">Casual</option>
                <option value="Sick">Sick</option>
                <option value="Emergency">Emergency</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
            </select>
        </div>
        <div class="col-md-2"><input type="date" name="from_date" class="form-control"></div>
        <div class="col-md-2"><input type="date" name="to_date" class="form-control"></div>
        <div class="col-md-2">
            <select name="sort" class="form-select">
                <option value="latest">Latest</option>
                <option value="oldest">Oldest</option>
            </select>
        </div>
        <div class="col-md-2 text-center">
            <button type="submit" name="filter" class="btn btn-info w-100">🔍 Filter</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover table-striped">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Status</th>
                    <th>Reason</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?= $row['leave_type'] ?></td>
                    <td><?= $row['from_date'] ?></td>
                    <td><?= $row['to_date'] ?></td>
                    <td>
                        <span class="badge bg-<?= $row['status'] === 'approved' ? 'success' : ($row['status'] === 'pending' ? 'warning' : 'danger') ?>">
                            <?= ucfirst($row['status']) ?>
                        </span>
                    </td>
                    <td><?= $row['reason'] ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>

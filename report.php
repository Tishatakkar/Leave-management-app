<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Admins see all; others see only their own data
if ($role == 'admin') {
    $query = "
        SELECT u.name, 
               COUNT(l.id) AS total,
               SUM(CASE WHEN l.status = 'approved' THEN 1 ELSE 0 END) AS approved,
               SUM(CASE WHEN l.status = 'rejected' THEN 1 ELSE 0 END) AS rejected,
               SUM(CASE WHEN l.status = 'pending' THEN 1 ELSE 0 END) AS pending
        FROM users u
        LEFT JOIN leaves l ON u.id = l.user_id
        GROUP BY u.id
    ";
} else {
    $query = "
        SELECT u.name, 
               COUNT(l.id) AS total,
               SUM(CASE WHEN l.status = 'approved' THEN 1 ELSE 0 END) AS approved,
               SUM(CASE WHEN l.status = 'rejected' THEN 1 ELSE 0 END) AS rejected,
               SUM(CASE WHEN l.status = 'pending' THEN 1 ELSE 0 END) AS pending
        FROM users u
        LEFT JOIN leaves l ON u.id = l.user_id
        WHERE u.id = ?
        GROUP BY u.id
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
} 

if ($role == 'admin') {
    $result = $conn->query($query);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Leave Report</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 40px auto;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #ddd;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Leave Report</h2>
    <table>
        <tr>
            <th>Employee Name</th>
            <th>Total Leaves</th>
            <th>Approved</th>
            <th>Rejected</th>
            <th>Pending</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= $row['total'] ?></td>
                <td><?= $row['approved'] ?></td>
                <td><?= $row['rejected'] ?></td>
                <td><?= $row['pending'] ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

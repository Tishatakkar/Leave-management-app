<?php
session_start();
include('db.php');

// Check if the user is logged in and has admin role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle leave rejection
if (isset($_GET['id'])) {
    $leave_id = $_GET['id'];
    $query = "UPDATE leaves SET status='rejected' WHERE id='$leave_id'";
    if (mysqli_query($conn, $query)) {
        $message = "Leave rejected successfully.";
    } else {
        $error = "Error rejecting leave: " . mysqli_error($conn);
    }
} else {
    header("Location: admin_panel.php");
    exit();
}
?>

<!-- HTML Structure -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Rejection</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #ff7e5f, #feb47b);
            color: #333;
        }
        .container {
            background: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 10px;
            margin-top: 100px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        h3 {
            text-align: center;
            margin-bottom: 20px;
        }
        .btn {
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container">
    <h3>Leave Rejection Status</h3>
    <?php if (isset($message)): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php elseif (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    <div class="text-center">
        <a href="admin_panel.php" class="btn btn-primary">Back to Admin Panel</a>
    </div>
</div>
</body>
</html>

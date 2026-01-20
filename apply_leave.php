<?php
session_start();
include('db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'employee') {
    header("Location: login.php");
    exit();
}

if (isset($_POST['apply_leave'])) {
    $user_id = $_SESSION['user_id'];
    $leave_type = $_POST['leave_type'];
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $reason = $_POST['reason'];

    // Insert leave request into the database
    $query = "INSERT INTO leaves (user_id, leave_type, from_date, to_date, reason, status) VALUES ('$user_id', '$leave_type', '$from_date', '$to_date', '$reason', 'pending')";
    if (mysqli_query($conn, $query)) {
        $success_message = "Leave application submitted successfully!";
    } else {
        $error_message = "Error submitting leave application: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Apply for Leave</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: white;
        }
        .container {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            padding: 20px;
            margin-top: 50px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .alert {
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2>Apply for Leave</h2>
    <?php if (isset($success_message)) echo "<div class='alert alert-success'>$success_message</div>"; ?>
    <?php if (isset($error_message)) echo "<div class='alert alert-danger'>$error_message</div>"; ?>
    <form method="post">
        <div class="mb-3">
            <label for="leave_type">Leave Type</label>
            <input type="text" name="leave_type" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="from_date">From Date</label>
            <input type="date" name="from_date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="to_date">To Date</label>
            <input type="date" name="to_date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="reason">Reason</label>
            <textarea name="reason" class="form-control" required></textarea>
        </div>
        <button type="submit" name="apply_leave" class="btn btn-primary">Submit Application</button>
    </form>
</div>
</body>
</html>

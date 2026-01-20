<?php
session_start();
include('db.php');

// Redirect if user is not admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Approve leave if ID is provided
if (isset($_GET['id'])) {
    $leave_id = $_GET['id'];

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare("UPDATE leaves SET status = 'approved' WHERE id = ?");
    $stmt->bind_param("i", $leave_id);

    if ($stmt->execute()) {
        $message = "Leave approved successfully.";
        header("Location: admin_panel.php?message=" . urlencode($message));
    } else {
        die("Error approving leave: " . htmlspecialchars($stmt->error));
    }

    $stmt->close();
} else {
    header("Location: admin_panel.php");
}
?>

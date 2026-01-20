<?php
include('db.php');

// Check if 'leaves' table exists
$table_exists = false;
$result = mysqli_query($conn, "SHOW TABLES LIKE 'leaves'");
if ($result && mysqli_num_rows($result) == 1) {
    $table_exists = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Check Leaves Table</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            height: 100vh;
            background: linear-gradient(to right, #43cea2, #185a9d);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
            color: white;
        }
        .status-box {
            background: rgba(255, 255, 255, 0.1);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            text-align: center;
            max-width: 500px;
        }
        .status-box h1 {
            font-size: 28px;
            margin-bottom: 20px;
        }
        .status-box p {
            font-size: 18px;
        }
        .status-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }
        .success {
            color: #00ffcc;
        }
        .error {
            color: #ff4c4c;
        }
    </style>
</head>
<body>
    <div class="status-box">
        <?php if ($table_exists): ?>
            <div class="status-icon success">✅</div>
            <h1>Table Found</h1>
            <p>The <strong>'leaves'</strong> table exists in the selected database.</p>
        <?php else: ?>
            <div class="status-icon error">❌</div>
            <h1>Table Not Found</h1>
            <p>The <strong>'leaves'</strong> table does NOT exist in the selected database.</p>
        <?php endif; ?>
    </div>
</body>
</html>

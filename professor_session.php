<?php
// Implemented by: [Yanis Rezgui A5]
session_start();

if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["role"] !== "prof") {
    if ($_SESSION["role"] == "student") {
        header("Location: student.php");
        exit();
    } elseif ($_SESSION["role"] == "admin") {
        header("Location: admin.php");
        exit();
    } else {
        header("Location: login.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Professor Session Management</title>
</head>
<body>
    <h2>Professor Session Management</h2>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>.</p>
</body>
</html>
<?php
// Implemented by: Abdellah Bouchaied - G1

$dbLocalhost = mysqli_connect("localhost", "root", "")
    or die("Could not connect: " . mysqli_error($dbLocalhost));

mysqli_select_db($dbLocalhost, "attendance")
    or die("Could not find database: " . mysqli_error($dbLocalhost));

if (!isset($_POST["username"]) || !isset($_POST["password"])) {
    header("Location: login.php");
    exit();
}

$strUsername = mysqli_real_escape_string($dbLocalhost, trim($_POST["username"]));
$strPassword = $_POST["password"];

if (empty($strUsername) || empty($strPassword)) {
    echo "<p>Please enter both username and password.</p>";
    echo '<p><a href="login.php">Back to Login</a></p>';
    exit();
}

$dbRecords = mysqli_query($dbLocalhost, "SELECT * FROM user_account WHERE username = '$strUsername'")
    or die("Problem reading table: " . mysqli_error($dbLocalhost));

$intRecords = mysqli_num_rows($dbRecords);

if ($intRecords == 1) {
    $arrUser = mysqli_fetch_assoc($dbRecords);

    if (password_verify($strPassword, $arrUser["password"])) {
        session_start();
        session_regenerate_id(true);

        $_SESSION["user_id"] = $arrUser["user_id"];
        $_SESSION["username"] = $arrUser["username"];
        $_SESSION["role"] = $arrUser["role"];

        if ($arrUser["role"] == "student") {
            header("Location: student.php");
        } elseif ($arrUser["role"] == "prof") {
            header("Location: professor.php");
        } else {
            header("Location: admin.php");
        }
        exit();
    }
}

echo "<p>Invalid username or password.</p>";
echo '<p><a href="login.php">Try again</a></p>';
?>

<?php
// Implemented by: Abdellah Bouchaib A1
session_start();

$dbLocalhost = mysqli_connect("localhost", "root", "")
    or die("Could not connect: " . mysqli_error($dbLocalhost));

mysqli_select_db($dbLocalhost, "attendance")
    or die("Could not find database: " . mysqli_error($dbLocalhost));

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($dbLocalhost, trim($_POST["username"]));
    $password = $_POST["password"];

    if (empty($username) || empty($password)) {
        echo "<p>Please enter both username and password.</p>";
        echo '<p><a href="login.php">Back to Login</a></p>';
        exit();
    }

    $query = "SELECT user_id, username, password, role FROM user_account WHERE username = '$username'";
    $result = mysqli_query($dbLocalhost, $query)
        or die("Problem reading table: " . mysqli_error($dbLocalhost));

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user["password"])) {
            session_regenerate_id(true);

            $_SESSION["user_id"]  = $user["user_id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"]     = $user["role"];

            if ($user["role"] == "student") {
                header("Location: student.php");
                exit();
            } elseif ($user["role"] == "prof") {
                header("Location: professor.php");
                exit();
            } elseif ($user["role"] == "admin") {
                header("Location: admin.php");
                exit();
            } else {
                echo "<p>Unknown user role.</p>";
                exit();
            }
        } else {
            echo "<p>Invalid username or password.</p>";
            echo '<p><a href="login.php">Try again</a></p>';
        }
    } else {
        echo "<p>Invalid username or password.</p>";
        echo '<p><a href="login.php">Try again</a></p>';
    }
} else {
    header("Location: login.php");
    exit();
}
?>ss
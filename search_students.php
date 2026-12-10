<?php
// Implemented by: Said Sahi G5 | Yanis Rezgui G5 | Aymen Kouba G5 | Abdellah Bouchaieb G5 
$strName = $_GET["strName"];

$dbLocalhost = mysqli_connect("localhost", "root", "")
    or die("Could not connect: " . mysqli_error($dbLocalhost));

mysqli_select_db($dbLocalhost, "attendance")
    or die("Could not find database: " . mysqli_error($dbLocalhost));

$strName = mysqli_real_escape_string($dbLocalhost, $strName);
$intLength = strlen($strName);

$dbRecords = mysqli_query($dbLocalhost, "SELECT * FROM user_account WHERE role = 'student'
    AND substring(username, 1, $intLength) = '$strName' ORDER BY username ASC")
    or die("Problem reading table: " . mysqli_error($dbLocalhost));

$intRecords = mysqli_num_rows($dbRecords);

if ($intRecords == 0) {
    echo "<p>No student found for '" . htmlspecialchars($strName) . "'.</p>";
} else {
    while ($arrRecords = mysqli_fetch_array($dbRecords)) {
        $strUsername = htmlspecialchars($arrRecords["username"]);
        $strEmail = htmlspecialchars($arrRecords["email"]);
        echo "<p>$strUsername ($strEmail)</p>";
    }
}
?>

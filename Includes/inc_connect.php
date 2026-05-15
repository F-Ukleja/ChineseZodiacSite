<?php
$db_name = "chinese_zodiac";

$DBConnect = mysqli_connect("127.0.0.1", "root", "", $db_name, 3307);

if ($DBConnect === FALSE) {
    echo "<p>Unable to connect to the database server.</p>"
        . "<p>Error code " . mysqli_connect_errno()
        . ": " . mysqli_connect_error() . "</p>";
    exit();
}
?>
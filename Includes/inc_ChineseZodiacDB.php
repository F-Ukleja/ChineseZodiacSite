<?php
$ErrorMsgs = array();

$DBConnect = @new mysqli("127.0.0.1", "root", "", "chinese_zodiac", 3307);

if ($DBConnect->connect_error) {
    $ErrorMsgs[] = "The database server is not available. " . "Connect Error is " . $DBConnect->connect_errno . " " . $DBConnect->connect_error . ".";
}

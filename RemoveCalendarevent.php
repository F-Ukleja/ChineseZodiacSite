<?php
session_start();
require_once("class_EventCalendar.php");

if (class_exists("EventCalendar")) {
    if (isset($_SESSION['currentCalendar']))
        $Calendar = unserialize($_SESSION['currentCalendar']);
    else {
        $Calendar = new EventCalendar();
    }
} else {
    $Calendar = NULL;
}

// ♦♦ remove event ♦♦ \\
if ($Calendar !== NULL && isset($_GET['EventID'])) {
    $Calendar->removeCalendarEvent($_GET['EventID']);
    $_SESSION['currentCalendar'] = serialize($Calendar);
}

// ♦♦ redirect to calendar ♦♦ \\
header("Location: EventCalendar.php?PHPSESSID=" . session_id());
exit();

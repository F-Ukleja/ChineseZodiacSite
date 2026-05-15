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
?>
<!DOCTYPE html>
<html>

<head>
    <title>Event Calendar</title>
    <link rel="stylesheet" type="text/css" href="styles/eventCalendar.css">
</head>

<body>
    <div class="container">
        <h1>Chinese Zodiac Event Calendar</h1>

        <?php
        if ($Calendar === NULL)
            echo "<p>There was an error creating the EventCalendar object.</p>\n";
        else
            $Calendar->getMonthlyCalendar($_GET['Year'] ?? null, $_GET['Month'] ?? null);
        ?>

        <div class="link">
            <a href="AddCalendarEvent.php?PHPSESSID=<?php echo session_id(); ?>">Add an Event to the Calendar</a>
            <a href="index.php">Return to Main Site</a>
        </div>
    </div>
</body>

</html>
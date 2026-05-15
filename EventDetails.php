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
    <title>Event Details</title>
    <link rel="stylesheet" type="text/css" href="styles/eventDetails.css">
</head>

<body>
    <div class="container">
        <h1>Event Details</h1>

        <?php
        if ($Calendar === NULL)
            echo "<p>There was an error creating the EventCalendar object</p>\n";
        else
            $Calendar->getEventDetails($_GET['EventID'] ?? null);
        ?>

        <div class="link">
            <a href="EventCalendar.php?PHPSESSID=<?php echo session_id(); ?>">Back to Calendar</a>
        </div>
    </div>
</body>

</html>
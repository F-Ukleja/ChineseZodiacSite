<?php
session_start();
require_once("class_EventCalendar.php");

if (class_exists("EventCalendar")) {
    if (isset($_SESSION['currentCalendar'])) {
        $Calendar = unserialize($_SESSION['currentCalendar']);
    } else {
        $Calendar = new EventCalendar();
    }
} else {
    $Calendar = NULL;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Calendar Event</title>
    <link rel="stylesheet" type="text/css" href="styles/addEvent.css">
</head>

<body>
    <div class="container">
        <h1>Add Calendar Event</h1>

        <?php
        if (
            isset($_POST['EventDate']) &&
            isset($_POST['EventTitle']) &&
            isset($_POST['EventDesc'])
        ) {

            if ($Calendar === NULL) {
                echo "<div class='message error'>";
                echo "<p>There was an error creating the EventCalendar object.</p>";
                echo "</div>";
            } else {
                echo "<div class='message success'>";
                $Calendar->addEvent(
                    stripslashes($_POST['EventDate']),
                    stripslashes($_POST['EventTitle']),
                    stripslashes($_POST['EventDesc'])
                );
                echo "</div>";
                $_SESSION['currentCalendar'] = serialize($Calendar);
            }
        }
        ?>

        <form action="AddCalendarEvent.php?PHPSESSID=<?php echo session_id(); ?>" method="POST">
            <div class="form-group">
                <label for="EventDate">Date (yyyy-mm-dd): <span class="required">*</span></label>
                <input type="date"
                    id="EventDate"
                    name="EventDate"
                    placeholder="2026-05-10"
                    required />
            </div>

            <div class="form-group">
                <label for="EventTitle">Title: <span class="required">*</span></label>
                <input type="text"
                    id="EventTitle"
                    name="EventTitle"
                    placeholder="Event title"
                    maxlength="50"
                    required />
            </div>

            <div class="form-group">
                <label for="EventDesc">Description: <span style="color: #666;">(optional)</span></label>
                <input type="text"
                    id="EventDesc"
                    name="EventDesc"
                    placeholder="Event description"
                    maxlength="250" />
            </div>

            <input type="submit" name="submit" value="Save Event" />
        </form>

        <div class="link">
            <a href="EventCalendar.php?PHPSESSID=<?php echo session_id(); ?>">View the Event Calendar</a>
        </div>

        <div class="link" style="margin-top: 10px;">
            <a href="index.php">Return to Main Site</a>
        </div>
    </div>
</body>

</html>
<?php
class EventCalendar
{
    private $DBConnect = NULL;

    function __construct()
    {
        include("Includes/inc_ChineseZodiacDB.php");
        $this->DBConnect = $DBConnect;
    }

    function __destruct()
    {
        if (!$this->DBConnect->connect_error) {
            $this->DBConnect->close();
        }
    }

    function __wakeup()
    {
        include("Includes/inc_ChineseZodiacDB.php");
        $this->DBConnect = $DBConnect;
    }

    public function addEvent($Date, $Title, $Description)
    {
        if ((!empty($Date)) && (!empty($Title))) {
            // ♦♦ escape strings to prevent SQL injection ♦♦ \\
            $Date = $this->DBConnect->real_escape_string($Date);
            $Title = $this->DBConnect->real_escape_string($Title);
            $Description = $this->DBConnect->real_escape_string($Description);

            $SQLstring = "INSERT INTO event_calendar" .
                " (EventDate, Title, Description) " .
                " VALUES('$Date', '$Title', '" .
                $Description . "')";

            $QueryResult = $this->DBConnect->query($SQLstring);

            if ($QueryResult === FALSE) {
                echo "<p>Unable to save the event. " .
                    "Error code " . $this->DBConnect->errno .
                    ": " . $this->DBConnect->error . "</p>\n";
            } else {
                echo "<p>The event was successfully saved.</p>\n";
            }
        } else {
            echo "<p>You must provide a date and title for the event.</p>\n";
        }
    }

    // ♦♦ display monthly calendar ♦♦ \\

    public function getMonthlyCalendar($Year, $Month)
    {
        if (empty($Year))
            $Year = date('Y');
            $Month = date('n');

        $FirstDay = mktime(0, 0, 0, $Month, 1, $Year);
        $FirstDOW = date('w', $FirstDay);
        $LeapYearFlag = date('L', $FirstDay);
        $MonthName = date('F', $FirstDay);

        if ($Month == 2)
            $LastDay = 28 + $LeapYearFlag;
        else if (($Month == 4) || ($Month == 6) || ($Month == 9) || ($Month == 11))
            $LastDay = 30;
        else
            $LastDay = 31;

        echo "<table class='calendar'>\n";

        // ♦♦ calendar heading ♦♦ \\

        echo "<tr class='calendar-nav'>";
        echo "<td><a href='" . $_SERVER['SCRIPT_NAME'] . "?PHPSESSID=" . session_id() . "&Year=" . ($Year - 1) . "&Month=$Month'>Previous Year</a></td>\n";

        if ($Month == 1)
            echo "<td><a href='" . $_SERVER['SCRIPT_NAME'] . "?PHPSESSID=" . session_id() . "&Year=" . ($Year - 1) . "&Month=12'>Previous Month</a></td>\n";
        else
            echo "<td><a href='" . $_SERVER['SCRIPT_NAME'] . "?PHPSESSID=" . session_id() . "&Year=$Year&Month=" . ($Month - 1) . "'>Previous Month</a></td>\n";

        echo "<td colspan='3' class='month-name'>$MonthName $Year</td>\n";

        if ($Month == 12)
            echo "<td><a href='" . $_SERVER['SCRIPT_NAME'] . "?PHPSESSID=" . session_id() . "&Year=" . ($Year + 1) . "&Month=1'>Next Month</a></td>\n";
        else
            echo "<td><a href='" . $_SERVER['SCRIPT_NAME'] . "?PHPSESSID=" . session_id() . "&Year=$Year&Month=" . ($Month + 1) . "'>Next Month</a></td>\n";

        echo "<td><a href='" . $_SERVER['SCRIPT_NAME'] . "?PHPSESSID=" . session_id() . "&Year=" . ($Year + 1) . "&Month=$Month'>Next Year</a></td></tr>\n";

        // ♦♦ day headers ♦♦ \\
        echo "<tr class='day-headers'><th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th></tr>\n";

        echo "<tr>";

        for ($i = 0; $i < $FirstDOW; ++$i)
            echo "<td>&nbsp;</td>";

        for ($i = 1; $i <= $LastDay; ++$i) {
            if ((($FirstDOW + $i) % 7) == 1)
                echo "<tr>";

            echo "<td valign='top' class='calendar-day'><strong>$i</strong>";

            $SQLstring = "SELECT EventID, Title FROM event_calendar WHERE EventDate='$Year-$Month-$i'";
            $QueryResult = @$this->DBConnect->query($SQLstring);

            if ($QueryResult !== FALSE) {
                if ($QueryResult->num_rows > 0) {
                    while (($Row = $QueryResult->fetch_assoc()) !== NULL) {
                        echo "<br /><a href='EventDetails.php?PHPSESSID=" . session_id() . "&EventID=" . $Row['EventID'] . "'>" . htmlentities($Row['Title']) . "</a>";
                        echo " [<a href='RemoveCalendarEvent.php?PHPSESSID=" . session_id() . "&EventID=" . $Row['EventID'] . "' style='color: red; font-size: 0.9em;'>X</a>]";
                    }
                }
            }

            echo "</td>";

            if ((($FirstDOW + $i) % 7) == 0)
                echo "</tr>";
        }

        if ((($i + $FirstDOW) % 7) != 1) {
            for ($j = 0; (($i + $j + $FirstDOW) % 7) != 1; ++$j)
                echo "<td>&nbsp;</td>";
            echo "</tr>";
        }

        echo "</table>\n";
    }

    // ♦♦ display event details ♦♦ \\

    public function getEventDetails($EventID)
    {
        if (!empty($EventID)) {
            $EventID = $this->DBConnect->real_escape_string($EventID);

            $SQLstring = "SELECT EventDate, Title, Description FROM event_calendar WHERE EventID=$EventID";
            $QueryResult = $this->DBConnect->query($SQLstring);

            if ($QueryResult !== FALSE && $QueryResult->num_rows > 0) {
                $Row = $QueryResult->fetch_assoc();
                echo "<div class='event-details'>";
                echo "<h2>" . htmlentities($Row['Title']) . "</h2>";
                echo "<p><strong>Date:</strong> " . date('F j, Y', strtotime($Row['EventDate'])) . "</p>";
                echo "<p><strong>Description:</strong> " . (empty($Row['Description']) ? 'No description provided.' : htmlentities($Row['Description'])) . "</p>";
                echo "</div>";
            } else {
                echo "<p>Event not found.</p>";
            }
        } else {
            echo "<p>No event ID specified.</p>";
        }
    }

    // ♦♦ remove event from calendar ♦♦ \\

    public function removeCalendarEvent($EventID)
    {
        if (!empty($EventID)) {
            $EventID = $this->DBConnect->real_escape_string($EventID);

            $SQLstring = "DELETE FROM event_calendar WHERE EventID=$EventID";
            $QueryResult = $this->DBConnect->query($SQLstring);

            if ($QueryResult === FALSE) {
                echo "<p>Unable to delete the event. Error: " . $this->DBConnect->error . "</p>";
            } else {
                echo "<p>The event was successfully removed.</p>";
            }
        } else {
            echo "<p>No event ID specified.</p>";
        }
    }
}
?>
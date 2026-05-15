<!DOCTYPE html>
<html>

<head>
    <title>Public Feedback</title>
    <link rel="stylesheet" type="text/css" href="styles/viewFeedback.css">
</head>
`
<body>
    <div class="container">
        <h1>Public Feedback</h1>
        <h2>Here's What Visitors Are Saying</h2>

        <?php
        include("Includes/inc_connect.php");

        if ($DBConnect !== FALSE) {
            $db_table = "zodiacfeedback";

            $SQLstring = "SELECT * FROM $db_table WHERE public_message = 'Y' ORDER BY message_date DESC, message_time DESC";

            // Execute query
            $QueryResult = mysqli_query($DBConnect, $SQLstring);

            if ($QueryResult === FALSE) {
                echo "<div class='no-feedback'>";
                echo "<strong>Error:</strong> Unable to retrieve feedback.<br>";
                echo "Error: " . mysqli_error($DBConnect);
                echo "</div>";
            } else {
                // Check if any rows were returned
                $num_rows = mysqli_num_rows($QueryResult);

                if ($num_rows == 0) {
                    echo "<div class='no-feedback'>";
                    echo "No public feedback has been submitted yet.<br>";
                    echo "Be the first to share your thoughts!";
                    echo "</div>";
                } else {
                    // Display feedback in a table
                    echo "<table class='feedback-table'>";
                    echo "<tr>";
                    echo "<th>Date</th>";
                    echo "<th>Name</th>";
                    echo "<th>Message</th>";
                    echo "</tr>";

                    // Fetch and display each row
                    while ($row = mysqli_fetch_assoc($QueryResult)) {
                        echo "<tr>";
                        echo "<td class='date-time'>";
                        echo date('M j, Y', strtotime($row['message_date'])) . "<br>";
                        echo date('g:i A', strtotime($row['message_time']));
                        echo "</td>";
                        echo "<td><strong>" . htmlspecialchars($row['sender']) . "</strong></td>";
                        echo "<td>" . htmlspecialchars($row['message']) . "</td>";
                        echo "</tr>";
                    }

                    echo "</table>";

                    echo "<p style='text-align: center; margin-top: 20px; color: #666;'>";
                    echo "Showing $num_rows public message(s)";
                    echo "</p>";
                }
            }

            // Close connection
            mysqli_close($DBConnect);
        }
        ?>

        <div class="back-link">
            <a href="zodiac_feedback.html">Add Your Feedback</a>
            <a href="index.php">Return to Main Site</a>
        </div>
    </div>
</body>

</html>
<!DOCTYPE html>
<html>

<head>
    <title>Feedback Submitted</title>
    <link rel="stylesheet" type="text/css" href="Styles/processFeedback.css">
</head>

<body>
    <div class="container">
        <h1>Feedback Submission</h1>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $sender = trim($_POST['sender'] ?? '');
            $message = trim($_POST['message'] ?? '');
            $public_message = isset($_POST['public_message']) ? 'Y' : 'N';

            if (empty($sender) || empty($message)) {
                echo "<div class='error'>";
                echo "<p>Please fill in all fields.</p>";
                echo "</div>";
            } else {
                include("Includes/inc_connect.php");

                if ($DBConnect !== FALSE) {
                    $db_table = "zodiacfeedback";

                    $message_date = date('Y-m-d');
                    $message_time = date('H:i:s');

                    $sender = mysqli_real_escape_string($DBConnect, $sender);
                    $message = mysqli_real_escape_string($DBConnect, $message);

                    $SQLstring = "INSERT INTO $db_table (message_date, message_time, sender, message, public_message) VALUES ('$message_date', '$message_time', '$sender', '$message', '$public_message')";

                    $QueryResult = mysqli_query($DBConnect, $SQLstring);

                    if ($QueryResult === FALSE) {
                        echo "<div class='error'>";
                        echo "<strong>Error:</strong> Unable to save your feedback<br>";
                        echo "Error: " . mysqli_error($DBConnect);
                        echo "</div>";
                    } else {
                        echo "<div class='success'>";
                        echo "<h2>Thank You</h2>";
                        echo "<p><strong>Your comment has been successfully added</strong></p>";
                        if ($public_message == 'Y') {
                            echo "<p>Your message will be displayed publicly on the site</p>";
                        } else {
                            echo "<p>Your message has been saved privately</p>";
                        }
                        echo "</div>";
                    }

                    mysqli_close($DBConnect);
                }
            }
        } else {
            echo "<div class='error'>";
            echo "<strong>Error:</strong> Invalid request method.";
            echo "</div>";
        }
        ?>

        <div class="back-link">
            <a href="zodiac_feedback.html">Submit Another Feedback</a>
            <a href="index.php">Return to Main Site</a>
        </div>
    </div>
</body>

</html>
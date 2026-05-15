<?php
session_start();

$survey_questions = array(
    1 => "Was the navigation straightforward and did all the links work?",
    2 => "Was the selection of background color, font color, and font size appropriate?",
    3 => "Were the images appropriate and did they complement the Web content?",
    4 => "Were the descriptions of the PHP program complete and easy to understand?",
    5 => "Was the PHP code structured properly and well commented?"
);

$question_count = count($survey_questions);

// ♦♦ process response and move to next question ♦♦ \\
if (isset($_SESSION['CurrentQuestion'])) {
    if (($_SESSION['CurrentQuestion'] > 0) && (isset($_POST['response']))) {
        $_SESSION['Responses'][$_SESSION['CurrentQuestion']] = $_POST['response'];
    }
    ++$_SESSION['CurrentQuestion'];
} else {
    $_SESSION['CurrentQuestion'] = 0;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Web Survey</title>
    <link rel="stylesheet" type="text/css" href="styles/webSurvey.css">

</head>

<body>
    <div class="container">
        <h1>Chinese Zodiac Web Survey</h1>

        <?php
        // ♦♦ display introduction message ♦♦ \\
        if ($_SESSION['CurrentQuestion'] == 0) {
        ?>
            <p>Thank you for reviewing the Chinese Zodiac Web site. Your responses to the following five questions will help improve the effectiveness of my site.</p>
        <?php
        } else if ($_SESSION['CurrentQuestion'] > $question_count) {
        ?>
            <p><strong>Thank you for completing the survey!</strong></p>

            <?php
            $emailTo = "fukleja@stu.clcillinois.edu";
            $emailSubject = "Chinese Zodiac Web Survey Results";
            $emailBody = "Survey Results:\n\n";

            if (isset($_SESSION['Responses']) && !empty($_SESSION['Responses'])) {
                foreach ($_SESSION['Responses'] as $qNum => $response) {
                    $emailBody .= "Question $qNum: " . $survey_questions[$qNum] . "\n";
                    $emailBody .= "Response: $response\n\n";
                }

                @mail($emailTo, $emailSubject, $emailBody);

                echo "<div class='results'>";
                echo "<h2>Your Survey Responses:</h2>";

                foreach ($_SESSION['Responses'] as $qNum => $response) {
                    echo "<div class='result-item'>";
                    echo "<div class='result-question'>Question $qNum: " . $survey_questions[$qNum] . "</div>";
                    echo "<div class='result-answer'>Your Response: $response</div>";
                    echo "</div>";
                }

                echo "</div>";
            }

            session_destroy();
            ?>

            <div class="back-link">
                <a href="index.php">Return to Main Site</a>
            </div>
        <?php
        // ♦♦ display current question ♦♦ \\
        } else {
            echo "<div class='question'>";
            echo "Question " . $_SESSION['CurrentQuestion'] . ": ";
            echo $survey_questions[$_SESSION['CurrentQuestion']];
            echo "</div>\n";
        }
        
        if ($_SESSION['CurrentQuestion'] <= $question_count) {
            echo "<form method='post' action='web_survey.php'>\n";
            echo "<input type='hidden' name='PHPSESSID' value='" . session_id() . "' />\n";

            if ($_SESSION['CurrentQuestion'] > 0) {
                echo "<p>";
                echo "<input type='radio' name='response' value='Exceeds Expectations' /> Exceeds Expectations<br />\n";
                echo "<input type='radio' name='response' value='Meets Expectations' checked='checked' /> Meets Expectations<br />\n";
                echo "<input type='radio' name='response' value='Below Expectations' /> Below Expectations";
                echo "</p>\n";
            }

            echo "<input type='submit' name='submit' value='";
            if ($_SESSION['CurrentQuestion'] == 0)
                echo "Start the survey";
            else if ($_SESSION['CurrentQuestion'] == $question_count)
                echo "Finished";
            else
                echo "Next Question";
            echo "' />\n";
            echo "</form>\n";
        }
        ?>
    </div>
</body>

</html>
<!DOCTYPE html>
<html>

<head>
    <title>Quiz Statistics</title>
    <link rel="stylesheet" href="styles/quizStat.css">
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Quiz Statistics</h1>
            <p>Chinese Zodiac Quiz Performance Data</p>
        </div>

        <div class="content">
            <?php
            $statsFile = 'quiz_data/statistics.txt';

            if (!file_exists($statsFile)) {
                echo "<div class='no-data'>";
                echo "No statistics available yet. Complete a quiz to see statistics!";
                echo "</div>";
            } else {
                $statsContent = file_get_contents($statsFile);
                $stats = json_decode($statsContent, true);

                if ($stats === null || empty($stats)) {
                    echo "<div class='no-data'>";
                    echo "No statistics available yet. Complete a quiz to see statistics!";
                    echo "</div>";
                } else {
                    // ♦♦ total quizzes ♦♦ \\
                    echo "<div class='stat-section'>";
                    echo "<h2>Total Quizzes Completed</h2>";
                    echo "<div class='stat-highlight'>" . $stats['total_quizzes'] . "</div>";
                    echo "</div>";

                    // ♦♦ quiz performance ♦♦ \\
                    echo "<div class='stat-section'>";
                    echo "<h2>Question Performance</h2>";
                    echo "<p>How many times each question was answered correctly:</p>";
                    echo "<table class='stat-table'>";
                    echo "<tr><th>Question</th><th>Times Correct</th><th>Success Rate</th></tr>";

                    // ♦♦ load questions for display ♦♦ \\
                    $questionsFile = 'quiz_data/quizData.txt';
                    $questions = array();
                    if (file_exists($questionsFile)) {
                        $lines = file($questionsFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                        foreach ($lines as $line) {
                            $parts = explode('|', $line);
                            if (count($parts) == 5) {
                                $questions[$parts[0]] = $parts[2];
                            }
                        }
                    }
                    // ♦♦ display question stats ♦♦ \\
                    if (isset($stats['question_correct'])) {
                        foreach ($stats['question_correct'] as $qNum => $correctCount) {
                            $questionText = isset($questions[$qNum]) ? $questions[$qNum] : "Question $qNum";
                            $percentage = $stats['total_quizzes'] > 0 ?
                                round(($correctCount / $stats['total_quizzes']) * 100) : 0;

                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($questionText) . "</td>";
                            echo "<td>$correctCount / {$stats['total_quizzes']}</td>";
                            echo "<td>";
                            echo "<div class='bar-container'>";
                            echo "<div class='bar' style='width: $percentage%;'></div>";
                            echo "</div>";
                            echo " $percentage%";
                            echo "</td>";
                            echo "</tr>";
                        }
                    }
                    echo "</table>";
                    echo "</div>";
                    echo "<div class='stat-section'>";
                    echo "<h2>Grade Distribution</h2>";
                    echo "<p>How many people achieved each grade:</p>";
                    echo "<table class='stat-table'>";
                    echo "<tr><th>Grade</th><th>Number of People</th><th>Percentage</th></tr>";

                    if (isset($stats['grade_distribution'])) {
                        // ♦♦ sort grades ♦♦ \\
                        ksort($stats['grade_distribution'], SORT_NUMERIC);

                        foreach ($stats['grade_distribution'] as $grade => $count) {
                            $percentage = $stats['total_quizzes'] > 0 ?
                                round(($count / $stats['total_quizzes']) * 100) : 0;

                            echo "<tr>";
                            echo "<td><strong>$grade%</strong></td>";
                            echo "<td>$count</td>";
                            echo "<td>";
                            echo "<div class='bar-container'>";
                            echo "<div class='bar' style='width: $percentage%;'></div>";
                            echo "</div>";
                            echo " $percentage%";
                            echo "</td>";
                            echo "</tr>";
                        }
                    }
                    echo "</table>";
                    echo "</div>";
                }
            }
            ?>

            <div class="back-link">
                <a href="ChineseZodiacQuiz.php">Back to Quiz</a>
                <a href="index.php?page=midterm_assessment" style="margin-left: 15px;">Back to Midterm Page</a>
            </div>
        </div>
    </div>
</body>

</html>
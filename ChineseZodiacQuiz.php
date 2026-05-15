<!DOCTYPE html>
<html>

<head>
    <title>Chinese Zodiac Quiz</title>
    <link rel="stylesheet" href="styles/quiz.css">
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Chinese Zodiac Quiz</h1>
            <p>Let's test your knowledge of the Chinese Zodiac!</p>
        </div>
        <div class="content">
            <?php

            // ♦♦ read questions from txt ♦♦ \\
            $questionsFile = 'quiz_data/quizData.txt';

            if (!file_exists($questionsFile)) {
                die("Error: Questions file not found!");
            }

            // ♦♦ initialize arrays ♦♦ \\
            $questionData = array();
            $correctAnswers = array();
            $questions = array();
            $questionTypes = array();
            $answerChoices = array();

            // ♦♦ clean questions file ♦♦ \\
            $lines = file($questionsFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $parts = explode('|', $line);
                if (count($parts) == 5) {

                    // ♦♦ extract data ♦♦ \\
                    $qNum = $parts[0];
                    $qType = $parts[1];
                    $qText = $parts[2];
                    $choices = $parts[3];
                    $correct = $parts[4];

                    $questions[$qNum] = $qText;
                    $questionTypes[$qNum] = $qType;
                    $answerChoices[$qNum] = !empty($choices) ? explode(',', $choices) : array();

                    // ♦♦ build questionData array ♦♦ \\
                    $questionData[$qNum] = array(
                        'question' => $qText,
                        'type' => $qType,
                        'choices' => !empty($choices) ? explode(',', $choices) : array()
                    );

                    // ♦♦ correct answers (like "12, twelve")♦♦ \\
                    if (strpos($correct, ',') !== false) {
                        $correctAnswers[$qNum] = explode(',', $correct);
                    } else {
                        $correctAnswers[$qNum] = $correct;
                    }
                }
            }

            // ♦♦ check form submission ♦♦ \\
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $errors = array();
                $name = trim($_POST['name'] ?? '');
                $email = trim($_POST['email'] ?? '');

                // ♦♦ valid name/email ♦♦ \\
                if (empty($name)) {
                    $errors[] = "Name is required.";
                }
                if (empty($email)) {
                    $errors[] = "Email address is required.";
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = "Please enter a valid email address.";
                }

                // ♦♦ check if all questions answered ♦♦ \\
                $blankQuestions = 0;
                for ($i = 1; $i <= 10; $i++) {
                    if (!isset($_POST["q$i"]) || trim($_POST["q$i"]) == '') {
                        $blankQuestions++;
                    }
                }

                if ($blankQuestions > 0) {
                    $errors[] = "You must answer all $blankQuestions remaining question(s) before the quiz can be graded.";
                }

                // ♦♦ for errors, show and redisplay ♦♦ \\
                if (!empty($errors)) {
                    echo "<div class='alert alert-error'>";
                    echo "<strong>Please fix the following errors:</strong><ul>";
                    foreach ($errors as $error) {
                        echo "<li>$error</li>";
                    }
                    echo "</ul></div>";
                } else {

                    // ♦♦ grade quiz ♦♦ \\
                    $score = 0;
                    $results = array();

                    foreach ($correctAnswers as $question => $correctAnswer) {
                        $userAnswer = trim($_POST[$question] ?? '');

                        // ♦♦ handle both single answers and array answers
                        if (is_array($correctAnswer)) {
                            $isCorrect = false;

                            foreach ($correctAnswer as $acceptableAnswer) {
                                if (strcasecmp($userAnswer, $acceptableAnswer) == 0) {

                                    $isCorrect = true;
                                    break;
                                }
                            }

                            $displayCorrectAnswer = $correctAnswer[0];
                        } else {

                            // ♦♦ single answer case insensitive ♦♦ \\
                            $isCorrect = (strcasecmp($userAnswer, $correctAnswer) == 0);
                            $displayCorrectAnswer = $correctAnswer;
                        }

                        if ($isCorrect) {
                            $score++;
                        }

                        $results[$question] = array(
                            'user' => $userAnswer,
                            'correct' => $displayCorrectAnswer,
                            'isCorrect' => $isCorrect
                        );
                    }

                    $percentage = ($score / 10) * 100;

                    // ♦♦ track statistics ♦♦ \\
                    $statsFile = 'quiz_data/statistics.txt';

                    // ♦♦ read existing stats or create new ♦♦ \\
                    if (file_exists($statsFile)) {
                        $statsContent = file_get_contents($statsFile);
                        $stats = json_decode($statsContent, true);
                        if ($stats === null) {
                            $stats = array();
                        }
                    } else {
                        $stats = array();
                    }

                    // ♦♦ initialize stats structure if empty ♦♦ \\
                    if (!isset($stats['total_quizzes'])) {
                        $stats['total_quizzes'] = 0;
                    }
                    if (!isset($stats['question_correct'])) {
                        $stats['question_correct'] = array();
                    }
                    if (!isset($stats['grade_distribution'])) {
                        $stats['grade_distribution'] = array();
                    }

                    // ♦♦ update total quizzes ♦♦ \\
                    $stats['total_quizzes']++;

                    // ♦♦ update correct counts ♦♦ \\
                    foreach ($results as $qNum => $result) {
                        if (!isset($stats['question_correct'][$qNum])) {
                            $stats['question_correct'][$qNum] = 0;
                        }
                        if ($result['isCorrect']) {
                            $stats['question_correct'][$qNum]++;
                        }
                    }

                    // ♦♦ update grade distribution (by percentage) ♦♦ \\
                    $gradeKey = (string)$percentage;
                    if (!isset($stats['grade_distribution'][$gradeKey])) {
                        $stats['grade_distribution'][$gradeKey] = 0;
                    }
                    $stats['grade_distribution'][$gradeKey]++;

                    // ♦♦ save stats to file ♦♦ \\
                    file_put_contents($statsFile, json_encode($stats, JSON_PRETTY_PRINT));
                    echo "<div class='score-display'>";

                    echo "<div>Quiz Results for <strong>" . htmlspecialchars($name) . "</strong></div>";

                    echo "<div class='score'>$score / 10</div>";

                    // ♦♦ custom messages ♦♦ \\
                    if ($score == 10) {
                        $message = "Flawless! You might be the Jade Emperor incarnate.";
                    } elseif ($score >= 7) {
                        $message = "Nice! You seem to be cultured in the ways of the Zodiac.";
                    } elseif ($score >= 5) {
                        $message = "Keep studying. The Zodiac has many secrets to uncover.";
                    } else {
                        $message = "Did you even visit my website?";
                    }

                    echo "<div>You answered $score out of 10 questions correctly for a score of " . number_format($percentage, 0) . "%</div>";

                    echo "<div style='margin-top: 15px; font-size: 1.2em; font-weight: bold;'>$message</div>";

                    echo "</div>";

                    foreach ($results as $qNum => $result) {
                        echo "<div class='result-card'>";

                        echo "<div class='result-question'>" . $questions[$qNum] . "</div>";

                        if ($result['isCorrect']) {
                            echo "<div class='result-answer correct'>";

                            echo "Your answer: <strong>" . htmlspecialchars($result['user']) . "</strong> - Correct!";

                            echo "</div>";
                        } else {
                            echo "<div class='result-answer incorrect'>";

                            echo "Your answer: <strong>" . htmlspecialchars($result['user']) . "</strong><br>";

                            echo "Correct answer: <strong>" . htmlspecialchars($result['correct']) . "</strong>";

                            echo "</div>";
                        }

                        echo "</div>";
                    }

                    // ♦♦ email results ♦♦ \\
                    $emailSubject = "Chinese Zodiac Quiz Results";

                    $emailBody = "Quiz Results for $name ($email)\n\n";

                    $emailBody .= "Score: $score/10 = $percentage%\n\n";

                    foreach ($results as $qNum => $result) {
                        $emailBody .= $questions[$qNum] . "\n";

                        $emailBody .= "Your answer: " . $result['user'] . "\n";

                        if (!$result['isCorrect']) {
                            $emailBody .= "Correct answer: " . $result['correct'] . "\n";
                        }

                        $emailBody .= "\n";
                    }

                    // ♦♦ email attempt ♦♦ \\
                    @mail($email, $emailSubject, $emailBody);

                    echo "<div class='alert alert-success'>";

                    echo "Quiz results have been emailed to " . htmlspecialchars($email);

                    echo "</div>";

                    echo "<div style='text-align: center; margin-top: 30px;'>";

                    echo "<a href='ChineseZodiacQuiz.php' class='btn btn-submit'>Take Quiz Again</a>";

                    echo "</div>";

                    // ♦♦ hide form after grading ♦♦ \\
                    $hideForm = true;
                }
            }

            // ♦♦ show form if errors ♦♦ \\
            if (!isset($hideForm)):
            ?>

                <div class="info-section">
                    <h2>Your Information</h2>
                    <p class="required">* Your name and email address are required</p>
                </div>

                <form method="post" action="">
                    <div class="form-group">
                        <label for="name">Your Name <span class="required">*</span></label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Your Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                    </div>

                    <div class="info-section">
                        <p><strong>Instructions:</strong> You must answer all 10 questions before the quiz can be graded.</p>
                    </div>

                    <?php
                    // ♦♦ get questions from file ♦♦ \\
                    $questionNum = 1;
                    foreach ($questionData as $qNum => $qData) {
                        echo "<div class='question-card'>";

                        echo "<span class='question-number'>Question $questionNum</span>";

                        echo "<div class='question-text'>" . htmlspecialchars($qData['question']) . "</div>";

                        // ♦♦ get form input / question type ♦♦ \\
                        if ($qData['type'] == 'multiChoice') {
                            echo "<select name='$qNum' class='multiChoice' required>";

                            echo "<option value=''>-- Select the correct answer --</option>";

                            foreach ($qData['choices'] as $choice) {
                                $selected = (isset($_POST[$qNum]) && $_POST[$qNum] == $choice) ? 'selected' : '';

                                echo "<option value='" . htmlspecialchars($choice) . "' $selected>" . htmlspecialchars($choice) . "</option>";
                            }
                            echo "</select>";
                        } elseif ($qData['type'] == 'trueFalse') {
                            echo "<div class='trueFalse'>";

                            foreach ($qData['choices'] as $choice) {
                                $id = $qNum . '_' . strtolower($choice);

                                $checked = (isset($_POST[$qNum]) && $_POST[$qNum] == $choice) ? 'checked' : '';

                                echo "<div class='trueFalse-option'>";

                                echo "<input type='radio' id='$id' name='$qNum' value='$choice' $checked required>";

                                echo "<label for='$id'>$choice</label>";

                                echo "</div>";
                            }
                            echo "</div>";
                        } elseif ($qData['type'] == 'fillBlank') {
                            $value = htmlspecialchars($_POST[$qNum] ?? '');

                            echo "<div class='fillBlank'>";

                            echo "<input type='text' name='$qNum' placeholder='Enter your response here' value='$value' required>";

                            echo "</div>";
                        }

                        echo "</div>";

                        $questionNum++;
                    }
                    ?>

                    <div class="button-group">
                        <button type="submit" class="btn btn-submit">Submit Quiz</button>
                        <button type="reset" class="btn btn-reset">Reset Quiz</button>
                    </div>
                </form>

            <?php endif; ?>
        </div>
    </div>
    <p style="text-align: center; margin-top: 30px;">
            <a href="index.php" style="color: #ffffff; text-decoration: none; font-weight: bold;">← Return to Main Site</a>
        </p>
</body>

</html>
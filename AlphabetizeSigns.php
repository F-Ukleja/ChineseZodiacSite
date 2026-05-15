<!DOCTYPE html>
<html>

<head>
    <title>Alphabetize Zodiac Signs</title>
    <link rel="stylesheet" type="text/css" href="styles/alphabetize.css">
</head>

<body>
    <div class="container">
        <h1>Alphabetize Chinese Zodiac Signs</h1>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['signs'])) {
            $input = trim($_POST['signs']);

            if (empty($input)) {
                echo "<div class='error'>Please enter the zidiac signs.</div>";
            } else {
                // ♦♦ split by commas & remove empty values ♦♦ \\
                $signsArray = array_map('trim', explode(',', $input));
                $signsArray = array_filter($signsArray);

                if (count($signsArray) == 0) {
                    echo "<div class='error'>Please enter valid zodiac signs separated by commas.</div>";
                } else {
                    natcasesort($signsArray);

                    // ♦♦ display ♦♦ \\
                    echo "<div class='result'>";
                    echo "<h2>Alphabetized Zodiac Signs</h2>";
                    echo "<p>You entered " . count($signsArray) . " zodiac sign(s):</p>";
                    echo "<ol>";
                    foreach ($signsArray as $sign) {
                        echo "<li>" . htmlspecialchars($sign) . "</li>";
                    }
                    echo "</ol>";
                    echo "</div>";
                }
            }
        }
        ?>

        <div class="instructions">
            <strong>Instructions:</strong> Enter the 12 Chinese zodiac signs in any order, separated by commas.
            They will be displayed in alphabetical order.
        </div>

        <form method="post" action="">
            <div class="form-group">
                <label for="signs">Enter Zodiac Signs:</label>
                <input type="text"
                    id="signs"
                    name="signs"
                    placeholder="e.g., Rat, Ox, Tiger, Rabbit, Dragon, Snake..."
                    value="<?php echo htmlspecialchars($_POST['signs'] ?? ''); ?>"
                    required>
            </div>
            <input type="submit" value="Alphabetize Signs">
        </form>

        <p style="text-align: center; margin-top: 30px;">
            <a href="index.php" style="color: #8B0000; font-weight: bold;">Return to Main Site</a>
        </p>
    </div>
</body>

</html>
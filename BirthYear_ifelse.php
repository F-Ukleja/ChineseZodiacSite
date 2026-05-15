<!DOCTYPE html>
<html>
<head>
    <title>Birth Year - If/Else</title>
    <link rel="stylesheet" type="text/css" href="styles/birthYear.css">
</head>
<body>
    <div class="container">
        <h1>Chinese Zodiac Birth Year Calculator</h1>
        <p>Enter your 4-digit birth year to reveal your Chinese Zodiac sign:</p>
        <form method="post" action="">
            <label for="birthYear">Birth Year:</label>
            <input type="text" id="birthYear" name="birthYear" required />
            <input type="submit" value="Find my zodiac sign" />
        </form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['birthYear'])) {

    $birthYear = trim($_POST['birthYear']);

    if (!is_numeric($birthYear) || empty($birthYear)) {
        echo "<p class='error'>Please enter a valid 4-digit year.</p>";
    }
    else {
        // ♦♦ Calculate (12-year cycle starting from Rat in 1900) ♦♦ \\
        $zodiacIndex = ($birthYear - 1900) % 12;
        
        if ($zodiacIndex == 0) {
            $zodiacSign = "Rat";
            $zodiacImage = "Rat.jpg";
        }
        elseif ($zodiacIndex == 1) {
            $zodiacSign = "Ox";
            $zodiacImage = "Ox.jpg";
        }
        elseif ($zodiacIndex == 2) {
            $zodiacSign = "Tiger";
            $zodiacImage = "Tiger.jpg";
        }
        elseif ($zodiacIndex == 3) {
            $zodiacSign = "Rabbit";
            $zodiacImage = "Rabbit.jpg";
        }
        elseif ($zodiacIndex == 4) {
            $zodiacSign = "Dragon";
            $zodiacImage = "Dragon.jpg";
        }
        elseif ($zodiacIndex == 5) {
            $zodiacSign = "Snake";
            $zodiacImage = "Snake.jpg";
        }
        elseif ($zodiacIndex == 6) {
            $zodiacSign = "Horse";
            $zodiacImage = "Horse.jpg";
        }
        elseif ($zodiacIndex == 7) {
            $zodiacSign = "Goat";
            $zodiacImage = "Goat.jpg";
        }
        elseif ($zodiacIndex == 8) {
            $zodiacSign = "Monkey";
            $zodiacImage = "Monkey.jpg";
        }
        elseif ($zodiacIndex == 9) {
            $zodiacSign = "Rooster";
            $zodiacImage = "Rooster.jpg";
        }
        elseif ($zodiacIndex == 10) {
            $zodiacSign = "Dog";
            $zodiacImage = "Dog.jpg";
        }
        else { // ♦♦ index == 11 ♦♦ \\
            $zodiacSign = "Pig";
            $zodiacImage = "Pig.jpg";
        }

        // ♦♦ Statistics directory ♦♦ \\
        if (!file_exists("Statistics")) {
            mkdir("Statistics", 0777);
        }

        $statsFile = "Statistics/year_$birthYear.txt";
        if (file_exists($statsFile)) {
            $count = (int) file_get_contents($statsFile);
        }
        else {
            $count = 0;
        }

        $count++;
        file_put_contents($statsFile, $count);

        echo "<div class='result'>";
        echo "<h2 style='color: #DAA520; text-align: center;'>You were born under the sign of the $zodiacSign!</h2>";
        echo "<img src='Images/$zodiacImage' alt='$zodiacSign' />";
        echo "<p style='color: #DAA520; text-align: center;'>You are visitor number <strong>$count</strong> to enter <strong>$birthYear</strong>.</p>";
        echo "</div>";
    }
}
?>
    </div>
</body>
</html>
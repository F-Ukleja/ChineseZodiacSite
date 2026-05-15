<!DOCTYPE html>
<html>

<head>
    <title>Birth Year - Switch</title>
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
        // ♦♦ multidimensional array for presidents ♦♦ \\
        $AnimalSigns = array(
            "Rat" => array(
                "Start Date" => 1900,
                "End Date" => 2020,
                "President" => "George Washington"
            ),
            "Ox" => array(
                "Start Date" => 1901,
                "End Date" => 2021,
                "President" => "Barack Obama"
            ),
            "Tiger" => array(
                "Start Date" => 1902,
                "End Date" => 2022,
                "President" => "Dwight Eisenhower"
            ),
            "Rabbit" => array(
                "Start Date" => 1903,
                "End Date" => 2023,
                "President" => "John Adams"
            ),
            "Dragon" => array(
                "Start Date" => 1904,
                "End Date" => 2024,
                "President" => "Abraham Lincoln"
            ),
            "Snake" => array(
                "Start Date" => 1905,
                "End Date" => 2025,
                "President" => "John Kennedy"
            ),
            "Horse" => array(
                "Start Date" => 1906,
                "End Date" => 2026,
                "President" => "Theodore Roosevelt"
            ),
            "Goat" => array(
                "Start Date" => 1907,
                "End Date" => 2027,
                "President" => "James Madison"
            ),
            "Monkey" => array(
                "Start Date" => 1908,
                "End Date" => 2028,
                "President" => "Harry Truman"
            ),
            "Rooster" => array(
                "Start Date" => 1909,
                "End Date" => 2029,
                "President" => "Grover Cleveland"
            ),
            "Dog" => array(
                "Start Date" => 1910,
                "End Date" => 2030,
                "President" => "George Walker Bush"
            ),
            "Pig" => array(
                "Start Date" => 1911,
                "End Date" => 2031,
                "President" => "Ronald Reagan"
            )
        );

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['birthYear'])) {

            $birthYear = trim($_POST['birthYear']);

            if (!is_numeric($birthYear) || empty($birthYear)) {
                echo "<p class='error'>Please enter a valid 4-digit year.</p>";
            } else {
                $zodiacIndex = ($birthYear - 1900) % 12;

                switch ($zodiacIndex) {
                    case 0:
                        $zodiacSign = "Rat";
                        $zodiacImage = "Rat.jpg";
                        break;
                    case 1:
                        $zodiacSign = "Ox";
                        $zodiacImage = "Ox.jpg";
                        break;
                    case 2:
                        $zodiacSign = "Tiger";
                        $zodiacImage = "Tiger.jpg";
                        break;
                    case 3:
                        $zodiacSign = "Rabbit";
                        $zodiacImage = "Rabbit.jpg";
                        break;
                    case 4:
                        $zodiacSign = "Dragon";
                        $zodiacImage = "Dragon.jpg";
                        break;
                    case 5:
                        $zodiacSign = "Snake";
                        $zodiacImage = "Snake.jpg";
                        break;
                    case 6:
                        $zodiacSign = "Horse";
                        $zodiacImage = "Horse.jpg";
                        break;
                    case 7:
                        $zodiacSign = "Goat";
                        $zodiacImage = "Goat.jpg";
                        break;
                    case 8:
                        $zodiacSign = "Monkey";
                        $zodiacImage = "Monkey.jpg";
                        break;
                    case 9:
                        $zodiacSign = "Rooster";
                        $zodiacImage = "Rooster.jpg";
                        break;
                    case 10:
                        $zodiacSign = "Dog";
                        $zodiacImage = "Dog.jpg";
                        break;
                    case 11:
                        $zodiacSign = "Pig";
                        $zodiacImage = "Pig.jpg";
                        break;
                }

                // ♦♦ statistics directory ♦♦ \\
                if (!file_exists('statistics')) {
                    mkdir('statistics', 0777);
                }

                $statsFile = "statistics/year_$birthYear.txt";

                if (file_exists($statsFile)) {
                    $count = (int)file_get_contents($statsFile);
                } else {
                    $count = 0;
                }

                $count++;

                file_put_contents($statsFile, $count);

                echo "<div class='result'>";
                echo "<h2 style='color: #8b0000; text-align: center;'>You were born under the sign of the $zodiacSign!</h2>";
                echo "<img src='Images/$zodiacImage' alt='$zodiacSign' />";

                // ♦♦ build president message from array ♦♦ \\
                $SignMessage = "If your Chinese zodiac sign is the $zodiacSign, you share a zodiac sign with President " .
                    $AnimalSigns[$zodiacSign]["President"] . ". ";

                $SignMessage .= "Years of the $zodiacSign include ";

                for (
                    $i = $AnimalSigns[$zodiacSign]["Start Date"];
                    $i < $AnimalSigns[$zodiacSign]["End Date"];
                    $i += 12
                ) {
                    $SignMessage .= $i . ", ";
                }

                $SignMessage .= "and " . $AnimalSigns[$zodiacSign]["End Date"] . ".";

                echo "<p style='color: #8b0000; margin: 20px; line-height: 1.8; text-align: center;'>$SignMessage</p>";

                echo "<p style='color: #8b0000; text-align: center;'>You are visitor number <strong>$count</strong> to enter <strong>$birthYear</strong>.</p>";
                echo "</div>";
            }
        }
        ?>
    </div>
</body>

</html>
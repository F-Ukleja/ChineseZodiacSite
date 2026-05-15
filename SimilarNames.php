<!DOCTYPE html>
<html lang="en">

<head>
    <title>Similar Names</title>
    <link rel="stylesheet" type="text/css" href="styles/similarNames.css">
</head>

<body>
    <h1>Similar Names</h1>
    <hr />

    <?php

    // ♦♦ sign array ♦♦ \\
    $signNames = array(
        "Rat",
        "Ox",
        "Tiger",
        "Rabbit",
        "Dragon",
        "Snake",
        "Horse",
        "Goat",
        "Monkey",
        "Rooster",
        "Dog",
        "Pig",
    );

    $levenSmall = 999999;
    $similarTextLarge = 0;

    // ♦♦ compare loops ♦♦ \\
    for ($i = 0; $i < 11; ++$i) {
        for ($j = $i + 1; $j < 12; ++$j) {
            $levenValue = levenshtein($signNames[$i], $signNames[$j]);
            if ($levenValue < $levenSmall) {
                $levenSmall = $levenValue;
                $levenWord1 = $signNames[$i];
                $levenWord2 = $signNames[$j];
            }

            $similarTextValue = similar_text($signNames[$i], $signNames[$j]);
            if ($similarTextValue > $similarTextLarge) {
                $similarTextLarge = $similarTextValue;
                $similarTextWord1 = $signNames[$i];
                $similarTextWord2 = $signNames[$j];
            }
        }
    }

    echo "<p>The levenshtein() function has determined that ";
    echo "&quot;$levenWord1&quot; and ";
    echo "&quot;$levenWord2&quot; are the most similar names.</p>\n";

    echo "<p>The similar_text() function has determined that ";
    echo "&quot;$similarTextWord1&quot; and ";
    echo "&quot;$similarTextWord2&quot; are the most similar names.</p>\n";

    ?>

</body>

</html>
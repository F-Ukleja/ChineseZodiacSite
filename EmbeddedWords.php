<!DOCTYPE html>
<html>
<head>
    <title>Embedded Words</title>
    <link rel="stylesheet" type="text/css" href="styles/embeddedWords.css">
</head>
<body>
    <h1>Embedded Words</h1>
    <hr />

    <?php

    // ♦♦ test phrases ♦♦ \\
    $phrases = array(
        "Your Chinese zodiac sign tells a lot about your personality.", "Embed PHP scripts within an HTML document.");

        // ♦♦ sign names ♦♦ \\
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
            "Pig"
        );

        // ♦♦ build letter counts ♦♦ \\
        function buildLetterCounts($text) {
            $text = strtoupper($text);
            $letterCounts = count_chars($text);
            return $letterCounts;
        }

        // ♦♦ check if array 1 contains all letters for 2 ♦♦ \\
        function A_Contains_B($A, $B) {
            $retVal = TRUE;
            $first_letter_index = ord('A');
            $last_letter_index = ord('Z');

        for ($letter_index = $first_letter_index; $letter_index <= $last_letter_index; $letter_index++) {
            if ($A[$letter_index] < $B[$letter_index]) {
                $retVal = FALSE;
            }
        }
        return $retVal;
    }

    foreach ($phrases as $phrase) {
        $phraseArray = BuildLetterCounts($phrase);
        $goodWords = array();
        $badWords = array();
        
        foreach ($signNames as $word) {
            $wordArray = BuildLetterCounts($word);
            if (A_Contains_B($phraseArray, $wordArray))
                $goodWords[] = $word;
            else
                $badWords[] = $word;
        }
        
        echo "<p>The following words can be made from the letters in the phrase ";
        echo "&quot;$phrase&quot;:";
        foreach ($goodWords as $word)
            echo " $word";
        echo "</p>\n";
        
        echo "<p>The following words can not be made from the letters in the phrase ";
        echo "&quot;$phrase&quot;:";
        foreach ($badWords as $word)
        echo " $word";
        echo "</p>\n";
        echo "<hr />\n";
    } 
    ?>

</body>
</html>
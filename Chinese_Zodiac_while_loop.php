
<!DOCTYPE html>
<html>
<head>
    <title>Chinese Zodiac: While Loop</title>
    <link rel="stylesheet" type="text/css" href="styles/loops.css">
</head>
<body>
    <h1>Chinese Zodiac Years (1912 - <?php echo date("Y"); ?>) - While Loop</h1>
    
    <?php

    // ♦♦ array of animals ♦♦ \\
    $zodiac = array("Rat", "Ox", "Tiger", "Rabbit", "Dragon", "Snake", "Horse", "Goat", "Monkey", "Rooster", "Dog", "Pig");
    
    $startYear = 1912;
    $currentYear = date("Y");
    
    echo "<table>";
    
    // ♦♦ header with animal names and images ♦♦ \\
    echo "<tr>";
    $i = 0;
    while ($i < 12) {
        echo "<th>";
        echo "<img src='Images/" . $zodiac[$i] . ".jpg' alt='" . $zodiac[$i] . "' /><br />";
        echo $zodiac[$i];
        echo "</th>";
        $i++;
    }
    echo "</tr>";
    
    // ♦♦ loop and display years ♦♦ \\
    $year = $startYear;
    while ($year <= $currentYear) {
        $zodiacIndex = ($year - 1912) % 12;
        
        if ($zodiacIndex == 0) {
            echo "<tr>";
        }
        
        echo "<td>" . $year . "</td>";
        
        if ($zodiacIndex == 11 || $year == $currentYear) {
            $cellsToFill = 11 - $zodiacIndex;
            $j = 0;
            while ($j < $cellsToFill) {
                echo "<td>&nbsp;</td>";
                $j++;
            }
            echo "</tr>";
        }
        
        $year++;
    }
    
    echo "</table>";
    ?>
    
</body>
</html>
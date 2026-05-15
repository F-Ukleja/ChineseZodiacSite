<!DOCTYPE html>
<html>
<head>
    <title>Chinese Zodiac: For Loop</title>
    <link rel="stylesheet" type="text/css" href="styles/loops.css">
</head>
<body>
    <h1>Chinese Zodiac Years (1912 - <?php echo date("Y"); ?>)</h1>
    
    <?php
    // ♦♦ array of animals ♦♦ \\
    $zodiac = array("Rat", "Ox", "Tiger", "Rabbit", "Dragon", "Snake", "Horse", "Goat", "Monkey", "Rooster", "Dog", "Pig");
    
    $startYear = 1912;
    $currentYear = date("Y");
    
    echo "<table>";
    
    // ♦♦ header with animal names and images ♦♦ \\
    echo "<tr>";
    for ($i = 0; $i < 12; $i++) {
        echo "<th>";
        echo "<img src='Images/" . $zodiac[$i] . ".jpg' alt='" . $zodiac[$i] . "' /><br />";
        echo $zodiac[$i];
        echo "</th>";
    }
    echo "</tr>";
    
    for ($year = $startYear; $year <= $currentYear; $year++) {
        $zodiacIndex = ($year - 1912) % 12;
        
        // ♦♦ start (index 0) ♦♦ \\
        if ($zodiacIndex == 0) {
            echo "<tr>";
        }
        
        echo "<td>" . $year . "</td>";
        
        // ♦♦ close (index 11) ♦♦ \\
        if ($zodiacIndex == 11 || $year == $currentYear) {

            // ♦♦ default ♦♦ \\
            $cellsToFill = 11 - $zodiacIndex;
            for ($j = 0; $j < $cellsToFill; $j++) {
                echo "<td>&nbsp;</td>";
            }
            echo "</tr>";
        }
    }
    
    echo "</table>";
    ?>
    
</body>
</html>
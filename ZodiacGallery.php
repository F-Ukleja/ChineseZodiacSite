<!DOCTYPE html>
<html>
<head>
    <title>Chinese Zodiac Image Gallery</title>
    <link rel="stylesheet" type="text/css" href="styles/imageGallery.css">
</head>

<body>
    <div class="container">
        <h1>Chinese Zodiac Image Gallery</h1>

        <div class="instructions">
            <strong>Zodiac Gallery:</strong> Click on any image below to view that zodiac sign.
        </div>

        <?php
        $zodiacGallery = array(
            "Rat.jpg" => "The Rat: Quick-witted and resourceful",
            "Ox.jpg" => "The Ox: Diligent and dependable",
            "Tiger.jpg" => "The Tiger: Brave and confident",
            "Rabbit.jpg" => "The Rabbit: Gentle and elegant",
            "Dragon.jpg" => "The Dragon: Confident and intelligent",
            "Snake.jpg" => "The Snake: Enigmatic and wise",
            "Horse.jpg" => "The Horse: Animated and energetic",
            "Goat.jpg" => "The Goat: Calm and gentle",
            "Monkey.jpg" => "The Monkey: Sharp and smart",
            "Rooster.jpg" => "The Rooster: Observant and hardworking",
            "Dog.jpg" => "The Dog: Loyal and honest",
            "Pig.jpg" => "The Pig: Compassionate and generous"
        );
        ?>

        <div class="gallery">
            <?php
            // ♦♦ loop through array ♦♦ \\
            foreach ($zodiacGallery as $imageFile => $caption) {
                echo "<div class='gallery-item'>";
                echo "<a href='Images/$imageFile' target='_blank'>";
                echo "<img src='Images/$imageFile' alt='$caption' />";
                echo "<div class='caption'>$caption</div>";
                echo "</a>";
                echo "</div>";
            }
            ?>
        </div>

        <div class="back-link">
            <a href="index.php">← Return to Main Site</a>
        </div>
    </div>
</body>

</html>
<?php
// ♦♦ random proverb ♦♦ \\
$proverbsPath = 'proverbs/proverbs.txt';
if (file_exists($proverbsPath)) {
    $proverbs = file($proverbsPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $proverbCount = count($proverbs);

    if ($proverbCount > 0) {
        $randomIndex = rand(0, $proverbCount - 1);
        $randomProverb = $proverbs[$randomIndex];
    } else {
        $randomProverb = "No proverbs available yet.";
    }
} else {
    $randomProverb = "Proverbs file not found.";
}

// ♦♦ random dragon ♦♦ \\
$dragonImages = array();
$imagesDir = 'Images/';

// ♦♦ read files from 'Images' ♦♦ \\
if (is_dir($imagesDir)) {
    $files = scandir($imagesDir);

    foreach ($files as $file) {
        if (preg_match('/^Dragon\d+\.(gif|jpg|png)$/i', $file)) {
            $dragonImages[] = $file;
        }
    }
}

// ♦♦ shuffle array ♦♦ \\
if (!empty($dragonImages)) {
    shuffle($dragonImages);
    $randomDragon = $dragonImages[0];
} else {
    $randomDragon = null;
}
?>

<div style="text-align: center; padding: 10px;">
    <p style="font-style: italic; color: #DAA520; margin: 10px 0;">
        <strong>Chinese Proverb:</strong><br />
        "<?php echo htmlspecialchars($randomProverb); ?>"
    </p>

    <?php if ($randomDragon): ?>
        <div style="margin: 15px 0;">
            <img src="Images/<?php echo htmlspecialchars($randomDragon); ?>"
                alt="Dragon"
                style="max-width: 100px; height: auto;" />
        </div>
    <?php endif; ?>

    <p style="color: #DAA520; font-size: 0.9em; margin: 5px 0;">
        Total visitors to this site: <?php echo isset($visitors) ? $visitors : 'N/A'; ?>
    </p>

    <p>&copy; <?php echo "Frank Ukleja ~ ";
                echo date("Y"); ?></p>
</div>
<!DOCTYPE html>
<html>
<head>
    <title>Show Source Code</title>
    <link rel="stylesheet" href="styles/sourceCode.css">
</head>
<body>
    <div class="container">
        <h1>Source Code Viewer</h1>
        
        <?php
        if (isset($_GET['source_file'])) {
            $SourceFile = file_get_contents(stripslashes($_GET['source_file']));
            highlight_string($SourceFile);
        }
        else {
            echo "<p>No source file name entered</p>\n";
        }
        ?>
    </div>
</body>
</html>
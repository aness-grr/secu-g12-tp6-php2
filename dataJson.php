<?php
// Session to read $persons (sessions, slide XX)
session_start();
$persons = $_SESSION['persons'] ?? [];

// Recompute $lignes and $points (count + foreach, slide XX)
$lignes = count($persons);
$points = 0;
foreach ($persons as $p) {
    
    $points += $p['points'];
}

// Encode the 3 variables as JSON with json_encode (JSON, slide XX)
$json = json_encode(
    ['data' => $persons, 'lignes' => $lignes, 'points' => $points],
    JSON_UNESCAPED_UNICODE
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Console Table</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container">
        <!-- Display the JSON (echo + htmlspecialchars, slide XX) -->
        <pre class="json"><?= htmlspecialchars($json) ?></pre>
        <div id="container_btn">
            <form action="index.php" method="get">
                <button class="btn-blue" type="submit">Back</button>
            </form>
        </div>
    </div>
</body>
</html>
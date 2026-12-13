<?php
// Start the session so $persons is kept between pages (sessions, slide XX)
session_start();

// Declare the associative array $persons (associative arrays, slide XX)
// It is initialised only once; afterwards it lives in $_SESSION (isset, slide XX)
if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = [
        ['nom' => 'nom-1', 'prenom' => 'prenom-1', 'points' => 5],
        ['nom' => 'nom-2', 'prenom' => 'prenom-2', 'points' => 10],
        ['nom' => 'nom-3', 'prenom' => 'prenom-3', 'points' => 15],
    ];
}
$persons = $_SESSION['persons'];

// Number of rows using count (built-in functions, slide XX)
$lignes = count($persons);

// Total points computed with a foreach loop (loops, slide XX)
$points = 0;
foreach ($persons as $p) {
    $points += $p['points'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD-Persons</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Last name</th>
                    <th>First name</th>
                    <th>Points</th>
                    <th>Select</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Rows generated dynamically with foreach on key/value (loops, slide XX)
                // The row number is recomputed on every display: $i + 1
                foreach ($persons as $i => $p) {
                    echo '<tr class="row">';
                    echo '<td class="col_number">' . ($i + 1) . '</td>';
                    // htmlspecialchars prevents HTML injection (security, slide XX)
                    echo '<td class="col_text">' . htmlspecialchars($p['nom']) . '</td>';
                    echo '<td class="col_text">' . htmlspecialchars($p['prenom']) . '</td>';
                    echo '<td class="col_number">' . (int)$p['points'] . '</td>';
                    echo '<td class="col_chkbox"><input type="checkbox"></td>';
                    echo '</tr>';
                }
                ?>
            </tbody>
        </table>

        <!-- Summary: ids p1, p2, p3 as in TP4 (short echo tag, slide XX) -->
        <div id="container_summary">
            <p id="p1"><?= $lignes ?> line(s)</p>
            <p id="p2"></p>
            <p id="p3">Total point(s)= <?= $points ?></p>
        </div>

        <!-- Each button is a small GET form that opens another page (forms, slide XX) -->
        <div id="container_btn">
            <form action="dataJson.php" method="get"><button id="btn_console" class="btn-consol" type="submit">Console Table</button></form>
            <form action="formDelete.php" method="get"><button id="btn_del" class="btn-del" type="submit">Delete</button></form>
            <form action="formAdd.php" method="get"><button id="btn_add" class="btn-add" type="submit">Add</button></form>
        </div>
    </div>
</body>

</html>
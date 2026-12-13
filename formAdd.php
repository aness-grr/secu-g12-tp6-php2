<?php
// Session (sessions, slide XX)
session_start();
// Read a possible error message set by addPerson.php ($_SESSION, slide XX)
$erreur = $_SESSION['erreur'] ?? '';
unset($_SESSION['erreur']);   // shown only once (unset, slide XX)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add a person</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container">
        <?php if ($erreur !== ''): ?>
            <p class="error"><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <!-- POST form to addPerson.php, fields name="nom", "prenom", "points" (forms, slide XX) -->
        <form action="addPerson.php" method="post" id="form_container">
            <div class="form_group">
                <label class="form_label">Last name:</label>
                <input type="text" name="nom" class="form_field" required/>
            </div>
            <div class="form_group">
                <label class="form_label">First name:</label>
                <input type="text" name="prenom" class="form_field" required/>
            </div>
            <div class="form_group">
                <label class="form_label">Points:</label>
                <input type="number" name="points" class="form_field" required/>
            </div>
            <div class="form_group">
                <button class="btn-blue" type="submit">Add</button>
                <!-- Cancel: back to index.php without validating or processing the fields -->
                <button class="btn-blue" type="submit" formaction="index.php" formmethod="get" formnovalidate>Cancel</button>
            </div>
        </form>
    </div>
</body>
</html>
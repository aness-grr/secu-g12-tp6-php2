<?php
// Session (sessions, slide XX)
session_start();
// Possible error message coming from deletePerson.php (slide XX)
$erreur = $_SESSION['erreur'] ?? '';
unset($_SESSION['erreur']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete a person</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container">
        <?php if ($erreur !== ''): ?>
            <p class="error"><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <!-- POST form to deletePerson.php, field name="id" (forms, slide XX) -->
        <form action="deletePerson.php" method="post" id="form_container">
            <div class="form_group">
                <label class="form_label">ID:</label>
                <input type="number" name="id" min="1" class="form_field" required/>
            </div>
            <div class="form_group">
                <button class="btn-blue" type="submit">Delete</button>
                <button class="btn-blue" type="submit" formaction="index.php" formmethod="get" formnovalidate>Cancel</button>
            </div>
        </form>
    </div>
</body>
</html>
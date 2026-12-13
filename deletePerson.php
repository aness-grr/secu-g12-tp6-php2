<?php
// Access the session to modify $persons (sessions, slide XX)
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // The ID entered is the displayed row number (1, 2, 3...) (superglobals, slide XX)
    $id = $_POST['id'] ?? '';

    // Check: numeric and within [1 ; count] (conditions, slide XX)
    if (!is_numeric($id) || $id < 1 || $id > count($_SESSION['persons'])) {
        $_SESSION['erreur'] = 'Invalid ID: no row has this number.';
        header('Location: formDelete.php');   // redirection (header, slide XX)
        exit;
        
    }

    // array_splice removes the element AND reindexes the array, so the
    // numbering stays continuous (array functions, slide XX)
    array_splice($_SESSION['persons'], (int)$id - 1, 1);
}

// Back to the main page (header, slide XX)
header('Location: index.php');
exit;
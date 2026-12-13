<?php
// Access the session to modify $persons from this page (sessions, slide XX)
session_start();

// Process only if the page was called by a POST form ($_SERVER, slide XX)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read the fields from $_POST; trim removes surrounding spaces (superglobals, slide XX)
    $nom    = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    
    $points = $_POST['points'] ?? '';

    // Server-side validation: conditions + is_numeric (conditional statements, slide XX)
    if ($nom === '' || $prenom === '' || !is_numeric($points)) {
        $_SESSION['erreur'] = 'All fields are required and points must be a number.';
        header('Location: formAdd.php');   // redirection (header, slide XX)
        exit;
    }

    // Append a new element to the session array with [] (arrays, slide XX)
    $_SESSION['persons'][] = [
        'nom'    => $nom,
        'prenom' => $prenom,
        'points' => (int)$points,
    ];
}

// Redirect to the main page (header('Location: ...'), slide XX)
header('Location: index.php');
exit;
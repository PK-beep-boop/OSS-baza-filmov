<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vpisano_ime = trim($_POST['uporabnisko_ime'] ?? '');
    $vpisano_geslo = trim($_POST['geslo'] ?? '');

    $vrstice = file('db/administratorji.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $najden = false;

    foreach ($vrstice as $vrstica) {
        list($id, $ime, $geslo) = explode('|', $vrstica);

        if ($vpisano_ime === $ime && $vpisano_geslo === $geslo) {
            $_SESSION['uporabnik'] = $ime;
            $_SESSION['uporabnik_id'] = $id;
            $najden = true;
            break;
        }
    }

    if (!$najden) {
        $_SESSION['napaka_prijava'] = "Napačno up. ime ali geslo";
    }
}
header("Location: index.php");
exit();
?>
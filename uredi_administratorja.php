<?php
session_start();

if (!isset($_SESSION['uporabnik'])) {
    header("Location: index.php");
    exit();
}
$db = 'db/administratorji.txt';

if ((!isset($_GET['id'])) || ($_GET['id'] !== $_SESSION['uporabnik_id'])) {
    header("Location: administratorji.php");
    exit();
}

$id_za_urejanje = $_GET['id'];
$vrstice = file($db, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$trenutni_admin = null;

foreach ($vrstice as $vrstica) {
    list($id, $ime, $geslo) = explode("|", $vrstica);
    if ($id === $id_za_urejanje) {
        $trenutni_admin = ['id' => $id, 'ime' => $ime, 'geslo' => $geslo];
        break;
    }
}

if (!$trenutni_admin) {
    header("Location: administratorji.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novo_ime = trim($_POST['uporabnisko_ime'] ?? '');
    $novo_geslo = trim($_POST['geslo'] ?? '');

    if ($novo_ime !== '' && $novo_geslo !== '') {
        $nove_vrstice = [];

        foreach ($vrstice as $vrstica) {
            list($id, $ime, $geslo) = explode('|', $vrstica);
            if ($id === $id_za_urejanje) {
                $nove_vrstice[] = $id . '|' . $novo_ime . '|' . $novo_geslo;
            }
            else {
                $nove_vrstice[] = $vrstica;
            }
        }
        file_put_contents($db, implode(PHP_EOL, $nove_vrstice) . PHP_EOL);

        $_SESSION['uporabnik'] = $novo_ime;
        header("Location: uredi_administratorja.php?id=" . urlencode($id_za_urejanje));
        exit();
    }
}

?>
<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uredi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="container-fluid bg-primary text-white py-3 shadow-sm">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1 class="h3 mb-0">
                        <a href="index.php" class="text-white text-decoration-none">Baza filmov</a>
                    </h1>
                </div>
            </div>
        </div>
    </header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
        <?php if (isset($_SESSION['uporabnik'])): ?>
            <div class="ms-auto d-flex align-items-center text-white">
                <span class="me-3">Prijavljen: <strong><?= htmlspecialchars($_SESSION['uporabnik']) ?></strong></span>
                <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        Več
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="administratorji.php">Urejanje administratorjev</a></li>
                        <li><a class="dropdown-item" href="odjava.php">Odjava</a></li>
                    </ul>
                </div>
            </div>
        <?php endif; ?>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <a href="administratorji.php" class="btn btn-outline-secondary mb-3">Nazaj na seznam</a>
                <div class="card p-4 shadow-sm">
                    <h4 class="mb-3">Uredi svoje podatke</h4>
                    <form action="uredi_administratorja.php?id=<?= urldecode($trenutni_admin['id']) ?>" method="post">
                        <div class="mb-3">
                            <label class="form-label">Uporabniško ime</label>
                            <input type="text" name="uporabnisko_ime" class="form-control" value="<?= htmlspecialchars($trenutni_admin['ime']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Geslo</label>
                            <input type="text" name="geslo" class="form-control" value="<?= htmlspecialchars($trenutni_admin['geslo']) ?>" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Shrani</button>
                    </form>
                </div>
            </div>
        </div>
    </div>



    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script> 
    <script src="script.js"></script>
</body>
</html>
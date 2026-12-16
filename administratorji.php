<?php
session_start();

if (!isset($_SESSION['uporabnik'])) {
    header("Location: index.php");
    exit();
}

$db = 'db/administratorji.txt';

if (isset($_GET['izbrisi_id'])) {
    $id_za_izbris = $_GET['izbrisi_id'];

    if ($id_za_izbris !== $_SESSION['uporabnik_id']) {
        $vrstice = file($db, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $nove_vrstice = [];

        foreach ($vrstice as $vrstica) {
            list($id, $ime, $geslo) = explode('|', $vrstica);
            if ($id !== $id_za_izbris) {
                $nove_vrstice[] = $vrstica;
            }
        }
        file_put_contents($db, implode(PHP_EOL, $nove_vrstice) . PHP_EOL);
    }
    header("Location: administratorji.php");
    exit();
}

$admins = file($db, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
?>
<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>administratorji</title>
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
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Seznam administratorjev</h3>
        </div>
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Uporabniško ime</th>
                    <th>Geslo</th>
                    <th>Uredi/izbriši</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($admins as $vrstica): ?>
                    <?php list($id, $ime, $geslo) = explode('|', $vrstica); ?>
                    <tr>
                        <td><?= htmlspecialchars($id) ?></td>
                        <td><?= htmlspecialchars($ime) ?></td>
                        <td><?= htmlspecialchars($geslo) ?></td>
                        <td>
                            <?php if ($id === $_SESSION['uporabnik_id']): ?>
                                <a href="uredi_administratorja.php?id=<?= urlencode($id) ?>" class="btn btn-warning btn-sm">Uredi</a>
                            <?php else: ?>
                                <a href="administratorji.php?izbrisi_id=<?= urlencode($id) ?>" class="btn btn-warning btn-sm">Izbriši</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>




    <footer class="container-fluid bg-dark text-white text-center py-3 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <p class="mb-0">Avtor: Patrik Knuplež</p>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script> 
    <script src="script.js"></script>
</body>
</html>
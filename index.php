<?php
session_start();
?>
<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baza filmov</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="d-flex flex-column min-vh-100">
    <header class="container-fluid bg-primary text-white py-3 shadow-sm">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1 class="h3 mb-0">
                        <a href="index.html" class="text-white text-decoration-none">Baza filmov</a>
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

    <?php if (!isset($_SESSION['uporabnik'])): ?>
        <main class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <h3 class="mb-3">Prijava administratorja</h3>
                    <form action="prijava.php" method="post">
                        <div class="mb-3">
                            <label class="form-label">Uporabniško ime</label>
                            <input type="text" name="uporabnisko_ime" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Geslo</label>
                            <input type="password" name="geslo" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Vpis</button>
                    </form>
                    <?php if (isset($_SESSION['napaka_prijava'])): ?>
                        <div class="alert alert-danger mt-3">
                            <?= $_SESSION['napaka_prijava']; unset($_SESSION['napaka_prijava']); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>

    <?php else: ?>
        <main class="container flex-grow-1">
            <div class="row g-4">
                <div class="col-md-6">
                    <h2 class="h4 mb-3">Žanri</h2>
                    <div class="input-group mb-3">
                        <input type="text" id="vnos-zanra" class="form-control" placeholder="Vnesi nov žanr...">
                        <button class="btn btn-primary" type="button" id="dodaj-zanr">Dodaj</button>
                    </div>
                    <ul class="list-group mb-3" id="seznam-zanrov">
                        <li class="list-group-item list-group-item-action">Akcija</li>
                        <li class="list-group-item list-group-item-action">Komedija</li>
                        <li class="list-group-item list-group-item-action">Drama</li>
                    </ul>

                    <button class="btn btn-danger" type="button" id="brisi-zanr">Briši</button>
                </div>
                <div class="col-md-6">
                    <h2 class="h4 mb-3">Seznam filmov</h2>

                    <div class="input-group mb-3">
                        <input type="text"  id="vnos-filma" class="form-control" placeholder="Vnesi naslov...">
                        <button type="button" id="dodaj-film" class="btn btn-primary">Dodaj</button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover border" id="tabela-filmov">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Naslov</th>
                                    <th>Žanr</th>
                                    <th>Datum in čas vnosa</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                    <button class="btn btn-danger" type="button" id="brisi-film">Briši</button>
                </div>
            </div>
        </main>
    <?php endif; ?>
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
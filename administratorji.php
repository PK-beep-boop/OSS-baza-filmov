<?php
session_start();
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
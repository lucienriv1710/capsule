<?php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? '') ?> - La Capsule temporelle</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <a class="brand" href="index.php">La Capsule temporelle</a>
            <nav class="nav" aria-label="Navigation principale">
                <a href="index.php?url=mur">Le mur</a>
                <a href="index.php?url=creer">Créer une capsule</a>
            </nav>
        </div>
    </header>

<?= $content ?? '' ?>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> La Capsule temporelle</p>
        </div>
    </footer>
</body>
</html>

<?php ?>
<main class="container">
    <section class="panel">
        <h1>Page non trouvée</h1>
        <p><?= htmlspecialchars($message ?? 'Cette page n’existe pas.') ?></p>
        <a class="btn" href="index.php">Retour au mur</a>
    </section>
</main>

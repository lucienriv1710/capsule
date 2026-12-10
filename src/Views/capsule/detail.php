<?php ?>
<main class="container">
    <section class="panel capsule capsule-<?= htmlspecialchars($capsule->getClasseTheme()) ?> <?php if ($capsule->isOuverte()): ?>capsule-ouverte<?php else: ?>capsule-scellee<?php endif; ?>">
        <span class="capsule-theme"><?= htmlspecialchars($capsule->getNomTheme()) ?></span>
        <h1><?= htmlspecialchars($capsule->getTitre()) ?></h1>
        <p class="muted">
            De <?= htmlspecialchars($capsule->getAuteur()) ?> pour <?= htmlspecialchars($capsule->getDestinataire()) ?>
            · créée le <?= htmlspecialchars(date('d/m/Y', strtotime($capsule->getDateCreation()))) ?>
        </p>

        <?php if ($capsule->isOuverte()): ?>
            <p class="capsule-status">Ouverte depuis le <?= htmlspecialchars(date('d/m/Y', strtotime($capsule->getDateOuverture()))) ?></p>
            <p class="capsule-message"><?= htmlspecialchars($capsule->getMessage()) ?></p>
        <?php else: ?>
            <p class="capsule-status">
                Cette capsule est scellée. Elle s'ouvrira le
                <?= htmlspecialchars(date('d/m/Y', strtotime($capsule->getDateOuverture()))) ?>
                (<?= htmlspecialchars($capsule->getTempsRestant()) ?>).
            </p>
        <?php endif; ?>

        <a class="btn" href="index.php?url=mur">← Retour au mur</a>
    </section>
</main>

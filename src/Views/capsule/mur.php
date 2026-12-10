<?php ?>
<main class="container">
    <div class="page-intro">
        <h1>Le mur des capsules</h1>
    </div>

    <form class="filters" method="get" action="index.php">
        <input type="hidden" name="url" value="mur">

        <div class="form-group">
            <label for="etat">État</label>
            <select id="etat" name="etat">
                <option value="">Toutes</option>
                <option value="scellee" <?php if ($etat === 'scellee'): ?>selected<?php endif; ?>>Scellées</option>
                <option value="ouverte" <?php if ($etat === 'ouverte'): ?>selected<?php endif; ?>>Ouvertes</option>
            </select>
        </div>

        <div class="form-group">
            <label for="destinataire">Destinataire</label>
            <select id="destinataire" name="destinataire">
                <option value="">Tous</option>
                <?php foreach ($destinataires as $d): ?>
                    <option value="<?= htmlspecialchars($d['destinataire']) ?>"
                        <?php if ($d['destinataire'] === $destinataire): ?>selected<?php endif; ?>>
                        <?= htmlspecialchars($d['destinataire']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit">Filtrer</button>
    </form>

    <?php if (!$capsules): ?>
        <p class="empty-state">Aucune capsule ne correspond à ta recherche.</p>
    <?php else: ?>
        <ul class="capsule-grid">
            <?php foreach ($capsules as $c): ?>
                <li class="card capsule capsule-<?= htmlspecialchars($c->getClasseTheme()) ?> <?php if ($c->isOuverte()): ?>capsule-ouverte<?php else: ?>capsule-scellee<?php endif; ?>">
                    <div class="card-body">
                        <span class="capsule-theme"><?= htmlspecialchars($c->getNomTheme()) ?></span>
                        <h2><?= htmlspecialchars($c->getTitre()) ?></h2>
                        <p class="muted">De <?= htmlspecialchars($c->getAuteur()) ?> pour <?= htmlspecialchars($c->getDestinataire()) ?></p>

                        <?php if ($c->isOuverte()): ?>
                            <p class="capsule-status">Ouverte depuis le <?= htmlspecialchars(date('d/m/Y', strtotime($c->getDateOuverture()))) ?></p>
                        <?php else: ?>
                            <p class="capsule-status">Scellée : elle s'ouvre <?= htmlspecialchars($c->getTempsRestant()) ?></p>
                        <?php endif; ?>

                        <a class="btn" href="index.php?url=detail&amp;id=<?= $c->getIdCapsule() ?>">Voir la capsule</a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>

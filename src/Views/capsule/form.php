<main class="container">
    <div class="page-intro">
        <h1>Créer une capsule</h1>
        <p>Écris ton message, choisis une date : la capsule restera scellée jusque-là.</p>
    </div>

    <?php if ($erreurs): ?>
        <div class="alert alert-error" role="alert">
            <ul>
                <?php foreach ($erreurs as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form class="panel form-grid" method="post" action="index.php?url=creer">
        <div class="form-group">
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" maxlength="100" required
                   value="<?= htmlspecialchars($valeurs['titre']) ?>">
        </div>

        <div class="form-group">
            <label for="auteur">Auteur</label>
            <input type="text" id="auteur" name="auteur" maxlength="50" required
                   value="<?= htmlspecialchars($valeurs['auteur']) ?>">
        </div>

        <div class="form-group">
            <label for="destinataire">Destinataire</label>
            <input type="text" id="destinataire" name="destinataire" maxlength="50" required
                   value="<?= htmlspecialchars($valeurs['destinataire']) ?>">
        </div>

        <div class="form-group">
            <label for="id_theme">Thème</label>
            <select id="id_theme" name="id_theme" required>
                <option value="">Choisir un thème</option>
                <?php foreach ($themes as $t): ?>
                    <option value="<?= $t->getIdTheme() ?>" <?php if ($valeurs['id_theme'] === (string) $t->getIdTheme()): ?>selected<?php endif; ?>>
                        <?= htmlspecialchars($t->getNomTheme()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="date_ouverture">Date d'ouverture</label>
            <input type="date" id="date_ouverture" name="date_ouverture" required min="<?= date('Y-m-d') ?>"
                   value="<?= htmlspecialchars($valeurs['date_ouverture']) ?>">
        </div>

        <div class="form-group form-group-full">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="6" required><?= htmlspecialchars($valeurs['message']) ?></textarea>
        </div>

        <div class="form-group form-group-full">
            <button type="submit">Sceller la capsule</button>
        </div>
    </form>
</main>

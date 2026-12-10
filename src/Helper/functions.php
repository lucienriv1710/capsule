<?php

declare(strict_types=1);

function render(string $view, array $donnees = []): void
{
    extract($donnees);
    ob_start();
    require __DIR__ . '/../Views/' . $view . '.php';
    $content = ob_get_clean();
    require __DIR__ . '/../Views/layout.php';
}

function hydrate(object $objet, array $ligne): object
{
    foreach ($ligne as $cle => $valeur) {
        $methode = 'set' . str_replace('_', '', ucwords($cle, '_'));
        if (method_exists($objet, $methode)) {
            $objet->$methode($valeur);
        }
    }

    return $objet;
}

<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\CapsuleRepository;
use App\Models\ThemeRepository;

class CapsuleControllers
{
    public function mur(): void
    {
        $etat = trim($_GET['etat'] ?? '');
        $destinataire = trim($_GET['destinataire'] ?? '');

        if (!in_array($etat, ['scellee', 'ouverte'], true)) {
            $etat = '';
        }

        $model = new CapsuleRepository();
        render('capsule/mur', [
            'title' => 'Le mur des capsules',
            'capsules' => $model->findAll($etat, $destinataire),
            'destinataires' => $model->findDestinataires(),
            'etat' => $etat,
            'destinataire' => $destinataire,
        ]);
    }

    public function detail(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $capsule = (new CapsuleRepository())->find($id);

        if ($capsule === null) {
            $this->pageErreur('Cette capsule n’existe pas.');
            return;
        }

        render('capsule/detail', [
            'title' => $capsule->getTitre(),
            'capsule' => $capsule,
        ]);
    }

    public function creer(): void
    {
        $themeModel = new ThemeRepository();
        $erreurs = [];
        $valeurs = ['titre' => '', 'message' => '', 'auteur' => '', 'destinataire' => '', 'id_theme' => '', 'date_ouverture' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $valeurs['titre'] = trim($_POST['titre'] ?? '');
            $valeurs['message'] = trim($_POST['message'] ?? '');
            $valeurs['auteur'] = trim($_POST['auteur'] ?? '');
            $valeurs['destinataire'] = trim($_POST['destinataire'] ?? '');
            $valeurs['id_theme'] = trim($_POST['id_theme'] ?? '');
            $valeurs['date_ouverture'] = trim($_POST['date_ouverture'] ?? '');

            if ($valeurs['titre'] === '') {
                $erreurs[] = 'Le titre est obligatoire.';
            }
            if ($valeurs['message'] === '') {
                $erreurs[] = 'Le message est obligatoire.';
            }
            if ($valeurs['auteur'] === '') {
                $erreurs[] = 'L’auteur est obligatoire.';
            }
            if ($valeurs['destinataire'] === '') {
                $erreurs[] = 'Le destinataire est obligatoire.';
            }
            if (!$themeModel->exists((int) $valeurs['id_theme'])) {
                $erreurs[] = 'Le thème choisi n’existe pas.';
            }

            $ouverture = \DateTimeImmutable::createFromFormat('!Y-m-d', $valeurs['date_ouverture']);
            $aujourdhui = new \DateTimeImmutable('today');

            if ($ouverture === false) {
                $erreurs[] = 'La date d’ouverture est invalide.';
            } elseif ($ouverture <= $aujourdhui) {
                $erreurs[] = 'La date d’ouverture doit être dans le futur.';
            }

            if ($erreurs === []) {
                try {
                    (new CapsuleRepository())->insert(
                        $valeurs['titre'],
                        $valeurs['message'],
                        $valeurs['auteur'],
                        $valeurs['destinataire'],
                        $ouverture->format('Y-m-d'),
                        (int) $valeurs['id_theme']
                    );
                    header('Location: index.php?url=mur');
                    exit;
                } catch (\PDOException $e) {
                    $erreurs[] = 'La capsule n’a pas pu être enregistrée (un champ est peut-être trop long). Réessaie.';
                }
            }
        }

        render('capsule/form', [
            'title' => 'Créer une capsule',
            'themes' => $themeModel->findAll(),
            'erreurs' => $erreurs,
            'valeurs' => $valeurs,
        ]);
    }

    public function pageErreur(string $message = 'Cette page n’existe pas.'): void
    {
        http_response_code(404);
        render('errors/404', ['title' => 'Page non trouvée', 'message' => $message]);
    }
}

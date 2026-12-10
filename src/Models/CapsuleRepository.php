<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class CapsuleRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnexion();
    }

    private function toEntities(array $rows): array
    {
        return array_map(static fn (array $row) => hydrate(new Capsule(), $row), $rows);
    }

    public function findAll(string $etat, string $destinataire): array
    {
        $sql = <<<'SQL'
            SELECT c.id_capsule, c.titre, c.auteur, c.destinataire, c.date_creation, c.date_ouverture,
                   c.id_theme, t.nom_theme,
                   (c.date_ouverture <= CURDATE()) AS ouverte,
                   DATEDIFF(c.date_ouverture, CURDATE()) AS jours_restants,
                   CASE WHEN c.date_ouverture <= CURDATE() THEN c.message ELSE NULL END AS message
            FROM capsule AS c
            INNER JOIN theme AS t ON t.id_theme = c.id_theme
            WHERE 1 = 1
            SQL;

        if ($etat === 'ouverte') {
            $sql .= ' AND c.date_ouverture <= CURDATE()';
        } elseif ($etat === 'scellee') {
            $sql .= ' AND c.date_ouverture > CURDATE()';
        }
        if ($destinataire !== '') {
            $sql .= ' AND c.destinataire = :destinataire';
        }
        $sql .= ' ORDER BY c.date_ouverture ASC';

        $stmt = $this->db->prepare($sql);
        if ($destinataire !== '') {
            $stmt->bindValue(':destinataire', $destinataire, PDO::PARAM_STR);
        }
        $stmt->execute();

        return $this->toEntities($stmt->fetchAll());
    }

    public function find(int $id): ?Capsule
    {
        $sql = <<<'SQL'
            SELECT c.id_capsule, c.titre, c.auteur, c.destinataire, c.date_creation, c.date_ouverture,
                   c.id_theme, t.nom_theme,
                   (c.date_ouverture <= CURDATE()) AS ouverte,
                   DATEDIFF(c.date_ouverture, CURDATE()) AS jours_restants,
                   CASE WHEN c.date_ouverture <= CURDATE() THEN c.message ELSE NULL END AS message
            FROM capsule AS c
            INNER JOIN theme AS t ON t.id_theme = c.id_theme
            WHERE c.id_capsule = :id_capsule
            SQL;
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id_capsule', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();

        if ($row === false) {
            return null;
        }

        return hydrate(new Capsule(), $row);
    }

    public function findDestinataires(): array
    {
        return $this->db->query('SELECT DISTINCT destinataire FROM capsule ORDER BY destinataire')->fetchAll();
    }

    public function insert(string $titre, string $message, string $auteur, string $destinataire, string $dateOuverture, int $idTheme): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO capsule (titre, message, auteur, destinataire, date_ouverture, id_theme)
             VALUES (:titre, :message, :auteur, :destinataire, :date_ouverture, :id_theme)'
        );
        $stmt->bindValue(':titre', $titre, PDO::PARAM_STR);
        $stmt->bindValue(':message', $message, PDO::PARAM_STR);
        $stmt->bindValue(':auteur', $auteur, PDO::PARAM_STR);
        $stmt->bindValue(':destinataire', $destinataire, PDO::PARAM_STR);
        $stmt->bindValue(':date_ouverture', $dateOuverture, PDO::PARAM_STR);
        $stmt->bindValue(':id_theme', $idTheme, PDO::PARAM_INT);
        $stmt->execute();
    }
}

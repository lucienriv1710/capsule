<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

class ThemeRepository
{
    private PDO $db;

    public function __construct()
    {

        $this->db = Database::getInstance()->getConnexion();
    }

    public function findAll(): array
    {
        $rows = $this->db->query('SELECT id_theme, nom_theme FROM theme ORDER BY id_theme')->fetchAll();

        return array_map(static fn (array $row) => hydrate(new Theme(), $row), $rows);
    }

    public function exists(int $idTheme): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM theme WHERE id_theme = :id_theme');
        $stmt->bindValue(':id_theme', $idTheme, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchColumn() !== false;
    }
}

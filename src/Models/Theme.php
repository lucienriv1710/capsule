<?php
declare(strict_types=1);

namespace App\Models;

class Theme
{
    private ?int $idTheme = null;
    private string $nomTheme = '';

    public function getIdTheme(): ?int
    {
        return $this->idTheme;
    }

    public function getNomTheme(): string
    {
        return $this->nomTheme;
    }

    public function setIdTheme(int|string $idTheme): void
    {
        $this->idTheme = (int) $idTheme;
    }

    public function setNomTheme(string $nomTheme): void
    {
        $this->nomTheme = $nomTheme;
    }
}

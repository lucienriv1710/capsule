<?php
declare(strict_types=1);

namespace App\Models;

class Capsule
{
    private ?int $idCapsule = null;
    private string $titre = '';
    private ?string $message = null;
    private string $auteur = '';
    private string $destinataire = '';
    private ?string $dateCreation = null;
    private ?string $dateOuverture = null;
    private ?int $idTheme = null;
    private string $nomTheme = '';
    private bool $ouverte = false;
    private int $joursRestants = 0;

    public function getIdCapsule(): ?int
    {
        return $this->idCapsule;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function getAuteur(): string
    {
        return $this->auteur;
    }

    public function getDestinataire(): string
    {
        return $this->destinataire;
    }

    public function getDateCreation(): ?string
    {
        return $this->dateCreation;
    }

    public function getDateOuverture(): ?string
    {
        return $this->dateOuverture;
    }

    public function getIdTheme(): ?int
    {
        return $this->idTheme;
    }

    public function getNomTheme(): string
    {
        return $this->nomTheme;
    }

    public function getClasseTheme(): string
    {
        return str_replace('é', 'e', strtolower($this->nomTheme));
    }

    public function isOuverte(): bool
    {
        return $this->ouverte;
    }

    public function getTempsRestant(): string
    {
        $jours = $this->joursRestants;

        if ($jours <= 1) {
            return 'demain';
        }
        if ($jours < 30) {
            return 'dans ' . $jours . ' jours';
        }
        if ($jours < 365) {
            return 'dans ' . (int) round($jours / 30) . ' mois';
        }

        $ans = (int) round($jours / 365);
        if ($ans > 1) {
            return 'dans ' . $ans . ' ans';
        }
        return 'dans 1 an';
    }

    public function setIdCapsule(int|string $idCapsule): void
    {
        $this->idCapsule = (int) $idCapsule;
    }

    public function setTitre(string $titre): void
    {
        $this->titre = $titre;
    }

    public function setMessage(?string $message): void
    {
        $this->message = $message;
    }

    public function setAuteur(string $auteur): void
    {
        $this->auteur = $auteur;
    }

    public function setDestinataire(string $destinataire): void
    {
        $this->destinataire = $destinataire;
    }

    public function setDateCreation(?string $dateCreation): void
    {
        $this->dateCreation = $dateCreation;
    }

    public function setDateOuverture(?string $dateOuverture): void
    {
        $this->dateOuverture = $dateOuverture;
    }

    public function setIdTheme(int|string $idTheme): void
    {
        $this->idTheme = (int) $idTheme;
    }

    public function setNomTheme(string $nomTheme): void
    {
        $this->nomTheme = $nomTheme;
    }

    public function setOuverte(int|string|bool|null $ouverte): void
    {
        $this->ouverte = (bool) $ouverte;
    }

    public function setJoursRestants(int|string $joursRestants): void
    {
        $this->joursRestants = (int) $joursRestants;
    }
}

<?php

namespace App\Entity;

use App\Repository\PlayerRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PlayerRepository::class)]
class Player
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 30)]
    private ?string $Pseudo = null;

    #[ORM\Column]
    private ?\DateTime $date_inscription = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTime $temps = null;

    #[ORM\Column(nullable: true)]
    private ?int $Score = null;

    #[ORM\ManyToOne(inversedBy: 'players')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Session $session = null;

    #[ORM\Column()]
    private ?int $themeProgress = null;

    #[ORM\Column()]
    private ?int $questionProgress = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $completedThemes = [];

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPseudo(): ?string
    {
        return $this->Pseudo;
    }

    public function setPseudo(string $Pseudo): static
    {
        $this->Pseudo = $Pseudo;

        return $this;
    }

    public function getDateInscription(): ?\DateTime
    {
        return $this->date_inscription;
    }

    public function setDateInscription(\DateTime $date_inscription): static
    {
        $this->date_inscription = $date_inscription;

        return $this;
    }

    public function getTemps(): ?\DateTime
    {
        return $this->temps;
    }

    public function addTemps(int $secondes): static
    {
        $temps = $this->temps ? clone $this->temps : new \DateTime('00:00:00');
        $temps->modify("+{$secondes} seconds");
        $this->temps = $temps;

        return $this;
    }

    public function setTemps(?\DateTime $temps): static
    {
        $this->temps = $temps;

        return $this;
    }

    public function getScore(): ?int
    {
        return $this->Score;
    }

    public function setScore(?int $Score): static
    {
        $this->Score = $Score;

        return $this;
    }

    public function addScore(?int $Score): static
    {
        $this->Score = $this->Score + $Score;

        return $this;
    }

    public function getSession(): ?Session
    {
        return $this->session;
    }

    public function setSession(?Session $session): static
    {
        $this->session = $session;

        return $this;
    }

    public function getThemeProgress(): ?int
    {
        return $this->themeProgress;
    }

    public function setThemeProgress(int $themeProgress): static
    {
        $this->themeProgress = $themeProgress;

        return $this;
    }

    public function getQuestionProgress(): ?int
    {
        return $this->questionProgress;
    }

    public function setQuestionProgress(int $questionProgress): static
    {
        $this->questionProgress = $questionProgress;

        return $this;
    }
    
    public function getCompletedThemes(): array
    {
        return $this->completedThemes ?? [];
    }

    public function addCompletedTheme(int $themeId): static
    {
        if (!in_array($themeId, $this->getCompletedThemes(), true)) {
            $this->completedThemes = [...$this->getCompletedThemes(), $themeId];
        }

        return $this;
    }
}

<?php

namespace App\Entity;

use App\Repository\AnswerRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AnswerRepository::class)]
#[ORM\Table(name: 'tbl_anwser')]
class Answer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $text = null;

    #[ORM\Column]
    private ?bool $isRight = null;

    #[ORM\ManyToOne(inversedBy: 'answers')]
    private ?Question $question = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'], nullable: false)]
    private ?SelectedAnswer $selectedAnswer = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    public function setText(string $text): static
    {
        $this->text = $text;

        return $this;
    }

    public function isRight(): ?bool
    {
        return $this->isRight;
    }

    public function setIsRight(bool $isRight): static
    {
        $this->isRight = $isRight;

        return $this;
    }

    public function getQuestion(): ?Question
    {
        return $this->question;
    }

    public function setQuestion(?Question $question): static
    {
        $this->question = $question;

        return $this;
    }

    public function getSelectedAnswer() : ?SelectedAnswer
    {
        return $this->selectedAnswer;
    }

    public function setSelectedAnswer(SelectedAnswer $selectedAnswer) : ? static
    {
        // set the owning side of the relation if necessary
        if ($selectedAnswer->getAnswer() !== $this) {
            $selectedAnswer->setAnswer($this);
        }

        $this->selectedAnswer = $selectedAnswer;

        return $this;
    }
}

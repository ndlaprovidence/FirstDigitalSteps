<?php

namespace App\Service;

use App\Entity\SelectedAnswer;
use App\Entity\Statistic;
use App\Entity\Answer;
use App\Repository\PlayerRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;

class Statistics
{
    public function __construct(
        private PlayerRepository $playerRepository,
        private EntityManagerInterface $entityManager,
        private HubInterface $hub,
    ) {}

    public function updateStat(SessionInterface $httpSession, Answer $answer): void
    {
        if ( !$answer ) {
            return ;
        }
        $temps = (int) $httpSession->get('start_question_at');
        $httpSession->remove('start_question_at');
        $tempsPlayer = $temps ? time() - $temps : null;

        $question = $answer->getQuestion();
        $statistic = $question->getStatistic();
        
        if (!$statistic) {
            $statistic = new Statistic();
            $question->setStatistic($statistic);
            $this->entityManager->persist($statistic);
        }

        $count = (int) $statistic->getQuestionAskedXTime();

        if ($tempsPlayer !== null) {
            $statistic->setTMoyen(($statistic->getTMoyen() * $count + $tempsPlayer) / ($count + 1));
            $statistic->setTMin($count === 0 ? $tempsPlayer : min($statistic->getTMin(), $tempsPlayer));
            $statistic->setTMax(max($statistic->getTMax(), $tempsPlayer));
        }
        $statistic->setQuestionAskedXTime($count + 1);
        
        $selectedAnswer = $answer->getSelectedAnswer();
        if (!$selectedAnswer) {
            $selectedAnswer = new SelectedAnswer();
            $answer->setSelectedAnswer($selectedAnswer);
            $this->entityManager->persist($statistic);
        }
        if ($selectedAnswer) {
            $selectedAnswer->setSelectedAnswerXTime($selectedAnswer->getSelectedAnswerXTime() + 1);
        }

        // tell to session owner
        $playerId = trim($httpSession->get('player_id'));

        $player = $playerId != "" ? $this->playerRepository->findOneBy(['id'=>$playerId]) : null;

        if ($player && $tempsPlayer !== null) {
            $player->addTemps($tempsPlayer);
        }
        
        $this->entityManager->flush();
        
        $sessionTarget = $player?->getSession();
        if ( $sessionTarget ) {
            $update = new Update(
                'session_'.$sessionTarget->getCode(),
                json_encode(["action"=>[
                    "type"=>"up",
                    "id"=>$playerId,
                    "Score"=>$player->getScore(),
                    "temps"=>$player->getTemps()->format('H:i:s'),
                    ]]),
            );
            $this->hub->publish($update);
        }
    }
}
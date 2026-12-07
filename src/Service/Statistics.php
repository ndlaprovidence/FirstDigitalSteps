<?php

namespace App\Service;

use App\Entity\Answer;
use App\Repository\PlayerRepository;
use App\Repository\SessionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;

class Statistics
{
    public function __construct(
        private SessionRepository $sessionRepository,
        private PlayerRepository $playerRepository,
        private EntityManagerInterface $entityManager,
        private HubInterface $hub,
    ) {}

    public function leave(SessionInterface $httpSession, Answer $answer): void
    {
        if ( !$answer ) {
            return ;
        }
        $question = $answer->getQuestion();
        $temps = (int) $httpSession->get('start_question_at');
        
        $tempsPlayer = $temps ? time() - $temps : 0;

        //Stat question
        $statistic = $question->getStatistic();
        
        // moyenne t
        $t_moyen = null;
        $statistic->setTMoyen();
        // minimum t
        $t_min = $statistic->getTMin() > $tempsPlayer ? $tempsPlayer : $statistic->getTMin();
        $statistic->setTMin($t_min);
        // maximum t
        $t_max = $statistic->getTMax() < $tempsPlayer ? $tempsPlayer : $statistic->getTMax();
        $statistic->setTMax($t_max);

        $statistic->setQuestionAskedXTime($statistic->getQuestionAskedXTime() + 1);

        //Stat réponse
        $selectedAnswer = $answer->getSelectedAnswer();
        $selectedAnswer->setSelectedAnswerXTime($selectedAnswer->getSelectedAnswerXTime() + 1);

        // tell to session owner
        $playerId = trim($httpSession->get('player_id'));

        $player = $playerId != "" ? $this->playerRepository->findOneBy(['id'=>$playerId]) : null;

        $player->addTemps($tempsPlayer);
        
        $sessionTarget = $player?->getSession();
        
        
        if ( $sessionTarget ) {
            $update = new Update(
                'session_'.$sessionTarget->getCode(),
                json_encode(["action"=>[
                    "type"=>"up",
                    "id"=>$playerId,
                    "Score"=>$player->getScore(),
                    "temps"=>$player->getTemps(),
                    ]]),
            );
            $this->hub->publish($update);
        }
        
        $this->entityManager->flush();
    }
}
<?php

namespace App\Service;

use App\Repository\PlayerRepository;
use App\Repository\SessionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;

class SessionLeaver
{
    public function __construct(
        private SessionRepository $sessionRepository,
        private PlayerRepository $playerRepository,
        private EntityManagerInterface $entityManager,
        private HubInterface $hub,
    ) {}

    public function leave(SessionInterface $httpSession): void
    {

        $sessionCode = trim($httpSession->get('session_code'));
        $playerId = trim($httpSession->get('player_id'));

        $player = $playerId != "" ? $this->playerRepository->findOneBy(['id'=>$playerId]) : null;
        $joined = $player?->getSession();

        if ( $joined ) {

            $joined->removePlayer($player);

            $this->entityManager->flush();

            $update = new Update(
                'session_'.$joined->getCode(),
                json_encode(["action"=>[
                    "type"=>"leave",
                    "id"=>$playerId
                    ]]),
            );
            $this->hub->publish($update);
        }

        $owned = $sessionCode !== '' ? $this->sessionRepository->findOneBy(['Code' => $sessionCode]) : null;

        if ( $owned ) {

            $owned->setJoinable(false);

            $this->entityManager->flush();

            $update = new Update('session_'.$sessionCode, 'refresh');
            $this->hub->publish($update);

        }

        $httpSession->set('session_code', '');
        $httpSession->set('player_id', '');
    }
}
<?php

namespace App\Controller;

use App\Entity\Player;
use App\Form\PlayerType;
use App\Repository\PlayerRepository;
use App\Repository\SessionRepository;
use App\Service\SessionLeaver;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/player')]
final class PlayerController extends AbstractController
{
    #[Route(name: 'app_player_index', methods: ['GET'])]
    public function index(PlayerRepository $playerRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        return $this->render('player/index.html.twig', [
            'players' => $playerRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_player_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, PlayerRepository $playerRepository, SessionRepository $sessionRepository, HubInterface $hub, SessionLeaver $leaver): Response
    {
        $codeSession = $request->query->get('sessionCode');

        if (!$sessionRepository->SessionIsJoinable($codeSession)){
            return $this->redirectToRoute('app_index', [], Response::HTTP_SEE_OTHER);
        }

        $sessionCode = trim($request->getSession()->get('session_code'));
        $playerId = trim($request->getSession()->get('player_id'));

        if ($sessionCode !== '' || $playerId != "") {
            
            $currentCode = $sessionCode !== '' ? $sessionCode : $playerRepository->find($playerId)?->getSession()?->getCode();

            if ($currentCode === $codeSession) {
                return $this->redirectToRoute('app_session_salon', [], Response::HTTP_SEE_OTHER);
            }
        }
    
        $player = new Player();
        $player->setSession($sessionRepository->getSession($codeSession));
        $player->setDateInscription(new \DateTime());
        $player->setScore(0);
        $player->setTemps(new \DateTime('00:00:00'));
        $player->setThemeProgress(0);
        $player->setQuestionProgress(0);
        $form = $this->createForm(PlayerType::class, $player);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $leaver->leave($request->getSession());

            $entityManager->persist($player);
            $entityManager->flush();

            $request->getSession()->set('player_id', $player->getId());
            
            $update = new Update(
                'session_'.$player->getSession()->getCode(),
                json_encode(["action"=>[
                    "type"=>"join",
                    "id"=>$player->getId(),
                    "pseudo"=>$player->getPseudo(),
                    ]]),
            );
            $hub->publish($update);

            return $this->redirectToRoute('app_session_salon', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('player/new.html.twig', [
            'player' => $player,
            'form' => $form,
            'sessionCode',$codeSession,
        ]);
    }

    #[Route('/{id}', name: 'app_player_show', methods: ['GET'])]
    public function show(Player $player): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        return $this->render('player/show.html.twig', [
            'player' => $player,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_player_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Player $player, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $form = $this->createForm(PlayerType::class, $player);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_player_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('player/edit.html.twig', [
            'player' => $player,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_player_delete', methods: ['POST'])]
    public function delete(Request $request, Player $player, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        if ($this->isCsrfTokenValid('delete'.$player->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($player);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_player_index', [], Response::HTTP_SEE_OTHER);
    }
}

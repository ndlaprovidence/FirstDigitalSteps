<?php

namespace App\Controller;

use App\Entity\Session;
use App\Form\SessionType;
use App\Repository\ThemeRepository;
use App\Repository\SessionRepository;
use App\Repository\PlayerRepository;
use App\Service\SessionLeaver;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/session')]
final class SessionController extends AbstractController
{
    #[Route(name: 'app_session_index', methods: ['GET'])]
    public function index(SessionRepository $sessionRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        return $this->render('session/index.html.twig', [
            'sessions' => $sessionRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_session_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, SessionLeaver $leaver): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $session = new Session();
        $session->setJoinable(true);
        $session->setStart(false);
        $session->setCreateAt(new \DateTimeImmutable());
        $form = $this->createForm(SessionType::class, $session);
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            $leaver->leave($request->getSession());

            $sessionCode = trim($request->getSession()->get('session_code'));
            if ($sessionCode === '') {
                $entityManager->persist($session);
                $entityManager->flush();

                $request->getSession()->set('session_code', $session->getCode());

                return $this->redirectToRoute('app_session_salon', [], Response::HTTP_SEE_OTHER);
            }
        }

        return $this->render('session/new.html.twig', [
            'session' => $session,
            'form' => $form,
        ]);
    }
    
    #[Route('/salon', name: 'app_session_salon', methods: ['GET'])]
    public function salon(Request $request, SessionRepository $sessionRepository, PlayerRepository $playerRepository, ThemeRepository $themeRepository): Response
    {
        $sessionCode = trim($request->getSession()->get('session_code'));
        $player_id = trim($request->getSession()->get('player_id'));
        
        if ( $sessionCode != "" && $sessionRepository->SessionExistByCode($sessionCode) ){

            $session = $sessionRepository->findOneBy(["Code"=>$sessionCode]);
            
            return $this->render('session/salon.html.twig', [
                'session' => $session,
                'role' => "owner"
            ]);
        } else if ( $player_id != "" && $playerRepository->PlayerExistById($player_id) ){
            $player = $playerRepository->findOneBy(["id"=>$player_id]);

            $session = $player->getSession();
            if ( $session->isStart() && !($playerRepository->completedThemeForPlayer($player_id) == $themeRepository->count()) ){
                return $this->redirectToRoute('app_theme_select', [], Response::HTTP_SEE_OTHER);
            } else {
                return $this->render('session/salon.html.twig', [
                    'session' => $session,
                    'role' => "player"
                ]);
            }
        }
        return $this->redirectToRoute('app_session_leave', [], Response::HTTP_SEE_OTHER);
    }
    
    #[Route('/salon/start', name: 'app_session_start', methods: ['POST'])]
    public function start(Request $request, SessionRepository $sessionRepository, EntityManagerInterface $entityManager, HubInterface $hub, SessionLeaver $leaver): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        if (!$this->isCsrfTokenValid('start_session', (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $sessionCode = trim($request->getSession()->get('session_code'));
        
        if ( $sessionRepository->SessionHavePlayer($sessionCode) ) {

            $session = $sessionRepository->getSession($sessionCode);

            $session->setJoinable(false);
            $session->setStart(true);

            $entityManager->flush();

            $update = new Update(
                'session_'.$sessionCode,
                json_encode(["action"=>[
                    "type"=>"start",
                    ]]),
            );
            $hub->publish($update);
            
        } else if ( !$sessionRepository->SessionExistByCode($sessionCode) ) {
            $leaver->leave($request->getSession());
            return $this->redirectToRoute('app_index', [], Response::HTTP_SEE_OTHER);
        }
        return $this->redirectToRoute('app_session_salon', [], Response::HTTP_SEE_OTHER);
    }
    
    #[Route('/salon/expulse', name: 'app_session_salon_expulse', methods: ['POST'])]
    public function expulse(Request $request, SessionRepository $sessionRepository, PlayerRepository $playerRepository, EntityManagerInterface $entityManager, HubInterface $hub): Response
    {
        if (!$this->isCsrfTokenValid('expulse', (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $sessionCode = trim($request->getSession()->get('session_code'));
        $playerId = $request->request->get('player_id');
        
        if ( $sessionCode != "" && $playerId != "" ){

            $session = $sessionRepository->findOneBy(["Code"=>$sessionCode]);

            $player = $playerRepository->findOneBy(["id"=>$playerId]);
            
            if ($session && $player && $session->getPlayers()->contains($player)) {
                $session->removePlayer($player);

                $entityManager->flush();

                $update = new Update(
                    'session_player_'.$playerId,
                    "refresh"
                );
                $hub->publish($update);

                $update = new Update(
                    'session_'.$sessionCode,
                    json_encode(["action"=>[
                        "type"=>"leave",
                        "id"=>$playerId
                        ]]),
                );
                $hub->publish($update);
            }
        }
        return $this->redirectToRoute('app_session_salon', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/salon/leave', name: 'app_session_leave', methods: ['GET', 'POST'])]
    public function leave(Request $request, SessionLeaver $leaver): Response
    {
        $leaver->leave($request->getSession());

        return $this->redirectToRoute('app_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{Code:session}', name: 'app_session_show', methods: ['GET'])]
    public function show(Session $session): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        return $this->render('session/show.html.twig', [
            'session' => $session,
        ]);
    }

    #[Route('/{Code:session}/edit', name: 'app_session_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Session $session, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $form = $this->createForm(SessionType::class, $session);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_session_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('session/edit.html.twig', [
            'session' => $session,
            'form' => $form,
        ]);
    }

    #[Route('/{Code:session}', name: 'app_session_delete', methods: ['POST'])]
    public function delete(Request $request, Session $session, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        if ($this->isCsrfTokenValid('delete'.$session->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($session);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_session_index', [], Response::HTTP_SEE_OTHER);
    }
}

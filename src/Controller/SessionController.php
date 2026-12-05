<?php

namespace App\Controller;

use App\Entity\Session;
use App\Form\SessionType;
use App\Repository\SessionRepository;
use App\Repository\PlayerRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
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
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $session = new Session();
        $form = $this->createForm(SessionType::class, $session);
        $form->handleRequest($request);

        if ($request->isMethod('GET')) {
            $sessionCode = trim($request->getSession()->get('session_code'));
            if ($sessionCode !== '') {
                return $this->redirectToRoute('app_session_show', ['Code'=>$sessionCode], Response::HTTP_SEE_OTHER);
            }
        } else if ($form->isSubmitted() && $form->isValid()) {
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
    public function salon(Request $request, SessionRepository $sessionRepository, PlayerRepository $playerRepository): Response
    {
        $sessionCode = trim($request->getSession()->get('session_code'));
        $player_id = trim($request->getSession()->get('player_id'));
        
        if ( $sessionCode != "" ){

            $session = $sessionRepository->findOneBy(["Code"=>$sessionCode]);
            
            return $this->render('session/salon.html.twig', [
                'session' => $session,
                'role' => "owner"
            ]);
        } else if ( $sessionCode != "" && $playerRepository->PlayerExistById($player_id) ){
            $player = $playerRepository->findOneBy(["id"=>$player_id]);

            $session = $player->getSession();
            
            return $this->render('session/salon.html.twig', [
                'session' => $session,
                'role' => "player"
            ]);
        } else {
            return $this->redirectToRoute('app_session_leave', [], Response::HTTP_SEE_OTHER);
        }
    }
    
    #[Route('/salon/start', name: 'app_session_start', methods: ['GET'])]
    public function start(Request $request): Response
    {
        $sessionCode = trim($request->getSession()->get('session_code'));
        
        if ( $sessionCode != "" ){
            return $this->redirectToRoute('app_session_salon', [], Response::HTTP_SEE_OTHER);
        } else {
            return $this->redirectToRoute('app_index', [], Response::HTTP_SEE_OTHER);
        }
    }
    
    #[Route('/salon/expulse', name: 'app_session_salon_expulse', methods: ['POST'])]
    public function expulse(Request $request, SessionRepository $sessionRepository, PlayerRepository $playerRepository, EntityManagerInterface $entityManager): Response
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
            }
        }
        return $this->redirectToRoute('app_session_salon', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/salon/leave', name: 'app_session_leave', methods: ['GET', 'POST'])]
    public function leave(Request $request): Response
    {
        $request->getSession()->set('session_code', '');
        $request->getSession()->set('player_id', '');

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

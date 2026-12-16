<?php

namespace App\Controller;

use App\Entity\Session;
use App\Form\SessionType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class IndexController extends AbstractController
{
    #[Route('/', name: 'app_index')]
    public function index(Request $request): Response
    {
        if ($this->isGranted('ROLE_ADMIN')) {
            
            $session = new Session();
            $session->setJoinable(true);
            $session->setStart(false);
            $session->setCreateAt(new \DateTimeImmutable());
            $form = $this->createForm(SessionType::class, $session);
            $form->handleRequest($request);

            return $this->render('index/index.html.twig', [
                'form' => $form,
            ]);
        }

        dump($request->getSession()->all());
        return $this->render('index/index.html.twig', []);
    }
}

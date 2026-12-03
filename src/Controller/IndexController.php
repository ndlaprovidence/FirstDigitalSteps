<?php

namespace App\Controller;

use App\Repository\ThemeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class IndexController extends AbstractController
{
    #[Route('/', name: 'app_index')]
    public function index(ThemeRepository $themeRepository, Request $request): Response
    {
        dump($request->getSession()->all());
        return $this->render('index/index.html.twig', [
            'themes' => $themeRepository->findBy([], ['id' => 'ASC']),
            'code_session'=>trim($request->getSession()->get('session_code'))
        ]);
    }
}

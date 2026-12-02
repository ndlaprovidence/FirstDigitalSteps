<?php

namespace App\Controller;

use App\Repository\ThemeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DiapoController extends AbstractController
{
    #[Route('/diapo', name: 'app_diapo')]
    public function index(ThemeRepository $themeRepository): Response
    {
        return $this->render('diapo/index.html.twig', [
            'themes' => $themeRepository->findBy([], ['id' => 'ASC']),
        ]);
    }
}

<?php

namespace App\Controller;

use App\Entity\Slide;
use App\Entity\Theme;
use App\Repository\ThemeRepository;
use App\Repository\PlayerRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/diapo')]
final class StartController extends AbstractController
{
    #[Route('/start', name: 'app_diapo_start', methods: ['GET'])]
    public function start(ThemeRepository $themeRepository): Response
    {
        $theme = $themeRepository->findOneById(1);

        if ($theme === null) {
            throw $this->createNotFoundException('Aucun thème disponible.');
        }

        return $this->redirectToRoute('app_diapo_next', [
            'id' => $theme->getId(),
            'index' => 0,
        ]);
    }

    #[Route('/next/{id}/{index}', name: 'app_diapo_next', defaults: ['index' => 1], requirements: ['index' => '\\d+'], methods: ['GET'])]
    public function next(Request $request, Theme $theme, PlayerRepository $playerRepository, int $index = 1): Response
    {
        $playerId = trim($request->getSession()->get('player_id'));

        $sessionStart = $playerRepository->PlayerExistById($playerId) != "" ? $playerRepository->getPlayerSession($playerId)->isStart() : false ;

        $slideShow = $theme->getSlideShows()->first();
        $slides = $slideShow === false ? [] : $slideShow->getSlides()->toArray();
        usort($slides, static fn (Slide $left, Slide $right): int => $left->getPosition() <=> $right->getPosition());
        $slideCount = count($slides);

        if ($slideCount === 0) {
            return $this->render('diapo/start.html.twig', [
                'theme' => $theme,
                'slide' => null,
                'inStartedSession' => $sessionStart
            ]);
        }

        $slideIndex = $index;

        return $this->render('diapo/start.html.twig', [
            'theme' => $theme,
            'slide' => $slides[ $slideIndex - 1 ],
            'slideIndex' => $slideIndex,
            'previousIndex' => $slideIndex === 0 ? null :  $slideIndex - 1,
            'nextIndex' => $slideIndex === $slideCount ? null : $slideIndex + 1,
            'inStartedSession' => $sessionStart
        ]);
    }
}

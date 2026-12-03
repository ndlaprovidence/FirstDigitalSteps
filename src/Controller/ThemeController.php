<?php

namespace App\Controller;

use App\Entity\Slide;
use App\Entity\Theme;
use App\Form\ThemeType;
use App\Repository\ThemeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/theme')]
final class ThemeController extends AbstractController
{
    #[Route('/start', name: 'app_theme_start', methods: ['GET'])]
    public function start(ThemeRepository $themeRepository): Response
    {
        $theme = $themeRepository->findOneById(1);

        if ($theme === null) {
            throw $this->createNotFoundException('Aucun thème disponible.');
        }

        return $this->redirectToRoute('app_theme_next', [
            'id' => $theme->getId(),
            'index' => 0,
        ]);
    }

    #[Route('/next/{id}/{index}', name: 'app_theme_next', defaults: ['index' => 0], requirements: ['index' => '\\d+'], methods: ['GET'])]
    public function next(Theme $theme, int $index = 0): Response
    {
        $slideShow = $theme->getSlideShows()->first();
        $slides = $slideShow === false ? [] : $slideShow->getSlides()->toArray();
        usort($slides, static fn (Slide $left, Slide $right): int => $left->getPosition() <=> $right->getPosition());
        $slideCount = count($slides);

        if ($slideCount === 0) {
            return $this->render('theme/start.html.twig', [
                'theme' => $theme,
                'slide' => null,
            ]);
        }

        $slideIndex = $index % $slideCount;

        return $this->render('theme/start.html.twig', [
            'theme' => $theme,
            'slide' => $slides[$slideIndex],
            'slideIndex' => $slideIndex,
            'previousIndex' => ($slideIndex - 1 + $slideCount) % $slideCount,
            'nextIndex' => ($slideIndex + 1) % $slideCount,
        ]);
    }

    #[Route(name: 'app_theme_index', methods: ['GET'])]
    public function index(ThemeRepository $themeRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        return $this->render('theme/index.html.twig', [
            'themes' => $themeRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_theme_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $theme = new Theme();
        $form = $this->createForm(ThemeType::class, $theme);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($theme);
            $entityManager->flush();

            return $this->redirectToRoute('app_theme_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('theme/new.html.twig', [
            'theme' => $theme,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_theme_show', methods: ['GET'])]
    public function show(Theme $theme): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        return $this->render('theme/show.html.twig', [
            'theme' => $theme,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_theme_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Theme $theme, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $form = $this->createForm(ThemeType::class, $theme);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_theme_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('theme/edit.html.twig', [
            'theme' => $theme,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_theme_delete', methods: ['POST'])]
    public function delete(Request $request, Theme $theme, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        if ($this->isCsrfTokenValid('delete'.$theme->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($theme);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_theme_index', [], Response::HTTP_SEE_OTHER);
    }
}

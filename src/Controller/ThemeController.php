<?php

namespace App\Controller;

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

        return $this->render('theme/start.html.twig', [
            'theme' => $theme,
        ]);
    }

    #[Route('/next/{id}/{index}', name: 'app_theme_next', defaults: ['index' => 0], requirements: ['index' => '\\d+'], methods: ['GET'])]
    public function next(Theme $theme, int $index = 0): Response
    {
        $themeId = $theme->getId();
        $slides = [
            'slide1' => ['image' => $themeId.'_slide_01.jpg', 'content' => 'Slide 1 content'],
            'slide2' => ['image' => $themeId.'_slide_02.jpg', 'content' => 'Slide 2 content'],
        ];
        $slides = array_values($slides);
        $slideCount = count($slides);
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

        return $this->render('theme/index.html.twig', [
            'themes' => $themeRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_theme_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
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
        return $this->render('theme/show.html.twig', [
            'theme' => $theme,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_theme_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Theme $theme, EntityManagerInterface $entityManager): Response
    {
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
        if ($this->isCsrfTokenValid('delete'.$theme->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($theme);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_theme_index', [], Response::HTTP_SEE_OTHER);
    }
}

<?php

namespace App\Controller;

use App\Entity\Credit;
use App\Entity\Image;
use App\Entity\Slide;
use App\Form\SlideType;
use App\Repository\SlideRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/slide')]
final class SlideController extends AbstractController
{
    #[Route(name: 'app_slide_index', methods: ['GET'])]
    public function index(SlideRepository $slideRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        return $this->render('slide/index.html.twig', [
            'slides' => $slideRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_slide_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, KernelInterface $kernel): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $slide = new Slide();
        $form = $this->createForm(SlideType::class, $slide);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid() && $this->persistUploadedImages($form, $slide, $entityManager, $kernel)) {
            $entityManager->persist($slide);
            $entityManager->flush();

            return $this->redirectToRoute('app_slide_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('slide/new.html.twig', [
            'slide' => $slide,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_slide_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Slide $slide): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        return $this->render('slide/show.html.twig', [
            'slide' => $slide,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_slide_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Slide $slide, EntityManagerInterface $entityManager, KernelInterface $kernel): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $form = $this->createForm(SlideType::class, $slide);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid() && $this->persistUploadedImages($form, $slide, $entityManager, $kernel)) {
            $entityManager->flush();

            return $this->redirectToRoute('app_slide_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('slide/edit.html.twig', [
            'slide' => $slide,
            'form' => $form,
        ]);
    }

    private function persistUploadedImages(FormInterface $form, Slide $slide, EntityManagerInterface $entityManager, KernelInterface $kernel): bool
    {
        $files = $form->get('imageFiles')->getData() ?? [];
        if ($files === []) {
            return true;
        }

        $author = trim((string) $form->get('creditAuthor')->getData());
        if ($author === '') {
            $form->get('creditAuthor')->addError(new FormError('Indiquez l’auteur des images envoyées.'));

            return false;
        }

        $source = trim((string) $form->get('creditSource')->getData());
        $credit = (new Credit())
            ->setAuteur($author)
            ->setLienSource($source === '' ? null : $source);
        $entityManager->persist($credit);

        $uploadDirectory = $kernel->getProjectDir().'/public/uploads/slides';
        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
            throw new \RuntimeException('Impossible de créer le dossier de téléversement des images.');
        }

        foreach ($files as $file) {
            if (!$file instanceof UploadedFile) {
                continue;
            }

            $filename = bin2hex(random_bytes(16)).'.'.($file->guessExtension() ?? 'img');
            $file->move($uploadDirectory, $filename);

            $image = (new Image())
                ->setPath($filename)
                ->setCredit($credit);
            $slide->addImage($image);
            $entityManager->persist($image);
        }

        return true;
    }

    #[Route('/{id}', name: 'app_slide_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Request $request, Slide $slide, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        if ($this->isCsrfTokenValid('delete'.$slide->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($slide);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_slide_index', [], Response::HTTP_SEE_OTHER);
    }
}

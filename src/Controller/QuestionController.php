<?php

namespace App\Controller;

use App\Entity\Question;
use App\Entity\Theme;
use App\Form\QuestionType;
use App\Repository\QuestionRepository;
use App\Repository\PlayerRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/question')]
final class QuestionController extends AbstractController
{
    #[Route('/next/{id}/{index}', name: 'app_question_next', requirements: ['id' => '\d+','index' => '\d+'], methods: ['GET','POST'])]
    public function next(Request $request, PlayerRepository $playerRepository,Theme $theme, int $index = 1): Response
    {
        $playerId = trim($request->getSession()->get('player_id'));

        $sessionStart = $playerRepository->PlayerExistById($playerId) != "" ? $playerRepository->getPlayerSession($playerId)->isStart() : false ;
        if ( !$sessionStart ){
            return $this->redirectToRoute('app_diapo_next', [
                'id' => $theme->getId(),
                'index' => 0,
            ]);
        }

        $questions = $theme->getQuestions();
        $question = $questions === false ? [] : $questions->toArray();
        $questionCount = count($question);

        if ($questionCount === 0) {
            return $this->render('question/start.html.twig', [
                'theme' => $theme,
                'question' => null,
            ]);
        }
        
        $questionIndex = $index;

        if ($request->isMethod('POST')) {

            dump("answer");
            $selectAnswer = $request->request->get('selected_answer');
            $explication = $questions[ $questionIndex - 1 ]->getExplication();

            return $this->render('question/start.html.twig', [
                'theme' => $theme,
                'question' => $questions[ $questionIndex -1 ],
                'questionCount' => $questionCount,
                'questionIndex' => $index,
                'select_answer' => $selectAnswer,
                'explication' => $explication,
            ]);
        }

        dump($request->getMethod());

        return $this->render('question/start.html.twig', [
            'theme' => $theme,
            'question' => $questions[ $questionIndex -1 ],
            'questionCount' => $questionCount,
            'questionIndex' => $questionIndex,
        ]);
    }

    #[Route(name: 'app_question_index', methods: ['GET'])]
    public function index(QuestionRepository $questionRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        return $this->render('question/index.html.twig', [
            'questions' => $questionRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_question_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $question = new Question();
        $form = $this->createForm(QuestionType::class, $question);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($question);
            $entityManager->flush();

            return $this->redirectToRoute('app_question_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('question/new.html.twig', [
            'question' => $question,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_question_show', methods: ['GET'])]
    public function show(Question $question): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        return $this->render('question/show.html.twig', [
            'question' => $question,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_question_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Question $question, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $form = $this->createForm(QuestionType::class, $question);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_question_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('question/edit.html.twig', [
            'question' => $question,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_question_delete', methods: ['POST'])]
    public function delete(Request $request, Question $question, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        if ($this->isCsrfTokenValid('delete'.$question->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($question);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_question_index', [], Response::HTTP_SEE_OTHER);
    }
}

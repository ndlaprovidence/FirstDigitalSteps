<?php

namespace App\DataFixtures;

use App\Entity\Answer;
use App\Entity\Theme;
use App\Entity\Question;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AnswerFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [QuestionFixtures::class];
    }

    public function load(ObjectManager $manager): void
    {
        $answers = [
            [
                'text' => 'Comment ce connecter au domaine ?',
                'IsRight' => true,
                'question' => 'question_1',
            ],
        ];

        foreach ($answers as $answerData) {
            /** @var Question $question */
            $question = $this->getReference($answerData['question'], Question::class);
            $answer = (new Answer())
                ->setText($answerData['text'])
                ->setIsRight($answerData['IsRight'])
                ->setQuestion($question);

            $manager->persist($answer);
        }

        $manager->flush();
    }
}

<?php

namespace App\DataFixtures;

use App\Entity\Question;
use App\Entity\Theme;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class QuestionFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [ThemeFixtures::class];
    }

    public function load(ObjectManager $manager): void
    {
        $questions = [
            [
                'text' => 'Comment ce connecter au domaine ?',
                'explication' => 'Pour se connecter au domaine, il faut utiliser les identifiants fournis par l\'administrateur du réseau. Assurez-vous d\'être connecté à l\'ordinateur du lycée et entrez votre nom d\'utilisateur et mot de passe lorsque vous y êtes invité.',
                'theme' => 'Utilisation_des_ordinateurs_du_lycée',
                'reference' => 'question_1',
            ],
        ];

        foreach ($questions as $questionData) {
            /** @var Theme $theme */
            $theme = $this->getReference($questionData['theme'], Theme::class);
            $question = (new Question())
                ->setText($questionData['text'])
                ->setExplication($questionData['explication'])
                ->setTheme($theme);
                $this->addReference($questionData['reference'], $question);

            $manager->persist($question);
        }

        $manager->flush();
    }
}

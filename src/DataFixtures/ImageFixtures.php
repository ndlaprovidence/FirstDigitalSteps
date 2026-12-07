<?php

namespace App\DataFixtures;

use App\Entity\Credit;
use App\Entity\Image;
use App\Entity\Question;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ImageFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [QuestionFixtures::class];
    }

    public function load(ObjectManager $manager): void
    {
        $images = [
            [
                'path' => '2018_steve_dorian_Intiation_SI.pptx.jpg',
                'question' => 'question_1',
                'reference' => 'image_1',
            ],
            [
                'path' => '2018_steve_dorian_Intiation_SI.pptx(2).jpg',
                'question' => 'question_2',
                'reference' => 'image_2',
            ],
            [
                'path' => '2017_Initiation_outil_informatique.pptx.jpg',
                'question' => 'question_3',
                'reference' => 'image_3',
            ],
            [
                'path' => '2018_steve_dorian_Intiation_SI.pptx(1).jpg',
                'question' => 'question_4',
                'reference' => 'image_4',
            ],
        ];

        foreach ($images as $imageData) {
            $question = $this->getReference($imageData['question'], Question::class);
            $credit = (new Credit())
                ->setAuteur('Fixture')
                ->setLienSource(null);
            $manager->persist($credit);

            $image = (new Image())
                ->setPath($imageData['path'])
                ->setCredit($credit);
            $image->addQuestion($question);
            $this->addReference($imageData['reference'], $image);

            $manager->persist($image);
        }

        $manager->flush();
    }
}

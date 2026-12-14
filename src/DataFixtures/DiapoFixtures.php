<?php

namespace App\DataFixtures;

use App\Entity\Slide;
use App\Entity\SlideShow;
use App\Entity\Image;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class DiapoFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [ImageFixtures::class, DiaporamaFixtures::class];
    }

    public function load(ObjectManager $manager): void
    {
        $diapos = [
            [
                'title' => 'Utilisation_des_ordinateurs_du_lycée_slide_1',
                'position' => 1,
                'image' => 'image_1',
                'diaporama' => 'diaporama_1',
            ],
            [
                'title' => 'Utilisation_des_ordinateurs_du_lycée_slide_2',
                'position' => 2,
                'image' => 'image_2',
                'diaporama' => 'diaporama_1',
            ],
            [
                'title' => 'Utilisation_des_ordinateurs_du_lycée_slide_3',
                'position' => 3,
                'image' => 'image_3',
                'diaporama' => 'diaporama_1',
            ],
            [
                'title' => 'Matériel_informatique_slide_1',
                'position' => 1,
                'image' => 'image_4',
                'diaporama' => 'diaporama_2',
            ],
            [
                'title' => 'Interdiction',
                'position' => 1,
                'image' => 'image_5',
                'diaporama' => 'diaporama_3',
            ],
            [
                'title' => 'Sécurité_informatique',
                'position' => 1,
                'image' => 'image_6',
                'diaporama' => 'diaporama_4',
            ],
        ];

        foreach ($diapos as $diapoData) {
            /** @var SlideShow $diaporama */
            $diaporama = $this->getReference($diapoData['diaporama'], SlideShow::class);
            $slide = (new Slide())
                ->setTitle($diapoData['title'])
                ->setPosition($diapoData['position'])
                ->addImage($this->getReference($diapoData['image'], Image::class))
                ->setSlideShow($diaporama);

            $manager->persist($slide);
        }

        $manager->flush();
    }
}

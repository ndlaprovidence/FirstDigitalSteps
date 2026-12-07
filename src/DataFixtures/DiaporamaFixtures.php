<?php

namespace App\DataFixtures;

use App\Entity\SlideShow;
use App\Entity\Credit;
use App\Entity\Image;
use App\Entity\Theme;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class DiaporamaFixtures extends Fixture implements DependentFixtureInterface
{
    public function getDependencies(): array
    {
        return [ImageFixtures::class, ThemeFixtures::class];
    }

    public function load(ObjectManager $manager): void
    {
        $diaporamas = [
            [
                'title' => 'Utilisation des ordinateurs du lycée',
                'theme' => 'Utilisation_des_ordinateurs_du_lycée',
                'reference' => 'diaporama_1',
            ],
            [
                'title' => 'Matériel informatique',
                'theme' => 'Matériel_informatique',
                'reference' => 'diaporama_2',
            ],
            [
                'title' => 'Interdiction',
                'theme' => 'Interdiction',
                'reference' => 'diaporama_3',
            ],
            [
                'title' => 'Sécurité informatique',
                'theme' => 'Sécurité_informatique',
                'reference' => 'diaporama_4',
            ],
        ];

        foreach ($diaporamas as $diaporamaData) {
            /** @var Theme $theme */
            $theme = $this->getReference($diaporamaData['theme'], Theme::class);
            $diaporama = (new SlideShow())
                ->setTitle($diaporamaData['title'])
                ->setTheme($theme);
            $this->addReference($diaporamaData['reference'], $diaporama);

            $manager->persist($diaporama);
        }

        $manager->flush();
    }
}

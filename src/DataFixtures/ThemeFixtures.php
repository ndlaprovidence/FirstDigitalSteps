<?php

namespace App\DataFixtures;

use App\Entity\Theme;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ThemeFixtures extends Fixture
{
    private $userPasswordHasher;


    public function load(ObjectManager $manager): void
    {
        // theme 'theme1'
        $theme1 = new Theme();
        $theme1->setTitle("Utilisation des ordinateurs du lycée");
        $manager->persist($theme1);
        $this->addReference('Utilisation_des_ordinateurs_du_lycée', $theme1);

        // theme 'theme2'
        $theme2 = new Theme();
        $theme2->setTitle("Matériel informatique");
        $manager->persist($theme2);
        $this->addReference('Matériel_informatique', $theme2);

        $manager->flush();

        // theme 'theme3'
        $theme3 = new Theme();
        $theme3->setTitle("Interdiction");
        $manager->persist($theme3);
        $this->addReference('Interdiction', $theme3);

        $manager->flush();

        // theme 'theme4'
        $theme4 = new Theme();
        $theme4->setTitle("Sécurité informatique");
        $manager->persist($theme4);
        $this->addReference('Sécurité_informatique', $theme4);

        $manager->flush();

        $manager->flush();
    }
}
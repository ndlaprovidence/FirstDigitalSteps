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
        $theme1->setTitle("Utilisation des ordinateurs du lycée")
                ->setDescription("Savoir se connecter  au domaine, changer son mot de passe, utiliser un coffre fort de mots de passe, toujours se déconnecter, les différents dossiers partagés du lycée, ...");
        $manager->persist($theme1);
        $this->addReference('Utilisation_des_ordinateurs_du_lycée', $theme1);

        // theme 'theme2'
        $theme2 = new Theme();
        $theme2->setTitle("Matériel informatique")
                ->setDescription("Comment informer d'une panne, consignes d'utilisation du matériel (le respect, na pas manger ou boire à proximité, la remise en place apèrs utilisation, na pas connecter un ordinateur personnel sur une prise réseau du lycée, ...), ...");
        $manager->persist($theme2);
        $this->addReference('Matériel_informatique', $theme2);

        $manager->flush();

        // theme 'theme3'
        $theme3 = new Theme();
        $theme3->setTitle("Interdiction")
                ->setDescription("Les sites interdits, les actions interdites (téléchargement, piratage), les protections miose en place au lycée, la surveillance du lycée, ...");
        $manager->persist($theme3);
        $this->addReference('Interdiction', $theme3);

        $manager->flush();

        // theme 'theme4'
        $theme4 = new Theme();
        $theme4->setTitle("Conseil de Sécurité")
                ->setDescription("Les différents types d'espaces de stockage, les espaces de stockage conseillés/déconseillés, comment sauvegarder ses fichiers, ...");
        $manager->persist($theme4);
        $this->addReference('Sécurité_informatique', $theme4);

        $manager->flush();

        $manager->flush();
    }
}
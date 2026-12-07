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
            // ---------- Première partie ----------
            [
                'text' => "Comment se connecter au domaine ?",
                'explication' => "Pour se connecter au domaine, il faut utiliser les identifiants fournis par l'administrateur du réseau : l'identifiant ET le mot de passe. Entrez-les lorsque la session vous le demande.",
                'theme' => 'Utilisation_des_ordinateurs_du_lycée',
                'reference' => 'question_1',
            ],
            [
                'text' => "Comment changer son mot de passe ?",
                'explication' => "Une fois connecté, on utilise Ctrl + Alt + Suppr puis « Modifier un mot de passe ». On le change soi-même : personne d'autre ne doit le connaître.",
                'theme' => 'Utilisation_des_ordinateurs_du_lycée',
                'reference' => 'question_2',
            ],
            [
                'text' => "Qu'est-ce qu'un bon mot de passe ?",
                'explication' => "Un bon mot de passe est long, mélange lettres, nombres et caractères spéciaux au hasard, ne contient aucune information personnelle et est différent pour chaque site.",
                'theme' => 'Utilisation_des_ordinateurs_du_lycée',
                'reference' => 'question_3',
            ],
            [
                'text' => "Comment ne pas oublier son mot de passe ?",
                'explication' => "Avec de nombreux mots de passe différents, on ne peut pas tous les retenir. Un gestionnaire (coffre-fort) de mots de passe les garde chiffrés : il suffit de retenir un seul mot de passe principal.",
                'theme' => 'Utilisation_des_ordinateurs_du_lycée',
                'reference' => 'question_4',
            ],
            [
                'text' => "Où stocker mes documents ?",
                'explication' => "Le dossier élève du réseau est sauvegardé par le lycée. Une clé USB peut se perdre ou être infectée, un papier peut se perdre, et un cloud non maîtrisé ne garantit pas la confidentialité de vos documents.",
                'theme' => 'Sécurité_informatique',
                'reference' => 'question_5',
            ],

            // ---------- Deuxième partie ----------
            [
                'text' => "Quels types de site puis-je visiter en tant qu'élève ?",
                'explication' => "Au lycée, la navigation est réservée au travail scolaire : on consulte de la documentation. Les sites de jeux, de propagande ou sans lien avec les cours sont interdits.",
                'theme' => 'Interdiction',
                'reference' => 'question_6',
            ],
            [
                'text' => "Que faire quand on quitte son poste ?",
                'explication' => "Il faut toujours se déconnecter de sa session : quelqu'un pourrait sinon utiliser votre compte, lire vos fichiers ou agir en votre nom.",
                'theme' => 'Utilisation_des_ordinateurs_du_lycée',
                'reference' => 'question_7',
            ],
            [
                'text' => "Je reçois un email suspect, qu'est-ce que je fais ?",
                'explication' => "On n'ouvre ni les liens ni les pièces jointes. On vérifie l'adresse de l'expéditeur, puis on signale le message à un professeur ou à l'administrateur.",
                'theme' => 'Sécurité_informatique',
                'reference' => 'question_8',
            ],
            [
                'text' => "Mon système d'exploitation n'est pas à jour mais je n'ai pas la place nécessaire sur le PC pour le faire, que dois-je faire ?",
                'explication' => "On ne supprime jamais les fichiers des autres et on ne vide pas le disque au hasard. On prévient un professeur ou on ouvre un ticket pour que le service informatique libère de la place.",
                'theme' => 'Sécurité_informatique',
                'reference' => 'question_9',
            ],
            [
                'text' => "Pourquoi utiliser un mot de passe différent à chaque fois ?",
                'explication' => "Si un site est piraté, les pirates testent le même mot de passe sur les autres services. Un mot de passe différent par site limite les dégâts à un seul compte.",
                'theme' => 'Sécurité_informatique',
                'reference' => 'question_10',
            ],
            [
                'text' => "Qu'est-ce que le phishing ?",
                'explication' => "Le phishing (hameçonnage) consiste à se faire passer pour un service de confiance afin de voler des identifiants. Le mot ressemble à « fishing » (pêche), mais ce n'est pas de la pêche !",
                'theme' => 'Sécurité_informatique',
                'reference' => 'question_11',
            ],
            [
                'text' => "Mon ami a l'A2F sur son compte Fortnite. J'hésite à l'activer car il met toujours 5 minutes à se connecter pour jouer et j'ai la flemme. Que dois-je faire ?",
                'explication' => "L'authentification à deux facteurs (A2F) ajoute une seconde preuve d'identité. Elle ne prend que quelques secondes et empêche le vol du compte, même si le mot de passe est découvert.",
                'theme' => 'Sécurité_informatique',
                'reference' => 'question_12',
            ],
            [
                'text' => "J'ai trouvé une clé USB par terre. Pour retrouver son propriétaire, je dois…",
                'explication' => "Une clé inconnue peut contenir un virus qui s'installe dès qu'on la branche. On ne la branche sur aucun ordinateur et on la remet à un adulte responsable.",
                'theme' => 'Sécurité_informatique',
                'reference' => 'question_13',
            ],

            // ---------- Troisième partie ----------
            [
                'text' => "Qu'est-ce qui est interdit de faire sur internet au lycée ?",
                'explication' => "Les sites de téléchargement illégal, de jeux d'argent, de contenus violents ou choquants sont interdits. La navigation sert uniquement au travail scolaire.",
                'theme' => 'Interdiction',
                'reference' => 'question_14',
            ],
            [
                'text' => "Un site propose de télécharger gratuitement un film récent. Puis-je le faire depuis un ordinateur du lycée ?",
                'explication' => "Télécharger une œuvre protégée sans l'accord de ses auteurs est illégal, même si c'est gratuit. En plus, ces sites contiennent souvent des virus.",
                'theme' => 'Interdiction',
                'reference' => 'question_15',
            ],
            [
                'text' => "Un camarade me propose de deviner le mot de passe d'un autre élève pour lire ses fichiers. Que dois-je faire ?",
                'explication' => "Entrer dans le compte de quelqu'un sans son accord est un délit (accès frauduleux). Il faut refuser et prévenir un professeur.",
                'theme' => 'Interdiction',
                'reference' => 'question_16',
            ],
            [
                'text' => "Un site est bloqué par le filtrage du lycée. Que dois-je faire ?",
                'explication' => "Le filtrage (Squid) protège les élèves et le réseau. Le contourner est interdit. Si le site est utile pour un cours, demandez au professeur d'en faire la demande.",
                'theme' => 'Interdiction',
                'reference' => 'question_17',
            ],
            [
                'text' => "Mes activités sur les ordinateurs du lycée sont-elles surveillées ?",
                'explication' => "Oui : les connexions et les sites visités sont enregistrés. Cela permet de retrouver l'auteur d'un problème et de protéger tout le monde.",
                'theme' => 'Interdiction',
                'reference' => 'question_18',
            ],
            [
                'text' => "En faisant une recherche, je tombe sur une vidéo violente. Que dois-je faire ?",
                'explication' => "On ferme immédiatement la page, on ne la partage pas et on prévient un professeur. Ce n'est pas votre faute, mais il faut le signaler.",
                'theme' => 'Interdiction',
                'reference' => 'question_19',
            ],
            [
                'text' => "Un camarade me donne son identifiant et son mot de passe pour que je me connecte à sa place. Puis-je le faire ?",
                'explication' => "Les identifiants sont strictement personnels. Tout ce qui est fait avec un compte est enregistré au nom de son propriétaire, qui en est responsable.",
                'theme' => 'Interdiction',
                'reference' => 'question_20',
            ],

            // ---------- Quatrième partie ----------
            [
                'text' => "Que faut-il faire quand on quitte son poste de travail pour un court instant ?",
                'explication' => "On verrouille sa session avec les touches Windows + L. Personne ne peut alors utiliser votre compte, et vous retrouvez votre travail en revenant.",
                'theme' => 'Matériel_informatique',
                'reference' => 'question_21',
            ],
            [
                'text' => "S'il y a un problème avec le matériel, où envoyer l'information ?",
                'explication' => "Une panne se signale par un ticket GLPI, pour que le service informatique la traite. Prévenir le professeur est utile, mais le ticket garde une trace de la panne.",
                'theme' => 'Matériel_informatique',
                'reference' => 'question_22',
            ],
            [
                'text' => "Puis-je débrancher et rebrancher autant que je veux ?",
                'explication' => "Non : les branchements répétés usent les prises et peuvent endommager le matériel. Si quelque chose ne fonctionne pas, on signale le problème.",
                'theme' => 'Matériel_informatique',
                'reference' => 'question_23',
            ],
            [
                'text' => "J'ai très soif et personne n'est dans la salle, puis-je boire ?",
                'explication' => "Il est interdit de boire et de manger dans les salles informatiques, même seul : un liquide renversé peut détruire un ordinateur. On boit à l'extérieur de la salle.",
                'theme' => 'Matériel_informatique',
                'reference' => 'question_24',
            ],
            [
                'text' => "Ma touche espace ne marche pas très bien sur mon clavier, que faire ?",
                'explication' => "On ne force pas et on ne répare pas soi-même. On signale la panne via GLPI et on change de clavier en attendant.",
                'theme' => 'Matériel_informatique',
                'reference' => 'question_25',
            ],
            [
                'text' => "Je n'ai plus de batterie sur mon téléphone et la prise de mon chargeur est cassée, que faire ?",
                'explication' => "Un chargeur abîmé est dangereux (court-circuit, risque d'incendie). On ne l'utilise pas et on prévient un professeur.",
                'theme' => 'Matériel_informatique',
                'reference' => 'question_26',
            ],
            [
                'text' => "Mon PC n'a plus internet, que faire ?",
                'explication' => "On demande de l'aide à un professeur, qui pourra faire un ticket GLPI. Brancher et débrancher les câbles ou attendre sans rien dire ne résout rien.",
                'theme' => 'Matériel_informatique',
                'reference' => 'question_27',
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

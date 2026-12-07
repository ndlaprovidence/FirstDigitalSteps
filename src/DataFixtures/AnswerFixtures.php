<?php

namespace App\DataFixtures;

use App\Entity\Answer;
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
            // ---------- Première partie ----------
            // Q1 : se connecter au domaine
            ['text' => "Appuyer sur Entrée", 'IsRight' => false, 'question' => 'question_1'],
            ['text' => "Rien, on se connecte tout seul", 'IsRight' => false, 'question' => 'question_1'],
            ['text' => "Mettre son identifiant et son mot de passe", 'IsRight' => true, 'question' => 'question_1'],
            ['text' => "Mettre son mot de passe", 'IsRight' => false, 'question' => 'question_1'],

            // Q2 : changer son mot de passe
            ['text' => "Envoyer un ticket sur GLPI pour demander le changement de celui-ci", 'IsRight' => false, 'question' => 'question_2'],
            ['text' => "Supprimer le system32", 'IsRight' => false, 'question' => 'question_2'],
            ['text' => "Faire Ctrl + Alt + Suppr afin de le changer moi-même", 'IsRight' => true, 'question' => 'question_2'],
            ['text' => "Modifier son certificat de naissance", 'IsRight' => false, 'question' => 'question_2'],

            // Q3 : un bon mot de passe
            ['text' => "Des lettres, des nombres et des caractères spéciaux au hasard, un mot de passe différent pour chaque site", 'IsRight' => true, 'question' => 'question_3'],
            ['text' => "Mettre des informations personnelles, toujours le même mot de passe", 'IsRight' => false, 'question' => 'question_3'],
            ['text' => "Une phrase simple, un mot de passe différent pour chaque site", 'IsRight' => false, 'question' => 'question_3'],
            ['text' => "Du grec ancien, toujours le même mot de passe", 'IsRight' => false, 'question' => 'question_3'],

            // Q4 : ne pas oublier son mot de passe
            ['text' => "Le noter sur une feuille de papier", 'IsRight' => false, 'question' => 'question_4'],
            ['text' => "Le connaître par cœur", 'IsRight' => false, 'question' => 'question_4'],
            ['text' => "L'enregistrer dans un répertoire à mot de passe en ligne", 'IsRight' => true, 'question' => 'question_4'],
            ['text' => "Le donner à une personne de confiance", 'IsRight' => false, 'question' => 'question_4'],

            // Q5 : où stocker mes documents
            ['text' => "Dans une clé USB", 'IsRight' => false, 'question' => 'question_5'],
            ['text' => "Dans le dossier élève de l'ordinateur", 'IsRight' => true, 'question' => 'question_5'],
            ['text' => "Dans mon sac après les avoir imprimés", 'IsRight' => false, 'question' => 'question_5'],
            ['text' => "Dans un cloud", 'IsRight' => false, 'question' => 'question_5'],

            // ---------- Deuxième partie ----------
            // Q6 : types de site
            ['text' => "Des sites non pédagogiques", 'IsRight' => false, 'question' => 'question_6'],
            ['text' => "De la documentation", 'IsRight' => true, 'question' => 'question_6'],
            ['text' => "Des sites de jeux", 'IsRight' => false, 'question' => 'question_6'],
            ['text' => "Des sites de propagande", 'IsRight' => false, 'question' => 'question_6'],

            // Q7 : quitter son poste
            ['text' => "Je demande aux autres élèves de surveiller ma session ouverte", 'IsRight' => false, 'question' => 'question_7'],
            ['text' => "Je me dépêche", 'IsRight' => false, 'question' => 'question_7'],
            ['text' => "Je me déconnecte temporairement de ma session", 'IsRight' => true, 'question' => 'question_7'],
            ['text' => "J'éteins l'ordinateur", 'IsRight' => false, 'question' => 'question_7'],

            // Q8 : email suspect
            ['text' => "Je regarde son contenu", 'IsRight' => false, 'question' => 'question_8'],
            ['text' => "Je le transmets à quelqu'un d'autre / je transfère le mail en demandant un avis", 'IsRight' => false, 'question' => 'question_8'],
            ['text' => "Je vérifie l'adresse de l'expéditeur", 'IsRight' => true, 'question' => 'question_8'],
            ['text' => "Je clique sur le lien pour voir où il mène", 'IsRight' => false, 'question' => 'question_8'], // inventée

            // Q9 : système d'exploitation pas à jour
            ['text' => "Je préviens un professeur ou j'ouvre un ticket pour qu'on libère de la place", 'IsRight' => true, 'question' => 'question_9'], // inventée
            ['text' => "J'enregistre mes fichiers sur une clé USB", 'IsRight' => false, 'question' => 'question_9'],
            ['text' => "Je supprime des sessions d'anciens utilisateurs pour faire de la place sur le disque", 'IsRight' => false, 'question' => 'question_9'],
            ['text' => "Je supprime tout pour avoir le plus d'espace", 'IsRight' => false, 'question' => 'question_9'],

            // Q10 : un mot de passe différent à chaque fois
            ['text' => "Pour me compliquer la vie", 'IsRight' => false, 'question' => 'question_10'],
            ['text' => "Pour éviter toute intrusion partout si quelqu'un a mon mot de passe", 'IsRight' => true, 'question' => 'question_10'],
            ['text' => "Parce que les sites effacent mon mot de passe chaque jour", 'IsRight' => false, 'question' => 'question_10'], // inventée
            ['text' => "Pour que mon ordinateur fonctionne plus vite", 'IsRight' => false, 'question' => 'question_10'], // inventée

            // Q11 : le phishing
            ['text' => "Une tentative de vol d'identifiants", 'IsRight' => true, 'question' => 'question_11'],
            ['text' => "Une mise à jour du navigateur", 'IsRight' => false, 'question' => 'question_11'],
            ['text' => "Un antivirus gratuit", 'IsRight' => false, 'question' => 'question_11'],
            ['text' => "Une technique de pêche très connue", 'IsRight' => false, 'question' => 'question_11'],

            // Q12 : A2F (toutes les réponses sont inventées)
            ['text' => "Je ne l'active pas : 5 minutes de plus à chaque connexion, c'est trop long", 'IsRight' => false, 'question' => 'question_12'],
            ['text' => "Je l'active : quelques secondes de plus protègent mon compte même si mon mot de passe est volé", 'IsRight' => true, 'question' => 'question_12'],
            ['text' => "Je demande à mon ami de me prêter son compte", 'IsRight' => false, 'question' => 'question_12'],
            ['text' => "Je l'active seulement si mon compte contient de l'argent", 'IsRight' => false, 'question' => 'question_12'],

            // Q13 : clé USB trouvée
            ['text' => "Je regarde le contenu pour voir si rien n'est perdu", 'IsRight' => false, 'question' => 'question_13'],
            ['text' => "Je la remets à un professeur ou au responsable sans la brancher", 'IsRight' => true, 'question' => 'question_13'], // inventée
            ['text' => "Je la garde, elle est à moi maintenant", 'IsRight' => false, 'question' => 'question_13'], // inventée
            ['text' => "Je la branche sur un ordinateur du lycée pour chercher le nom du propriétaire", 'IsRight' => false, 'question' => 'question_13'], // inventée

            // ---------- Troisième partie (toutes les réponses sont inventées) ----------
            // Q14 : sites interdits
            ['text' => "Les sites de documentation liés aux cours", 'IsRight' => false, 'question' => 'question_14'],
            ['text' => "Les sites de téléchargement illégal, de jeux d'argent ou de contenus violents", 'IsRight' => true, 'question' => 'question_14'],
            ['text' => "L'espace numérique de travail du lycée", 'IsRight' => false, 'question' => 'question_14'],
            ['text' => "Les sites d'actualité utilisés pour un exposé", 'IsRight' => false, 'question' => 'question_14'],

            // Q15 : téléchargement
            ['text' => "Oui, tant que c'est gratuit", 'IsRight' => false, 'question' => 'question_15'],
            ['text' => "Oui, si c'est pendant la pause", 'IsRight' => false, 'question' => 'question_15'],
            ['text' => "Non, télécharger une œuvre protégée sans autorisation est illégal", 'IsRight' => true, 'question' => 'question_15'],
            ['text' => "Oui, si je l'enregistre sur une clé USB", 'IsRight' => false, 'question' => 'question_15'],

            // Q16 : piratage
            ['text' => "Accepter, c'est juste pour rire", 'IsRight' => false, 'question' => 'question_16'],
            ['text' => "Refuser et prévenir un professeur : accéder à un compte sans autorisation est un délit", 'IsRight' => true, 'question' => 'question_16'],
            ['text' => "L'aider, mais sans toucher au clavier", 'IsRight' => false, 'question' => 'question_16'],
            ['text' => "Essayer seulement si l'autre élève est absent", 'IsRight' => false, 'question' => 'question_16'],

            // Q17 : filtrage Squid
            ['text' => "Utiliser un VPN ou un proxy pour contourner le blocage", 'IsRight' => false, 'question' => 'question_17'],
            ['text' => "Essayer avec un autre navigateur jusqu'à ce que ça passe", 'IsRight' => false, 'question' => 'question_17'],
            ['text' => "Respecter le blocage et, si le site sert pour un cours, en parler au professeur", 'IsRight' => true, 'question' => 'question_17'],
            ['text' => "Débrancher puis rebrancher le câble réseau", 'IsRight' => false, 'question' => 'question_17'],

            // Q18 : surveillance
            ['text' => "Non, personne ne peut voir ce que je fais", 'IsRight' => false, 'question' => 'question_18'],
            ['text' => "Oui, les connexions et les sites visités sont enregistrés", 'IsRight' => true, 'question' => 'question_18'],
            ['text' => "Seulement si un professeur regarde mon écran", 'IsRight' => false, 'question' => 'question_18'],
            ['text' => "Seulement si j'ai donné mon accord", 'IsRight' => false, 'question' => 'question_18'],

            // Q19 : violence
            ['text' => "La regarder jusqu'au bout pour comprendre", 'IsRight' => false, 'question' => 'question_19'],
            ['text' => "La partager avec mes camarades", 'IsRight' => false, 'question' => 'question_19'],
            ['text' => "Fermer la page et prévenir un professeur", 'IsRight' => true, 'question' => 'question_19'],
            ['text' => "Ne rien dire et continuer ma recherche", 'IsRight' => false, 'question' => 'question_19'],

            // Q20 : connexion avec le compte d'un autre
            ['text' => "Oui, s'il est d'accord", 'IsRight' => false, 'question' => 'question_20'],
            ['text' => "Non, les identifiants sont personnels et chaque action est enregistrée à son nom", 'IsRight' => true, 'question' => 'question_20'],
            ['text' => "Oui, mais seulement pour consulter mes documents", 'IsRight' => false, 'question' => 'question_20'],
            ['text' => "Oui, si je me déconnecte ensuite", 'IsRight' => false, 'question' => 'question_20'],

            // ---------- Quatrième partie ----------
            // Q21 : quitter son poste un court instant (toutes inventées)
            ['text' => "Je laisse ma session ouverte, je reviens vite", 'IsRight' => false, 'question' => 'question_21'],
            ['text' => "Je verrouille ma session (touches Windows + L)", 'IsRight' => true, 'question' => 'question_21'],
            ['text' => "Je demande à un camarade de surveiller mon poste", 'IsRight' => false, 'question' => 'question_21'],
            ['text' => "J'éteins seulement l'écran", 'IsRight' => false, 'question' => 'question_21'],

            // Q22 : où signaler un problème de matériel
            ['text' => "GLPI", 'IsRight' => true, 'question' => 'question_22'],
            ['text' => "Au professeur", 'IsRight' => false, 'question' => 'question_22'],
            ['text' => "Aux autres élèves", 'IsRight' => false, 'question' => 'question_22'],
            ['text' => "Je ne dis rien, quelqu'un d'autre le fera", 'IsRight' => false, 'question' => 'question_22'], // inventée

            // Q23 : débrancher / rebrancher
            ['text' => "Oui, s'il y a un bug", 'IsRight' => false, 'question' => 'question_23'],
            ['text' => "Non, ça endommage le matériel", 'IsRight' => true, 'question' => 'question_23'],
            ['text' => "Oui, les câbles ne risquent rien", 'IsRight' => false, 'question' => 'question_23'], // inventée
            ['text' => "Oui, tant que l'ordinateur est éteint", 'IsRight' => false, 'question' => 'question_23'], // inventée

            // Q24 : boire dans la salle
            ['text' => "Il est interdit de boire ou de manger dans n'importe quelle salle de classe", 'IsRight' => true, 'question' => 'question_24'],
            ['text' => "Je mange une orange, je n'ai pas le droit de boire dans la salle mais une orange ne fait jamais de mal", 'IsRight' => false, 'question' => 'question_24'],
            ['text' => "Je bois deux litres d'eau sous ma table", 'IsRight' => false, 'question' => 'question_24'],
            ['text' => "Je prends une petite gorgée sans que personne ne le remarque", 'IsRight' => false, 'question' => 'question_24'],

            // Q25 : touche espace
            ['text' => "Appuyer de toutes ses forces dessus", 'IsRight' => false, 'question' => 'question_25'],
            ['text' => "Faire remarquer le problème sur GLPI et changer de clavier entre-temps", 'IsRight' => true, 'question' => 'question_25'],
            ['text' => "Essayer de réparer le clavier soi-même", 'IsRight' => false, 'question' => 'question_25'],
            ['text' => "Ne rien faire", 'IsRight' => false, 'question' => 'question_25'],

            // Q26 : chargeur cassé
            ['text' => "Charger tout de même pour voir si cela marche", 'IsRight' => false, 'question' => 'question_26'],
            ['text' => "Ne pas utiliser le chargeur abîmé et prévenir un professeur", 'IsRight' => true, 'question' => 'question_26'], // inventée
            ['text' => "Brancher mon téléphone en USB sur l'ordinateur du lycée", 'IsRight' => false, 'question' => 'question_26'], // inventée
            ['text' => "Réparer la prise avec du ruban adhésif", 'IsRight' => false, 'question' => 'question_26'], // inventée

            // Q27 : plus d'internet
            ['text' => "Demander de l'aide", 'IsRight' => true, 'question' => 'question_27'],
            ['text' => "Débrancher / rebrancher jusqu'à ce que ça marche", 'IsRight' => false, 'question' => 'question_27'],
            ['text' => "Attendre le retour d'internet", 'IsRight' => false, 'question' => 'question_27'],
            ['text' => "Me connecter avec le partage de connexion de mon téléphone", 'IsRight' => false, 'question' => 'question_27'], // inventée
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
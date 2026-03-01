# Framework Web 2 — 2025-2026

Pour utiliser ces fichiers Docker : 

1) Modifier le fichier docker-compose.yml aux endroits indiqués 

2) Exécuter : 

docker compose up --build -d 

3) Pour tester si l'étape 1 a été réalisée correctement, utiliser la commande 

id 

puis la commande 

docker exec -ti fw2-symfony id 

La première valeur uid=N(X) où N est un nombre et X un identifiant alphanumérique doit être identique pour les deux commandes.

4) Pour commencer à travailler dans le container : 

docker exec -ti fw2-symfony bash 


# Q1
- symfony console make:Entity Cours 
- Ajouter les entitté et a la question de nulable mettre yes car il y a deja des element dans la bdd
   Appliquer les migrations car la bdd a ete modifier 
- symfony console make:migration
- symfony console doctrine:migrations:migrate



# Q2
- symfony console make:Entity Formations 
   Appliquer les migrations 
- symfony console make:migration
- symfony console doctrine:migrations:migrate



# Q3
- Faker est une bibliothèque PHP qui génère de fausses données pour nous.
- symfony composer require fakerphp/faker --dev
-
- symfony composer require orm-fixtures --dev
- symfony console make:fixture FormationFixtures
- symfony console doctrine:fixtures:load


symfony server:start --listen-ip 0.0.0.0 --port 8000



# Q4: Many to one entre Cours et Formations
Interprétation métier :
- Un cours appartient à une formation: Cours → ManyToOne Formation
- Une formation possède plusieurs cours: Formation → OneToMany Cours
- symfony console make:Entity Cours
symfony console make:entity Cours
 Your entity already exists! So let's add some new fields!

 New property name (press <return> to stop adding fields):
 > formation

 Field type (enter ? to see all types) [string]:
 > relation

 What class should this entity be related to?:
 > Formations

What type of relationship is this?
 ------------ ------------------------------------------------------------------------ 
  Type         Description                                                             
 ------------ ------------------------------------------------------------------------ 
  ManyToOne    Each Cours relates to (has) one Formations.                             
               Each Formations can relate to (can have) many Cours objects.            
                                                                                       
  OneToMany    Each Cours can relate to (can have) many Formations objects.            
               Each Formations relates to (has) one Cours.                             
                                                                                       
  ManyToMany   Each Cours can relate to (can have) many Formations objects.            
               Each Formations can also relate to (can also have) many Cours objects.  
                                                                                       
  OneToOne     Each Cours relates to (has) exactly one Formations.                     
               Each Formations also relates to (has) exactly one Cours.                
 ------------ ------------------------------------------------------------------------ 

 Relation type? [ManyToOne, OneToMany, ManyToMany, OneToOne]:
 > ManyToOne

 Is the Cours.formation property allowed to be null (nullable)? (yes/no) [yes]:
 > no

 Do you want to add a new property to Formations so that you can access/update Cours objects from it - e.g. $formations->getCours()? (yes/no) [yes]:
 > 

 A new property will also be added to the Formations class so that you can access the related Cours objects from it.

 New field name inside Formations [cours]:
 > 

 Do you want to activate orphanRemoval on your relationship?
 A Cours is "orphaned" when it is removed from its related Formations.
 e.g. $formations->removeCours($cours)
 
 NOTE: If a Cours may *change* from one Formations to another, answer "no".

 Do you want to automatically delete orphaned App\Entity\Cours objects (orphanRemoval)? (yes/no) [no]:
 > 

 updated: src/Entity/Cours.php
 updated: src/Entity/Formations.php

 Add another property? Enter the property name (or press <return> to stop adding fields):
 >         
  Success! 
 Next: When you're ready, create a migration with symfony console make:migration 


  Appliquer les migrations 
-  Supprime la base SQLite: rm var/data_dev.db
   
- symfony console make:migration
- symfony console doctrine:migrations:migrate
- symfony console doctrine:fixtures:load



# Q5: Modifier les fixtures pour avoir les cours associé a Formation 

- Ici j'ai supprimé les fixtures : Cours et formations et j'ai tous mis dans AppFixtures 

# Q6: Créer des contrôleurs et pages twig pour visualiser

- symfony console make:crud Cours
- symfony console make:crud Formations




















# Q4
symfony console make:controller HelloController
no 
#[Route('/hellp', name:'app_hello')]
public function index(): Response{
    return new response("Le Mesaasge");
}

# Q5
#[Route('/', name:'acc')]
public function acceuil(): Response{
    return new response("Le Mesaasge");
}

# Q6
Dans template/Page3.html.twig
{% extends 'base.html.twig' %}
{% block title %} titre {% endblock%}
{% block body %} Tout notre body{% endblock %}


# Q7
- Modifier le fichier .env en decomentant le 1 st database avec sqlite comme bdd
- symfony console make:Entity Cours

# Q8
SQLite crée automatiquement le fichier de base (var/data.db) s’il n’existe pas
Appliquer les migrations
- symfony console make:migration
- symfony console doctrine:migrations:migrate
voir la bdd dans var/data_dev.db

# Q9
On cree les fixture
- symfony composer require orm-fixtures --dev
- symfony console make:fixture CourFixtures
On va dans src/DataFixtures/CourFixtures
-> On ajoute le code pour pouvoir remplir la bdd de maniere automatique 
on donne ça a la bdd ensuite 
- symfony console doctrine:fixtures:load
A la question de purge : yes ça efface les donné deja presente dans la bdd et met les nouveau et no garde la bdd tel qu'elle sans ajouter les new element 


# Q10
Charger les données dans la table 
- symfony console doctrine:fixtures:load
A la question de purge :
  - yes ça efface les donné deja presente dans la bdd et met les nouveau 
  - no garde la bdd tel qu'elle sans ajouter les new element 

# Q11
- symfony console make:crud Cours
->La commande make:crud est très pratique pour générer automatiquement tout le code CRUD(create , read, update, delete) pour ton entité Cours.
- cette commande va nous generer nos page html.twig dans templates/cours 
- elle va aussi creer dans src/Controleur/CoursController.php et mettre toute les routes vers nos page twig 
-> Lancer le server
-> Aller sur localhost/8080/cours

# Q12


# Q13
- On installe bootstrap : symfony console importmap:require bootstrap
 et on ajoute ses ligne dans assets/app.js: 
- import 'bootstrap/dist/css/bootstrap.min.css';
- import 'bootstrap/dist/js/bootstrap.min.js';
- import 'bootstrap-icons/font/bootstrap-icons.min.css';


# Q14
J'ai utiliser ce code pour ameliorer l'estetique : 
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ path('app_accueil') }}">GestEns</a>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link" href="{{ path('app_accueil') }}">Accueil</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ path('app_cours_index') }}">Cours</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ path('app_cours_new') }}">Créer</a>
            </li>
        </ul>
    </div>
</nav>

<div class="container mt-4">
    {% block body %}{% endblock %}
</div>
</body>


# Q15




<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Cours;
use Faker\Factory;

class CoursFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();

        for ($i = 0; $i < 10; $i++) {
            $cour = new Cours();

            $cour->setSemestre('S' . $faker->numberBetween(1, 6))
                 ->setNom($faker->words(2, true)) // nom aléatoire de 2 mots
                 ->setDescription($faker->sentence()) // description aléatoire
                 ->setCM($faker->numberBetween(10, 40))
                 ->setTD($faker->numberBetween(5, 20))
                 ->setTP($faker->numberBetween(5, 15))
                 ->setEtcs($faker->numberBetween(3, 6));

            $manager->persist($cour);
        }

        $manager->flush();
    }
}








<?php

namespace App\DataFixtures;

use App\Entity\Formation;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class FormationFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create();
        $niveaux = ['Licence', 'Master', 'Doctorat'];

        for ($i = 0; $i < 5; $i++) {
            $formation = new Formation();
            $formation->setNiveau($faker->randomElement($niveaux))
                      ->setIntitule($faker->word())
                      ->setParcours($faker->word());

            $manager->persist($formation);
        }

        $manager->flush();
    }
}






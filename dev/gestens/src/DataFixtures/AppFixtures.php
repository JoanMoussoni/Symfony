<?php

namespace App\DataFixtures;

use App\Entity\Formations;
use App\Entity\Cours;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // Listes réalistes pour les formations
        $formationsData = [
            ['niveau' => 'Licence', 'intitule' => 'Informatique Fondamentale', 'parcours' => 'Informatique'],
            ['niveau' => 'Licence', 'intitule' => 'Mathématiques Appliquées', 'parcours' => 'Mathématiques'],
            ['niveau' => 'Master', 'intitule' => 'Physique Théorique', 'parcours' => 'Physique'],
            ['niveau' => 'Master', 'intitule' => 'Économie et Gestion', 'parcours' => 'Économie'],
            ['niveau' => 'Doctorat', 'intitule' => 'Biologie Moléculaire Avancée', 'parcours' => 'Biologie'],
        ];

        $formations = [];

        // Création des formations avec des intitulés fixes
        foreach ($formationsData as $data) {
            $formation = new Formations();
            $formation->setNiveau($data['niveau']);
            $formation->setIntitule($data['intitule']);
            $formation->setParcours($data['parcours']);

            $manager->persist($formation);
            $formations[] = $formation;
        }

        // Création des cours réalistes
        $coursData = [
            ['nom' => 'Algorithmes et Structures de Données', 'semestre' => 'S1', 'CM' => 30, 'TD' => 20, 'TP' => 10, 'etcs' => 5],
            ['nom' => 'Bases de Données', 'semestre' => 'S2', 'CM' => 25, 'TD' => 15, 'TP' => 10, 'etcs' => 5],
            ['nom' => 'Analyse Mathématique', 'semestre' => 'S1', 'CM' => 35, 'TD' => 25, 'TP' => 0, 'etcs' => 6],
            ['nom' => 'Physique Quantique', 'semestre' => 'S2', 'CM' => 40, 'TD' => 20, 'TP' => 10, 'etcs' => 6],
            ['nom' => 'Économie Internationale', 'semestre' => 'S1', 'CM' => 30, 'TD' => 20, 'TP' => 0, 'etcs' => 5],
            ['nom' => 'Biologie Cellulaire', 'semestre' => 'S2', 'CM' => 35, 'TD' => 15, 'TP' => 10, 'etcs' => 5],
        ];

        foreach ($coursData as $data) {
            $cours = new Cours();
            $cours->setNom($data['nom']);
            $cours->setDescription($faker->sentence(12)); // Une description aléatoire mais courte
            $cours->setSemestre($data['semestre']);
            $cours->setCM($data['CM']);
            $cours->setTD($data['TD']);
            $cours->setTP($data['TP']);
            $cours->setEtcs($data['etcs']);

            // Associer chaque cours à une formation aléatoire
            $cours->setFormation($faker->randomElement($formations));

            $manager->persist($cours);
        }

        $manager->flush();
    }
}

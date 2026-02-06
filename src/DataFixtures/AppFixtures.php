<?php

namespace App\DataFixtures;

use App\Entity\Ressource;
use App\Entity\Categorie;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // --- 1. CRÉATION DES CATÉGORIES ---
        $categoriesTab = [];
        $nomsCategories = ['Gestion du Stress', 'Sommeil & Récupération', 'Nutrition', 'Méditation', 'Activité Physique'];

        foreach ($nomsCategories as $nom) {
            $categorie = new Categorie();
            
            // On remplit le nom
            if (method_exists($categorie, 'setNom')) {
                $categorie->setNom($nom);
            }

            // SOLUTION ICI : On remplit obligatoirement date_creation pour la Categorie
            // Symfony transforme 'date_creation' en 'setDateCreation'
            if (method_exists($categorie, 'setDateCreation')) {
                $categorie->setDateCreation(new \DateTimeImmutable());
            }

            $manager->persist($categorie);
            $categoriesTab[] = $categorie;
        }

        // On enregistre les catégories d'abord
        $manager->flush();

        // --- 2. CRÉATION DES RESSOURCES ---
        $types = ['Article', 'Vidéo', 'Podcast'];

        for ($i = 0; $i < 15; $i++) {
            $ressource = new Ressource();
            
            $ressource->setTitre("Guide Bien-être n°" . ($i + 1))
                      ->setDescription("Description pour le contenu n°" . ($i + 1))
                      ->setType($faker->randomElement($types))
                      ->setLien("https://mental-up.com/resource/" . $i)
                      ->setImage("https://picsum.photos/400/300?random=" . $i)
                      ->setNbVues(rand(10, 1000));

            // Date pour la Ressource (datePublication selon ton fichier Ressource.php)
            $dateImmutable = new \DateTimeImmutable();
            $ressource->setDatePublication($dateImmutable);

            // Liaison avec la catégorie (obligatoire)
            if (!empty($categoriesTab)) {
                $ressource->setCategorie($categoriesTab[array_rand($categoriesTab)]);
            }

            $manager->persist($ressource);
        }

        $manager->flush();
    }
}


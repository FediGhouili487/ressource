<?php

namespace App\Controller;

use App\Entity\Ressource;
use App\Repository\RessourceRepository;
use App\Repository\CategorieRepository; // Import nécessaire pour les catégories
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class EtudiantController extends AbstractController
{
    #[Route('/etudiant', name: 'app_etudiant_dashboard')]
    public function dashboard(): Response
    {
        return $this->render('etudiant/dashboard.html.twig');
    }

    // ============================================================
    // AFFICHAGE DU CONTENU AVEC FILTRE CATÉGORIES ET RECHERCHE
    // ============================================================
    #[Route('/etudiant/contenu', name: 'app_etudiant_contenu')]
    public function contenu(RessourceRepository $repo, CategorieRepository $catRepo, Request $request): Response
    {
        $search = $request->query->get('search');
        $catId = $request->query->get('categorie'); // Récupère l'ID de la catégorie depuis l'URL

        // Logique de filtrage
        if ($search) {
            $ressources = $repo->findBySearchTerm($search);
        } elseif ($catId) {
            // Filtre les ressources appartenant à la catégorie sélectionnée
            $ressources = $repo->findBy(['categorie' => $catId], ['datePublication' => 'DESC']);
        } else {
            $ressources = $repo->findBy([], ['datePublication' => 'DESC']);
        }

        return $this->render('etudiant/contenu.html.twig', [
            'ressources' => $ressources,
            'categories' => $catRepo->findAll(), // Envoie toutes les catégories à la vue
            'searchTerm' => $search,
            'currentCat' => $catId // Permet de mettre en évidence la catégorie active
        ]);
    }

    #[Route('/etudiant/ressource/{id}', name: 'app_etudiant_ressource_detail')]
    public function ressourceDetail(int $id, RessourceRepository $repo, EntityManagerInterface $em): Response
    {
        $ressource = $repo->find($id);

        if (!$ressource) {
            throw $this->createNotFoundException('Cette ressource n\'existe pas.');
        }

        // --- Incrémentation du compteur de vues ---
        $vuesActuelles = $ressource->getNbVues() ?? 0;
        $ressource->setNbVues($vuesActuelles + 1);
        $em->flush(); 

        return $this->render('etudiant/ressource_detail.html.twig', [
            'ressource' => $ressource,
        ]);
    }

    // ==========================================
    // AUTRES ROUTES ÉTUDIANT
    // ==========================================

    #[Route('/etudiant/suivi-mental', name: 'app_etudiant_suivi_mental')]
    public function suiviMental(): Response { return $this->render('etudiant/suivi_mental.html.twig'); }

    #[Route('/etudiant/forum', name: 'app_etudiant_forum')]
    public function forum(): Response { return $this->render('etudiant/forum.html.twig'); }

    #[Route('/etudiant/rendez-vous', name: 'app_etudiant_rendez_vous')]
    public function rendezVous(): Response { return $this->render('etudiant/rendez_vous.html.twig'); }

    #[Route('/etudiant/activite', name: 'app_etudiant_activite')]
    public function activite(): Response { return $this->render('etudiant/activite.html.twig'); }

    #[Route('/etudiant/objectif', name: 'app_etudiant_objectif')]
    public function objectif(): Response { return $this->render('etudiant/objectif.html.twig'); }
}
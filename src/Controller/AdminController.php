<?php

namespace App\Controller;

use App\Entity\Categorie;
use App\Entity\Ressource;
use App\Form\CategorieType;
use App\Form\RessourceType;
use App\Repository\CategorieRepository;
use App\Repository\RessourceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin')]
class AdminController extends AbstractController
{
    // ============================================================
    // 1. HUB DE GESTION DU CONTENU (RESSOURCES ET CATÉGORIES)
    // ============================================================

    #[Route('/gestion-contenu', name: 'app_admin_ressource_index')]
    public function indexContenu(RessourceRepository $ressourceRepo, CategorieRepository $catRepo, Request $request): Response
    {
        $search = $request->query->get('search');
        $sort = $request->query->get('sort');

        // Logique de filtrage des ressources
        if ($search) {
            $ressources = $ressourceRepo->findBySearchTerm($search);
        } elseif ($sort === 'vues') {
            $ressources = $ressourceRepo->findBy([], ['nbVues' => 'DESC']);
        } else {
            $ressources = $ressourceRepo->findBy([], ['datePublication' => 'DESC']);
        }

        // On rend la vue unique avec les deux listes
        return $this->render('admin/ressource/index.html.twig', [
            'ressources' => $ressources,
            'categories' => $catRepo->findAll(), // On envoie toutes les catégories pour le 2ème tableau
        ]);
    }

    // ==========================================
    // 2. ACTIONS SUR LES CATÉGORIES
    // ==========================================

    #[Route('/categories/ajouter', name: 'app_admin_categorie_new')]
    #[Route('/categories/modifier/{id}', name: 'app_admin_categorie_edit')]
    public function formCategorie(Categorie $categorie = null, Request $request, EntityManagerInterface $em): Response 
    {
        if (!$categorie) { $categorie = new Categorie(); }

        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($categorie);
            $em->flush();
            $this->addFlash('success', 'Catégorie enregistrée !');
            // Redirection vers le hub centralisé
            return $this->redirectToRoute('app_admin_ressource_index');
        }

        return $this->render('admin/categorie/form.html.twig', [
            'form' => $form->createView(),
            'editMode' => $categorie->getId() !== null,
            'categorie' => $categorie
        ]);
    }

    #[Route('/categories/supprimer/{id}', name: 'app_admin_categorie_delete', methods: ['POST'])]
    public function deleteCategorie(Categorie $categorie, EntityManagerInterface $em, Request $request): Response
    {
        if ($this->isCsrfTokenValid('delete'.$categorie->getId(), $request->request->get('_token'))) {
            $em->remove($categorie);
            $em->flush();
            $this->addFlash('danger', 'Catégorie supprimée.');
        }
        return $this->redirectToRoute('app_admin_ressource_index');
    }

    // ==========================================
    // 3. ACTIONS SUR LES RESSOURCES
    // ==========================================

    #[Route('/ressources/ajouter', name: 'app_admin_ressource_new')]
    public function newRessource(Request $request, EntityManagerInterface $em): Response
    {
        $ressource = new Ressource();
        $form = $this->createForm(RessourceType::class, $ressource);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if (!$ressource->getDatePublication()) {
                $ressource->setDatePublication(new \DateTimeImmutable());
            }
            if ($ressource->getNbVues() === null) {
                $ressource->setNbVues(0);
            }
            
            $em->persist($ressource);
            $em->flush();
            $this->addFlash('success', 'Ressource ajoutée.');
            return $this->redirectToRoute('app_admin_ressource_index');
        }

        return $this->render('admin/ressource/new.html.twig', [
            'ressource' => $ressource,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/ressources/modifier/{id}', name: 'app_admin_ressource_edit')]
    public function editRessource(Request $request, Ressource $ressource, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(RessourceType::class, $ressource);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Ressource mise à jour.');
            return $this->redirectToRoute('app_admin_ressource_index');
        }

        return $this->render('admin/ressource/edit.html.twig', [
            'ressource' => $ressource,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/ressources/supprimer/{id}', name: 'app_admin_ressource_delete', methods: ['POST'])]
    public function deleteRessource(Request $request, Ressource $ressource, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$ressource->getId(), $request->request->get('_token'))) {
            $em->remove($ressource);
            $em->flush();
            $this->addFlash('danger', 'Ressource supprimée.');
        }
        return $this->redirectToRoute('app_admin_ressource_index');
    }

    // ==========================================
    // 4. AUTRES PAGES DASHBOARD
    // ==========================================

    #[Route('/', name: 'app_admin_dashboard')]
    public function dashboard(): Response { return $this->render('admin/dashboard.html.twig'); }

    #[Route('/users', name: 'app_admin_users')]
    public function users(): Response { return $this->render('admin/users.html.twig'); }

    #[Route('/suivi-mental', name: 'app_admin_suivi_mental')]
    public function suiviMental(): Response { return $this->render('admin/suivi_mental.html.twig'); }

    #[Route('/forum', name: 'app_admin_forum')]
    public function forum(): Response { return $this->render('admin/forum.html.twig'); }

    #[Route('/rendez-vous', name: 'app_admin_rendez_vous')]
    public function rendezVous(): Response { return $this->render('admin/rendez_vous.html.twig'); }

    #[Route('/activites', name: 'app_admin_activites')]
    public function activites(): Response { return $this->render('admin/activites.html.twig'); }

    #[Route('/dossiers-medicaux', name: 'app_admin_dossiers_medicaux')]
    public function dossiersMedicaux(): Response { return $this->render('admin/dossiers_medicaux.html.twig'); }
}
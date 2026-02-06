<?php

namespace App\Controller;

use App\Entity\Ressource;
use App\Repository\RessourceRepository;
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

    #[Route('/etudiant/contenu', name: 'app_etudiant_contenu')]
    public function contenu(RessourceRepository $repo, Request $request): Response
    {
        $search = $request->query->get('search');

        if ($search) {
            $ressources = $repo->findBySearchTerm($search);
        } else {
            $ressources = $repo->findBy([], ['datePublication' => 'DESC']);
        }

        return $this->render('etudiant/contenu.html.twig', [
            'ressources' => $ressources,
            'searchTerm' => $search
        ]);
    }

    #[Route('/etudiant/ressource/{id}', name: 'app_etudiant_ressource_detail')]
    public function ressourceDetail(int $id, RessourceRepository $repo, EntityManagerInterface $em): Response
    {
        $ressource = $repo->find($id);

        if (!$ressource) {
            throw $this->createNotFoundException('Cette ressource n\'existe pas.');
        }

        // --- Correction de la syntaxe ici ---
        $vuesActuelles = $ressource->getNbVues() ?? 0;
        $ressource->setNbVues($vuesActuelles + 1);
        $em->flush(); 
        return $this->render('etudiant/ressource_detail.html.twig', [
            'ressource' => $ressource,
        ]);
    }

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
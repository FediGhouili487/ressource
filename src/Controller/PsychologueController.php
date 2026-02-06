<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PsychologueController extends AbstractController
{
    #[Route('/psychologue', name: 'app_psychologue_dashboard')]
    public function dashboard(): Response
    {
        return $this->render('psychologue/dashboard.html.twig');
    }

    #[Route('/psychologue/gestion-rendez-vous', name: 'app_psychologue_gestion_rendez_vous')]
    public function gestionRendezVous(): Response
    {
        return $this->render('psychologue/gestion_rendez_vous.html.twig');
    }

    #[Route('/psychologue/gestion-dossier-medical', name: 'app_psychologue_gestion_dossier_medical')]
    public function gestionDossierMedical(): Response
    {
        return $this->render('psychologue/gestion_dossier_medical.html.twig');
    }
    #[Route('/psychologue/activite', name: 'app_psychologue_activite')]
    public function gestionactivite(): Response
    {
        return $this->render('psychologue/activite.html.twig');
    }
    #[Route('/psychologue/contenu', name: 'app_psychologue_contenu')]
    public function gestioncontenu(): Response
    {
        return $this->render('psychologue/contenu.html.twig');
    }
}

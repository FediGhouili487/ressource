<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin')] // On préfixe toutes les routes par /admin
class AdminController extends AbstractController
{
    #[Route('/', name: 'app_admin_dashboard')]
    public function dashboard(): Response
    {
        return $this->render('admin/dashboard.html.twig');
    }

    #[Route('/users', name: 'app_admin_users')]
    public function users(): Response
    {
        return $this->render('admin/users.html.twig');
    }

    #[Route('/suivi-mental', name: 'app_admin_suivi_mental')]
    public function suiviMental(): Response
    {
        return $this->render('admin/suivi_mental.html.twig');
    }

    #[Route('/forum', name: 'app_admin_forum')]
    public function forum(): Response
    {
        return $this->render('admin/forum.html.twig');
    }

    #[Route('/rendez-vous', name: 'app_admin_rendez_vous')]
    public function rendezVous(): Response
    {
        return $this->render('admin/rendez_vous.html.twig');
    }

    #[Route('/activites', name: 'app_admin_activites')]
    public function activites(): Response
    {
        return $this->render('admin/activites.html.twig');
    }

    #[Route('/dossiers-medicaux', name: 'app_admin_dossiers_medicaux')]
    public function dossiersMedicaux(): Response
    {
        return $this->render('admin/dossiers_medicaux.html.twig');
    }

    /* NOTE: La méthode 'contenu' a été supprimée car elle est désormais 
       gérée par RessourceController::index 
    */
}

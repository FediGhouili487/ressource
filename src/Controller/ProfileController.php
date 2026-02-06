<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProfileController extends AbstractController
{
    #[Route('/etudiant/profil', name: 'app_etudiant_profil')]
    public function etudiantProfil(): Response
    {
        return $this->render('etudiant/profil.html.twig');
    }

    #[Route('/psychologue/profil', name: 'app_psychologue_profil')]
    public function psychologueProfil(): Response
    {
        return $this->render('psychologue/profil.html.twig');
    }
}

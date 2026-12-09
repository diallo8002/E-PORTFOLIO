<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PortailController extends AbstractController
{
    #[Route('/', name: 'app_accueil')]
    public function index(): Response
    {
        return $this->render('portail/index.html.twig');
    }

    #[Route('/en-savoir-plus', name: 'app_en_savoir_plus')]
    public function enSavoirPlus(): Response
    {
        return $this->render('portail/en_savoir_plus.html.twig');
    }

    #[Route('/cv', name: 'app_cv')]
    public function cv(): Response
    {
        return $this->render('portail/cv.html.twig', [
            'title' => 'Mon CV',
        ]);
    }

    #[Route('/portfolio', name: 'app_portfolio')]
    public function portfolio(): Response
    {
        return $this->render('portail/portfolio.html.twig');
    }

    #[Route('/procedures', name: 'app_procedures')]
    public function procedures(): Response
    {
        return $this->render('portail/procedures.html.twig');
    }

    #[Route('/sae103', name: 'app_sae103')]
    public function sae103(): Response
    {
        return $this->render('portail/sae103.html.twig');
    }

    #[Route('/mentions-legales', name: 'app_mentions')]
    public function mentions(): Response
    {
        return $this->render('portail/mentions-legales.html.twig');
    }
}
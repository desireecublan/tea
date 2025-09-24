<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomePageController extends AbstractController
{
    // change the path to '/' if you want this to be the site root
    #[Route('/home/page', name: 'app_home_page')]
    public function index(): Response
    {
        return $this->render('home_page/index.html.twig', [
            'brand' => 'Levée Tea',   // <-- add this line
            // you can keep other variables if needed:
            // 'controller_name' => 'HomePageController',
        ]);
    }
}

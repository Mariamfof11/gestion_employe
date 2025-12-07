<?php

namespace App\Controller;

use App\Repository\DepartementRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DepartementController extends AbstractController
{
    public function __construct(private readonly DepartementRepository $repo)
    {
    }
    #[Route('/departements/list', name: 'app_departement', methods: ['GET'])]
    public function index(): Response
    {
        $departement=$this->repo->findAll();
        //envoie une  Reponse au navigateur
        dd($departement);
        return $this->render('departement/index.html.twig', [
            'departements' => $Departements,
        ]);
    }
}

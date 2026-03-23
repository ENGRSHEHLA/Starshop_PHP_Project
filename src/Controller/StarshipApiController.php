<?php

namespace App\Controller;

use App\Model\Starship;
use App\Repository\StarshipRepository;
use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/starships')]
final class StarshipApiController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function getCollection(LoggerInterface $loggery, StarshipRepository $repository): Response
    {
        // dd($logger);

        $loggery->info('Starship collection retrive');

        //  dd($repository); this is mean repository obj is passed
        $starships = $repository->findAll();
        // array object new stbin arship

        return $this->json($starships);
    }

    // public function index(): Response
    // {
    // return $this->render('starship_api/index.html.twig', [
    // 'controller_name' => 'StarshipApiController',
    // ]);
    #[Route('/{id<\d+>}', methods: ['GET'])]
    public function get(int $id, StarshipRepository $repository): Response
    {
        // dd($id);

        $starship = $repository->find($id);

        if (!$starship) {
            throw $this->createNotFoundException('Starship not found');
            // if the starship was not found, stop everything and return a 404 Not Found Starship not found

        }

        return $this->json($starship);
    }




    // return $this->render('starship_api/index.html.twig', [
    // 'controller_name' => 'StarshipApiController',
    // ]);

}

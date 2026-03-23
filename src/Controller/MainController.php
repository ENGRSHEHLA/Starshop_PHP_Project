<?php

namespace App\Controller;

use App\Model\Starship;
use App\Repository\StarshipRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Bridge\Twig\Command\DebugCommand;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class MainController extends AbstractController
{
    #[Route('/', name: 'app_main_homepage')]
    public function homepage(
        StarshipRepository $starshipRepository,
        //    HttpClientInterface $client,
        //     CacheInterface $issLocationPool,
        // #[Autowire(service: 'twig.command.debug')]
        // DebugCommand $twigDebugCommand   //use of non autowireable services  
        // int $issLocationCacheTtl,


    ): Response {
        #dd($this->getParameter(name: 'kernel.project_dir')); //if we need to inject a parameter into services
        // dd($cache);
        // dd($this->getParameter('iss_location_cache_ttl')); //new parameter addtition non autowirable arguments
        // $output = new BufferedOutput(); non autowriable servcies method into response
        // $twigDebugCommand->run(new ArrayInput([]), $output);
        // dd($output);
        // dd($this->getParameter('iss_location_cache_ttl')); as environment variable call
        $ships = $starshipRepository->findAll();
        $starshipCount = count($ships);
        $myship = $ships[array_rand($ships)];

        // $issData = $issLocationPool->get('iss_location_data', function () use ($client): array {
        //     $response = $client->request('GET', 'https://api.wheretheiss.at/v1/satellites/25544');

        //     return $response->toArray();
        // });

        //   $response = $client->request('GET', 'https://api.wheretheiss.at/v1/satellites/25544');
        //     $issData = $response->toArray(); ''// executing an HTTP request on every single page load is not a good idea this is slow so we are using cache  service
        // dump($issData);


        // dd($myship);
        //   return new Response(' <h1>Starshop</h1><strong>hello welcome to symfony</strong>');
        return  $this->render('main/homepage.html.twig', [

            'numberOfStarships' => $starshipCount,
            'myShip' => $myship,
            'ships' => $ships,
            // 'issData' => $issData,

        ]);
    }
}

<?php

namespace App\Controller;

use App\Repository\DirectusFilesRepository;
use App\Repository\GalaxyRepository;
use App\Repository\ModelesFilesRepository;
use App\Repository\ModelesRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CarouselController extends AbstractController
{
    #[Route('/carousel', name: 'app_carousel')]
    public function index(GalaxyRepository $galaxyRepository): Response
{
    $galaxies = $galaxyRepository->findCarouselData();
    $carousel = [];

    foreach ($galaxies as $galaxy) {
        $carouselItem = [
            'title' => $galaxy->getTitle(),
            'description' => $galaxy->getDescription(),
            'files' => [],
        ];

        if ($galaxy->getModele()) {
            foreach ($galaxy->getModele()->getModelesFiles() as $modelesFile) {
                $carouselItem['files'][] = $modelesFile->getDirectusFile();
            }
        }

        $carousel[] = $carouselItem;
    }

    return $this->render('carousel/index.html.twig', [
        'carousel' => $carousel,
    ]);
}
}

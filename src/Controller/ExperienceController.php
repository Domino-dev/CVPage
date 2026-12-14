<?php

namespace App\Controller;

use App\Entity\Experience;
use App\Service\SlugService;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ExperienceController extends AbstractController
{
    #[Route('/zkusenost/{slug}', name: 'app_experience_show')]
    public function show(
        string $slug,
        #[MapEntity(mapping: ['slug' => 'slug'])] ?Experience $experience,
        SlugService $slugService,
    ): Response {
        // unknown slug – it may be the old URL of a renamed experience
        if (!$experience) {
            $renamed = $slugService->findByOldSlug(Experience::class, $slug);
            if (!$renamed) {
                throw $this->createNotFoundException();
            }

            return $this->redirectToRoute('app_experience_show', ['slug' => $renamed->getSlug()], Response::HTTP_MOVED_PERMANENTLY);
        }

        return $this->render('experience/show.html.twig', [
            'experience' => $experience
        ]);
    }
}

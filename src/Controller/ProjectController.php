<?php

namespace App\Controller;

use App\Entity\Project;
use App\Repository\ProjectRepository;
use App\Service\SlugService;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProjectController extends AbstractController
{
    #[Route('/projekt/{slug}', name: 'app_project_show')]
    public function read(
        string $slug,
        #[MapEntity(mapping: ['slug' => 'slug'])] ?Project $project,
        ProjectRepository $projectRepository,
        SlugService $slugService,
    ): Response {
        // unknown slug – it may be the old URL of a renamed project
        if (!$project) {
            $renamed = $slugService->findByOldSlug(Project::class, $slug);
            if (!$renamed) {
                throw $this->createNotFoundException();
            }

            return $this->redirectToRoute('app_project_show', ['slug' => $renamed->getSlug()], Response::HTTP_MOVED_PERMANENTLY);
        }

        // a hidden project is visible only to a logged-in admin (preview from the admin)
        if (!$project->isEnabled() && !$this->isGranted('ROLE_USER')) {
            throw $this->createNotFoundException();
        }

        return $this->render('project/show.html.twig', [
            'project' => $project,
            'otherProjects' => $projectRepository->findOtherVisible($project),
        ]);
    }
}

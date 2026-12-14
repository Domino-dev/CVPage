<?php

namespace App\Controller;

use App\Entity\Project;
use App\Repository\ProjectRepository;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProjectController extends AbstractController
{
    #[Route('/projekt/{slug}', name: 'app_project_show')]
    public function read(#[MapEntity(mapping: ['slug' => 'slug'])] Project $project, ProjectRepository $projectRepository): Response{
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

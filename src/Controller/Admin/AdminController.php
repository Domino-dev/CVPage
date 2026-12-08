<?php

namespace App\Controller\Admin;

use App\Repository\ExperienceRepository;
use App\Repository\ProfileRepository;
use App\Repository\ProjectRepository;
use App\Repository\SkillCategoryRepository;
use App\Repository\SkillRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class AdminController extends AbstractController
{
    #[Route('/admin', name: 'app_admin')]
    public function index(
        ProfileRepository $profileRepository,
        ProjectRepository $projectRepository,
        ExperienceRepository $experienceRepository,
        SkillCategoryRepository $skillCategoryRepository,
        SkillRepository $skillRepository,
    ): Response {
        return $this->render('admin/index.html.twig', [
            'profile' => $profileRepository->findOneBy([]),
            'projectCount' => $projectRepository->count([]),
            'experienceCount' => $experienceRepository->count([]),
            'skillCategoryCount' => $skillCategoryRepository->count([]),
            'skillCount' => $skillRepository->count([]),
            'latestProjects' => $projectRepository->findBy([], ['created' => 'DESC'], 5),
        ]);
    }
}

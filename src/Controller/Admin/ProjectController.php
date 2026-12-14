<?php

namespace App\Controller\Admin;

use App\Entity\Project;
use App\Form\ProjectFormType;
use App\Repository\ProjectRepository;
use App\Service\ProjectService;
use App\Service\SlugService;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class ProjectController extends AbstractController
{
    #[Route('/admin/project', name: 'app_admin_project')]
    public function index(ProjectRepository $projectRepository): Response
    {
        return $this->render('admin/project/index.html.twig', [
            'projects' => $projectRepository->findBy([], ['date' => 'DESC'])
        ]);
    }

    // priority: -1 – otherwise "/admin/project/new" would match this route with slug "new"
    #[Route('/admin/project/{slug}', name: 'app_admin_project_show', priority: -1)]
    public function read(#[MapEntity(mapping: ['slug' => 'slug'])] Project $project): Response{
        return $this->render('admin/project/show.html.twig', [
            'project' => $project
        ]);
    }

    #[Route('/admin/project/new', name:'app_admin_project_new')]
    public function new(ProjectService $projectService, SlugService $slugService, Request $request, EntityManagerInterface $emi): Response{

        $project = new Project();

        $form = $this->createForm(ProjectFormType::class, $project, ['images_required' => true]);

        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){

            $imagesUploadDir = $this->getParameter('projects_uploads_directory');

            $project->setSlug($slugService->generateUnique($project->getName(), Project::class));

            /** @var UploadedFile|null $mImage */
            $mImage = $form->get('mImage')->getData();
            /** @var UploadedFile|null $sImage */
            $sImage = $form->get('sImage')->getData();

            $projectService->createImages($project,$mImage,$sImage,$imagesUploadDir);
            $projectService->addGalleryImages($project, $form->get('gallery')->getData() ?? [], $imagesUploadDir);

            $project->setCreated(new DateTime());

            $emi->persist($project);
            $emi->flush();

            $this->addFlash('success', 'Projekt byl vytvořen.');

            return $this->redirectToRoute('app_admin_project_show',[
                'slug' => $project->getSlug(),
            ]);
        }

        return $this->render('admin/project/new.html.twig',[
            'form' => $form,
        ]);
    }

    #[Route('/admin/project/edit/{slug}', name: 'app_admin_project_edit')]
    public function edit(ProjectService $projectService, SlugService $slugService, #[MapEntity(mapping: ['slug' => 'slug'])] Project $project, Request $request, EntityManagerInterface $emi): Response{

        $oldSImage = $project->getSImage();
        $oldMImage = $project->getMImage();

        $form = $this->createForm(ProjectFormType::class,$project);

        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){

            $imagesUploadDir = $this->getParameter('projects_uploads_directory');

            $slugService->updateSlug($project, $project->getName());

            /** @var UploadedFile|null $mImage */
            $mImage = $form->get('mImage')->getData();
            /** @var UploadedFile|null $sImage */
            $sImage = $form->get('sImage')->getData();

            if ($mImage) {
                if ($oldMImage) {
                    $projectService->deleteImages($oldMImage, '', $imagesUploadDir);
                }
            } else {
                $project->setMImage($oldMImage);
            }

            if ($sImage) {
                if ($oldSImage) {
                    $projectService->deleteImages('', $oldSImage, $imagesUploadDir);
                }
            } else {
                $project->setSImage($oldSImage);
            }

            $projectService->createImages($project, $mImage, $sImage, $imagesUploadDir);

            foreach ($form->get('removeImages')->getData() ?? [] as $image) {
                $projectService->removeGalleryImage($project, $image, $imagesUploadDir);
            }
            $projectService->addGalleryImages($project, $form->get('gallery')->getData() ?? [], $imagesUploadDir);

            $emi->flush();

            $this->addFlash('success', 'Projekt byl uložen.');

            return $this->redirectToRoute('app_admin_project_show',['slug' => $project->getSlug()]);
        }

        return $this->render('admin/project/edit.html.twig',[
            'form' => $form,
            'project' => $project,
            'currentSImage' => $oldSImage,
            'currentMImage' => $oldMImage,
        ]);
    }

    #[Route('/admin/project/delete/{slug}',name: 'app_admin_project_delete', methods: ['POST'])]
    public function delete(ProjectService $projectService, SlugService $slugService, Request $request,#[MapEntity(mapping: ['slug' => 'slug'])] Project $project, EntityManagerInterface $emi):RedirectResponse{
        $submittedToken = $request->request->get('_token');

        if ($this->isCsrfTokenValid('delete' . $project->getSlug(),$submittedToken)){

            $projectService->deleteImages(
                (string) $project->getMImage(),
                (string) $project->getSImage(),
                $this->getParameter('projects_uploads_directory'),
            );
            $projectService->deleteGalleryFiles($project, $this->getParameter('projects_uploads_directory'));

            $slugService->removeRedirects($project);
            $emi->remove($project);
            $emi->flush();

            $this->addFlash('success', 'Projekt byl smazán.');
        } else {
            $this->addFlash('error', 'Neplatný bezpečnostní token, zkuste to prosím znovu.');
        }

        return $this->redirectToRoute('app_admin_project');
    }
}

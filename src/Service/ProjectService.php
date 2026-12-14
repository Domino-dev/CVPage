<?php

namespace App\Service;

use App\Entity\Project;
use App\Entity\ProjectImage;
use Imagine\Gd\Imagine as GdImagine;
use Imagine\Image\Box;
use Imagine\Image\ImageInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class ProjectService
{
    public function createImages(Project $project, ?UploadedFile $mImage, ?UploadedFile $sImage, string $imagesUploadDir): void
    {
        if (!empty($mImage) || !empty($sImage)) {
            $imagine = new GdImagine();
            
            if(!empty($sImage) && $sImage instanceof UploadedFile){
                $sImageName = 's_'.uniqid().'.jpg';
                $sImageImagine = $imagine->open($sImage->getPathname());
                $sImageImagine->thumbnail(new Box(1200, 800), ImageInterface::THUMBNAIL_INSET)
                ->save($imagesUploadDir.'/'.$sImageName,[
                        'jpeg_quality' => 100,
                        'jpeg_progressive' => true
                    ]);
                $project->setSImage($sImageName);
            }

            if(!empty($mImage)){                
                $mImageName = $mImageName = 'm_'.uniqid().'.jpg';
                $mImageImagine = $imagine->open($mImage->getPathname());
                $mImageImagine->thumbnail(new Box(1200, 800), ImageInterface::THUMBNAIL_INSET)
                ->save($imagesUploadDir.'/'.$mImageName,[
                    'jpeg_quality' => 100,
                    'jpeg_progressive' => true
                ]);

                $project->setMImage($mImageName);
            } 
        }
    }

    public function deleteImages(string $mImage, string $sImage, string $imagesUplaodDir){
        if(!empty($mImage)){
            if(file_exists($imagesUplaodDir.'/'.$mImage)){
                unlink($imagesUplaodDir.'/'.$mImage);
            }
        }

        if(!empty($sImage)){
            if(file_exists($imagesUplaodDir.'/'.$sImage)){
                unlink($imagesUplaodDir.'/'.$sImage);
            }
        }
    }

    /**
     * Saves uploaded images to the project gallery (resized to max 1600×1200) and appends them at the end.
     *
     * @param UploadedFile[] $files
     */
    public function addGalleryImages(Project $project, array $files, string $imagesUploadDir): void
    {
        if (!$files) {
            return;
        }

        $imagine = new GdImagine();
        $position = 0;
        foreach ($project->getImages() as $image) {
            $position = max($position, $image->getPosition() + 1);
        }

        foreach ($files as $file) {
            if (!$file instanceof UploadedFile) {
                continue;
            }

            $filename = 'g_'.uniqid().'.jpg';
            $imagine->open($file->getPathname())
                ->thumbnail(new Box(1600, 1200), ImageInterface::THUMBNAIL_INSET)
                ->save($imagesUploadDir.'/'.$filename, [
                    'jpeg_quality' => 90,
                    'jpeg_progressive' => true,
                ]);

            $project->addImage((new ProjectImage())->setFilename($filename)->setPosition($position++));
        }
    }

    /**
     * Removes an image from the gallery along with its file (the entity is deleted by orphanRemoval on flush).
     */
    public function removeGalleryImage(Project $project, ProjectImage $image, string $imagesUploadDir): void
    {
        $path = $imagesUploadDir.'/'.$image->getFilename();
        if (is_file($path)) {
            unlink($path);
        }

        $project->removeImage($image);
    }

    /**
     * Deletes the files of all gallery images (e.g. before deleting the project).
     */
    public function deleteGalleryFiles(Project $project, string $imagesUploadDir): void
    {
        foreach ($project->getImages() as $image) {
            $path = $imagesUploadDir.'/'.$image->getFilename();
            if (is_file($path)) {
                unlink($path);
            }
        }
    }
}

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
                $this->saveJpegAndWebp(
                    $sImageImagine->thumbnail(new Box(1200, 800), ImageInterface::THUMBNAIL_INSET),
                    $imagesUploadDir.'/'.$sImageName,
                    100,
                );
                $project->setSImage($sImageName);
            }

            if(!empty($mImage)){                
                $mImageName = $mImageName = 'm_'.uniqid().'.jpg';
                $mImageImagine = $imagine->open($mImage->getPathname());
                $this->saveJpegAndWebp(
                    $mImageImagine->thumbnail(new Box(1200, 800), ImageInterface::THUMBNAIL_INSET),
                    $imagesUploadDir.'/'.$mImageName,
                    100,
                );

                $project->setMImage($mImageName);
            } 
        }
    }

    public function deleteImages(string $mImage, string $sImage, string $imagesUplaodDir){
        if(!empty($mImage)){
            $this->deleteImageFile($imagesUplaodDir.'/'.$mImage);
        }

        if(!empty($sImage)){
            $this->deleteImageFile($imagesUplaodDir.'/'.$sImage);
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
            $this->saveJpegAndWebp(
                $imagine->open($file->getPathname())->thumbnail(new Box(1600, 1200), ImageInterface::THUMBNAIL_INSET),
                $imagesUploadDir.'/'.$filename,
                90,
            );

            $project->addImage((new ProjectImage())->setFilename($filename)->setPosition($position++));
        }
    }

    /**
     * Removes an image from the gallery along with its file (the entity is deleted by orphanRemoval on flush).
     */
    public function removeGalleryImage(Project $project, ProjectImage $image, string $imagesUploadDir): void
    {
        $this->deleteImageFile($imagesUploadDir.'/'.$image->getFilename());

        $project->removeImage($image);
    }

    /**
     * Deletes the files of all gallery images (e.g. before deleting the project).
     */
    public function deleteGalleryFiles(Project $project, string $imagesUploadDir): void
    {
        foreach ($project->getImages() as $image) {
            $this->deleteImageFile($imagesUploadDir.'/'.$image->getFilename());
        }
    }

    /**
     * Saves the image as a JPEG and next to it a smaller WebP copy with the same name
     * (s_abc.jpg → s_abc.webp), which templates serve via <picture> (see the webp_asset() Twig function).
     */
    private function saveJpegAndWebp(ImageInterface $image, string $jpegPath, int $jpegQuality): void
    {
        $image->save($jpegPath, [
            'jpeg_quality' => $jpegQuality,
            'jpeg_progressive' => true,
        ]);

        $image->save(WebpConverter::webpPath($jpegPath), [
            'webp_quality' => WebpConverter::QUALITY,
        ]);
    }

    /**
     * Deletes an image file together with its WebP copy.
     */
    private function deleteImageFile(string $path): void
    {
        foreach ([$path, WebpConverter::webpPath($path)] as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
    }
}

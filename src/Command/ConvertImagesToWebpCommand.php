<?php

namespace App\Command;

use App\Service\WebpConverter;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Finder\Finder;

/**
 * Generates missing or outdated WebP copies of images in public/images
 * (e.g. after deploy or after replacing me.jpg via FTP). New project uploads get them automatically.
 */
#[AsCommand(name: 'app:images:webp', description: 'Creates WebP copies of JPEG/PNG images in public/images')]
class ConvertImagesToWebpCommand extends Command
{
    public function __construct(
        private WebpConverter $converter,
        #[Autowire('%kernel.project_dir%/public/images')]
        private string $imagesDir,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('force', 'f', InputOption::VALUE_NONE, 'Regenerate even up-to-date WebP copies');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        if (!is_dir($this->imagesDir)) {
            $io->warning('Folder '.$this->imagesDir.' does not exist.');

            return Command::SUCCESS;
        }

        $files = (new Finder())->files()->in($this->imagesDir)->name('/\.(jpe?g|png)$/i');
        $created = $skipped = $failed = 0;

        foreach ($files as $file) {
            try {
                $this->converter->convert($file->getPathname(), (bool) $input->getOption('force')) ? $created++ : $skipped++;
            } catch (\Throwable $e) {
                $failed++;
                $io->error($file->getRelativePathname().': '.$e->getMessage());
            }
        }

        $io->success(sprintf('Created: %d, up to date: %d, failed: %d', $created, $skipped, $failed));

        return $failed ? Command::FAILURE : Command::SUCCESS;
    }
}

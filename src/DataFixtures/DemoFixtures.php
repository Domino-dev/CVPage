<?php

namespace App\DataFixtures;

use App\Entity\Experience;
use App\Entity\Profile;
use App\Entity\Project;
use App\Entity\ProjectImage;
use App\Entity\Skill;
use App\Entity\SkillCategory;
use App\Enum\ProjectType;
use Cocur\Slugify\Slugify;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

/**
 * Random demo data for local development: php bin/console doctrine:fixtures:load
 */
class DemoFixtures extends Fixture
{
    private const SKILL_CATEGORIES = [
        'Backend' => ['PHP', 'Symfony', 'Nette', 'Doctrine', 'REST API', 'Node.js', 'C#', 'ASP.NET'],
        'Frontend' => ['HTML', 'CSS', 'JavaScript', 'TypeScript', 'Twig', 'Stimulus', 'Turbo'],
        'Databáze' => ['MySQL', 'PostgreSQL', 'Redis', 'SQLite'],
        'Nástroje' => ['Git', 'Docker', 'Composer', 'PHPUnit', 'Linux', 'CI/CD'],
    ];

    private const PROJECT_NAMES = [
        'Rezervační systém', 'E-shop s doplňky', 'Firemní intranet', 'Správa skladu', 'Portfolio fotografa',
        'Plánovač tréninků', 'Chatovací aplikace', 'Hra v MonoGame', 'Evidence docházky', 'Blogovací platforma',
    ];

    private const COMPANIES = [
        ['Triumf CZ s.r.o.', 'Junior PHP vývojář'],
        ['WebStudio Praha', 'Full-stack vývojář'],
        ['SPŠ elektrotechnická', 'Studium – Informační technologie'],
        ['Freelance', 'Webový vývojář'],
        ['DataSoft a.s.', 'Stážista – backend'],
    ];

    private const ROLES = ['Backend vývojář', 'Full-stack vývojář', 'Celý projekt sám', 'Vedoucí týmu'];
    private const DURATIONS = ['2 týdny', '1 měsíc', '3 měsíce', 'půl roku', '1 rok'];

    private const SENTENCES = [
        'Aplikace je postavená na frameworku Symfony a využívá Doctrine ORM.',
        'Důraz byl kladen na rychlost načítání a přehledné uživatelské rozhraní.',
        'Součástí projektu je administrace s editorem obsahu a správou obrázků.',
        'Frontend je responzivní a funguje na mobilech i velkých monitorech.',
        'Data se ukládají do MySQL a přístup je chráněn přihlášením.',
        'Projekt jsem navrhoval od databázového modelu až po nasazení na server.',
        'Kód je pokrytý testy a nasazuje se automaticky přes CI/CD.',
        'Spolupracoval jsem v týmu se dvěma dalšími vývojáři a grafikem.',
    ];

    public function load(ObjectManager $manager): void
    {
        $slugify = new Slugify();
        $now = new \DateTime();

        $profile = (new Profile())
            ->setFirstName('Dominik')
            ->setLastName('Štěpánek')
            ->setLocation('Praha, Česko')
            ->setPosition('PHP / Symfony vývojář')
            ->setEmail('domino.st@seznam.cz')
            ->setOpenToWork(true)
            ->setShortDescription('Baví mě stavět rychlé a přehledné webové aplikace.')
            ->setLongDescription('<p>'.implode(' ', $this->pick(self::SENTENCES, 3)).'</p>')
            ->setCreated($now);
        $manager->persist($profile);

        $position = 1;
        foreach (self::SKILL_CATEGORIES as $categoryName => $skills) {
            $category = (new SkillCategory())
                ->setName($categoryName)
                ->setPosition($position++)
                ->setCreated($now);

            foreach ($skills as $skillName) {
                $category->addSkill((new Skill())->setName($skillName)->setCreated($now));
            }
            $manager->persist($category);
        }

        $images = array_map('basename', glob(__DIR__.'/../../public/images/projects/*.jpg') ?: []);
        $sImages = array_values(array_filter($images, fn (string $f) => str_starts_with($f, 's_'))) ?: ['placeholder.jpg'];
        $mImages = array_values(array_filter($images, fn (string $f) => str_starts_with($f, 'm_'))) ?: ['placeholder.jpg'];
        $galleryImages = array_values(array_filter($images, fn (string $f) => str_starts_with($f, 'g_')));
        $allSkills = array_merge(...array_values(self::SKILL_CATEGORIES));

        foreach ($this->pick(self::PROJECT_NAMES, 6) as $i => $name) {
            $project = (new Project())
                ->setName($name)
                ->setSlug($slugify->slugify($name).'-'.($i + 1))
                ->setShortDescription($this->pick(self::SENTENCES, 1)[0])
                ->setLongDescription($this->paragraphs(4))
                ->setType(ProjectType::cases()[array_rand(ProjectType::cases())])
                ->setSkills(implode(';', $this->pick($allSkills, random_int(2, 5))))
                ->setSImage($sImages[array_rand($sImages)])
                ->setMImage($mImages[array_rand($mImages)])
                ->setIsEnabled(true)
                ->setDate(new \DateTime(sprintf('-%d months', random_int(1, 60))))
                ->setRole(self::ROLES[array_rand(self::ROLES)])
                ->setDuration(self::DURATIONS[array_rand(self::DURATIONS)])
                ->setCreated($now);
            // some projects without links and gallery, so that state is visible too
            if (0 === $i % 2) {
                $project
                    ->setUrl('https://example.com/'.$project->getSlug())
                    ->setRepositoryUrl('https://github.com/example/'.$project->getSlug());
                foreach ($this->pick($galleryImages, min(5, count($galleryImages))) as $position => $file) {
                    $project->addImage((new ProjectImage())->setFilename($file)->setPosition($position));
                }
            }
            $manager->persist($project);
        }

        $year = (int) date('Y');
        foreach (self::COMPANIES as $i => [$company, $role]) {
            $from = $year - 2 * ($i + 1);
            $experience = (new Experience())
                ->setCompany($company)
                ->setPosition($role)
                ->setSlug($slugify->slugify($company).'-'.($i + 1))
                ->setShortDescription($this->pick(self::SENTENCES, 1)[0])
                // the first item is the current job, some intentionally without a detail
                ->setDateFrom(new \DateTime("$from-09-01"))
                ->setDateTo(0 === $i ? null : new \DateTime(($from + random_int(1, 2)).'-06-30'))
                ->setCreated($now);
            if (random_int(0, 2) > 0) {
                $experience->setLongDescription($this->paragraphs(3));
            }
            $manager->persist($experience);
        }

        $manager->flush();
    }

    /**
     * @template T
     * @param list<T> $items
     * @return list<T>
     */
    private function pick(array $items, int $count): array
    {
        shuffle($items);

        return array_slice($items, 0, $count);
    }

    private function paragraphs(int $count): string
    {
        $html = '<h2>O projektu</h2>';
        for ($i = 0; $i < $count; ++$i) {
            $html .= '<p>'.implode(' ', $this->pick(self::SENTENCES, 3)).'</p>';
        }

        return $html.'<ul><li>'.implode('</li><li>', $this->pick(self::SENTENCES, 3)).'</li></ul>';
    }
}

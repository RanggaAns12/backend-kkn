<?php

namespace App\Services;

use App\Repositories\Contracts\AboutSectionRepositoryInterface;
use App\Repositories\Contracts\ArticleRepositoryInterface;
use App\Repositories\Contracts\ClientRepositoryInterface;
use App\Repositories\Contracts\CompanyStatisticRepositoryInterface;
use App\Repositories\Contracts\ContactRepositoryInterface;
use App\Repositories\Contracts\FaqRepositoryInterface;
use App\Repositories\Contracts\HeroSectionRepositoryInterface;
use App\Repositories\Contracts\ProcessRepositoryInterface;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use App\Repositories\Contracts\SettingRepositoryInterface;
use App\Repositories\Contracts\TestimonialRepositoryInterface;
use App\Repositories\Contracts\TimelineRepositoryInterface;
use App\Repositories\Contracts\WhyChooseUsRepositoryInterface;

class LandingPageFacadeService
{
    public function __construct(
        private SettingRepositoryInterface $settingRepo,
        private HeroSectionRepositoryInterface $heroRepo,
        private AboutSectionRepositoryInterface $aboutRepo,
        private ServiceRepositoryInterface $serviceRepo,
        private ProjectRepositoryInterface $projectRepo,
        private WhyChooseUsRepositoryInterface $whyChooseUsRepo,
        private CompanyStatisticRepositoryInterface $companyStatisticRepo,
        private ProcessRepositoryInterface $processRepo,
        private ClientRepositoryInterface $clientRepo,
        private TestimonialRepositoryInterface $testimonialRepo,
        private ArticleRepositoryInterface $articleRepo,
        private FaqRepositoryInterface $faqRepo,
        private ContactRepositoryInterface $contactRepo,
        private TimelineRepositoryInterface $timelineRepo,
        private ThemeService $themeService
    ) {}

    public function getHomeData(): array
    {
        return [
            'nuansa_saat_ini' => $this->themeService->getCurrentTheme(),
            'setting' => $this->settingRepo->getSetting(),
            'hero_sections' => $this->heroRepo->getAll(onlyActive: true),
            'about' => $this->aboutRepo->getAbout(),
            'timelines' => $this->timelineRepo->getAllPaginated(10, onlyActive: true)->items(),
            'services' => $this->serviceRepo->getAllPaginated(perPage: 6, onlyActive: true),
            'projects' => $this->projectRepo->getAllPaginated(6),
            'why_choose_us' => $this->whyChooseUsRepo->getAllPaginated(10)->items(),
            'statistics' => $this->companyStatisticRepo->getAllPaginated(4)->items(),
            'processes' => $this->processRepo->getAllPaginated(10)->items(),
            'clients' => $this->clientRepo->getAllPaginated(12)->items(),
            'testimonials' => $this->testimonialRepo->getAllPaginated(6)->items(),
            'articles' => $this->articleRepo->getAllPaginated(3)->items(),
            'faq' => $this->faqRepo->getAllPaginated(10, onlyActive: true)->items(),
            'contact' => $this->contactRepo->getContact(),
        ];
    }
}

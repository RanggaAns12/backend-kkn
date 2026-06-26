<?php

namespace App\Providers;

use App\Repositories\Contracts\AboutSectionRepositoryInterface;
// Import semua Interface
use App\Repositories\Contracts\ArticleCategoryRepositoryInterface;
use App\Repositories\Contracts\ArticleRepositoryInterface;
use App\Repositories\Contracts\ClientRepositoryInterface;
use App\Repositories\Contracts\CompanyGalleryRepositoryInterface;
use App\Repositories\Contracts\CompanyStatisticRepositoryInterface;
use App\Repositories\Contracts\CompanyStoryRepositoryInterface;
use App\Repositories\Contracts\ContactMessageRepositoryInterface;
// Import semua Implementasi
use App\Repositories\Contracts\ContactRepositoryInterface;
use App\Repositories\Contracts\CoreValueRepositoryInterface;
use App\Repositories\Contracts\FaqRepositoryInterface;
use App\Repositories\Contracts\FeatureListRepositoryInterface;
use App\Repositories\Contracts\FooterRepositoryInterface;
use App\Repositories\Contracts\GeneralSettingRepositoryInterface;
use App\Repositories\Contracts\HeroSectionRepositoryInterface;
use App\Repositories\Contracts\MediaFolderRepositoryInterface;
use App\Repositories\Contracts\MediaLibraryRepositoryInterface;
use App\Repositories\Contracts\MissionRepositoryInterface;
use App\Repositories\Contracts\NavigationMenuRepositoryInterface;
use App\Repositories\Contracts\NewsletterSubscriberRepositoryInterface;
use App\Repositories\Contracts\ProcessRepositoryInterface;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use App\Repositories\Contracts\RelatedArticleRepositoryInterface;
use App\Repositories\Contracts\SeoRepositoryInterface;
use App\Repositories\Contracts\SeoServiceRepositoryInterface;
use App\Repositories\Contracts\ServiceCategoryRepositoryInterface;
use App\Repositories\Contracts\ServiceGalleryRepositoryInterface;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use App\Repositories\Contracts\SettingRepositoryInterface;
use App\Repositories\Contracts\SocialMediaRepositoryInterface;
use App\Repositories\Contracts\TagRepositoryInterface;
use App\Repositories\Contracts\TestimonialRepositoryInterface;
use App\Repositories\Contracts\TimelineRepositoryInterface;
use App\Repositories\Contracts\VisionRepositoryInterface;
use App\Repositories\Contracts\WhyChooseUsRepositoryInterface;
use App\Repositories\Eloquent\AboutSectionRepository;
use App\Repositories\Eloquent\ArticleCategoryRepository;
use App\Repositories\Eloquent\ArticleRepository;
use App\Repositories\Eloquent\ClientRepository;
use App\Repositories\Eloquent\CompanyGalleryRepository;
use App\Repositories\Eloquent\CompanyStatisticRepository;
use App\Repositories\Eloquent\CompanyStoryRepository;
use App\Repositories\Eloquent\ContactMessageRepository;
use App\Repositories\Eloquent\ContactRepository;
use App\Repositories\Eloquent\CoreValueRepository;
use App\Repositories\Eloquent\FaqRepository;
use App\Repositories\Eloquent\FeatureListRepository;
use App\Repositories\Eloquent\FooterRepository;
use App\Repositories\Eloquent\GeneralSettingRepository;
use App\Repositories\Eloquent\HeroSectionRepository;
use App\Repositories\Eloquent\MediaFolderRepository;
use App\Repositories\Eloquent\MediaLibraryRepository;
use App\Repositories\Eloquent\MissionRepository;
use App\Repositories\Eloquent\NavigationMenuRepository;
use App\Repositories\Eloquent\NewsletterSubscriberRepository;
use App\Repositories\Eloquent\ProcessRepository;
use App\Repositories\Eloquent\ProjectRepository;
use App\Repositories\Eloquent\RelatedArticleRepository;
use App\Repositories\Eloquent\SeoRepository;
use App\Repositories\Eloquent\SeoServiceRepository;
use App\Repositories\Eloquent\ServiceCategoryRepository;
use App\Repositories\Eloquent\ServiceGalleryRepository;
use App\Repositories\Eloquent\ServiceRepository;
use App\Repositories\Eloquent\SettingRepository;
use App\Repositories\Eloquent\SocialMediaRepository;
use App\Repositories\Eloquent\TagRepository;
use App\Repositories\Eloquent\TestimonialRepository;
use App\Repositories\Eloquent\TimelineRepository;
use App\Repositories\Eloquent\VisionRepository;
use App\Repositories\Eloquent\WhyChooseUsRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(HeroSectionRepositoryInterface::class, HeroSectionRepository::class);
        $this->app->bind(ServiceRepositoryInterface::class, ServiceRepository::class);
        $this->app->bind(SettingRepositoryInterface::class, SettingRepository::class);
        $this->app->bind(AboutSectionRepositoryInterface::class, AboutSectionRepository::class);
        $this->app->bind(ContactRepositoryInterface::class, ContactRepository::class);
        $this->app->bind(ContactMessageRepositoryInterface::class, ContactMessageRepository::class);
        $this->app->bind(ProjectRepositoryInterface::class, ProjectRepository::class);
        $this->app->bind(WhyChooseUsRepositoryInterface::class, WhyChooseUsRepository::class);
        $this->app->bind(CompanyStatisticRepositoryInterface::class, CompanyStatisticRepository::class);
        $this->app->bind(ProcessRepositoryInterface::class, ProcessRepository::class);
        $this->app->bind(ClientRepositoryInterface::class, ClientRepository::class);
        $this->app->bind(TestimonialRepositoryInterface::class, TestimonialRepository::class);
        $this->app->bind(FaqRepositoryInterface::class, FaqRepository::class);
        $this->app->bind(CompanyStoryRepositoryInterface::class, CompanyStoryRepository::class);
        $this->app->bind(VisionRepositoryInterface::class, VisionRepository::class);
        $this->app->bind(MissionRepositoryInterface::class, MissionRepository::class);
        $this->app->bind(TimelineRepositoryInterface::class, TimelineRepository::class);
        $this->app->bind(CoreValueRepositoryInterface::class, CoreValueRepository::class);
        $this->app->bind(CompanyGalleryRepositoryInterface::class, CompanyGalleryRepository::class);
        $this->app->bind(ServiceCategoryRepositoryInterface::class, ServiceCategoryRepository::class);
        $this->app->bind(FeatureListRepositoryInterface::class, FeatureListRepository::class);
        $this->app->bind(ServiceGalleryRepositoryInterface::class, ServiceGalleryRepository::class);
        $this->app->bind(SeoServiceRepositoryInterface::class, SeoServiceRepository::class);
        $this->app->bind(ArticleCategoryRepositoryInterface::class, ArticleCategoryRepository::class);
        $this->app->bind(TagRepositoryInterface::class, TagRepository::class);
        $this->app->bind(ArticleRepositoryInterface::class, ArticleRepository::class);
        $this->app->bind(RelatedArticleRepositoryInterface::class, RelatedArticleRepository::class);
        $this->app->bind(NewsletterSubscriberRepositoryInterface::class, NewsletterSubscriberRepository::class);
        $this->app->bind(MediaFolderRepositoryInterface::class, MediaFolderRepository::class);
        $this->app->bind(MediaLibraryRepositoryInterface::class, MediaLibraryRepository::class);
        $this->app->bind(GeneralSettingRepositoryInterface::class, GeneralSettingRepository::class);
        $this->app->bind(SeoRepositoryInterface::class, SeoRepository::class);
        $this->app->bind(SocialMediaRepositoryInterface::class, SocialMediaRepository::class);
        $this->app->bind(FooterRepositoryInterface::class, FooterRepository::class);
        $this->app->bind(NavigationMenuRepositoryInterface::class, NavigationMenuRepository::class);

    }

    public function boot(): void
    {
        //
    }
}

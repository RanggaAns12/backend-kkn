<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Import semua Interface
use App\Repositories\Contracts\HeroSectionRepositoryInterface;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use App\Repositories\Contracts\SettingRepositoryInterface;
use App\Repositories\Contracts\AboutSectionRepositoryInterface;
use App\Repositories\Contracts\ContactRepositoryInterface;
use App\Repositories\Contracts\ContactMessageRepositoryInterface;

// Import semua Implementasi
use App\Repositories\Eloquent\HeroSectionRepository;
use App\Repositories\Eloquent\ServiceRepository;
use App\Repositories\Eloquent\SettingRepository;
use App\Repositories\Eloquent\AboutSectionRepository;
use App\Repositories\Eloquent\ContactRepository;
use App\Repositories\Eloquent\ContactMessageRepository;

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
    }

    public function boot(): void
    {
        //
    }
}
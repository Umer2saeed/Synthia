<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Observers\CategoryObserver;
use App\Observers\PostObserver;
use App\Observers\TagObserver;
use App\Services\BadgeService;
use App\Services\CacheService;
use App\Services\ImageOptimizationService;
use App\Services\MediaService;
use App\Services\OgImageService;
use App\Services\PostViewService;
use App\Services\RevisionService;
use App\Services\SanitizationService;
use App\Services\SchemaService;
use App\Services\SettingsService;
use App\Services\SpamFilterService;
use App\Services\TrendingService;
use App\Services\TwoFactorService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Queue\Events\JobProcessed;
use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(PostViewService::class);

        // Input Sanitization Service
        $this->app->singleton(SanitizationService::class);
        // CacheService
        $this->app->singleton(CacheService::class);

        $this->app->singleton(ImageManager::class, function () {
            return new ImageManager(new GdDriver());
        });

        $this->app->singleton(BadgeService::class);

        // Register our services as singletons
        $this->app->singleton(ImageOptimizationService::class);

        $this->app->singleton(RevisionService::class);

        $this->app->singleton(OgImageService::class);

        $this->app->singleton(SchemaService::class);

        $this->app->singleton(TrendingService::class);

        $this->app->singleton(MediaService::class);

        $this->app->singleton(SpamFilterService::class);

        $this->app->singleton(TwoFactorService::class);

        $this->app->singleton(SettingsService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //Logging slow queries
        if (app()->isLocal()) {
            \DB::listen(function ($query) {
                if ($query->time > 50) {
                    \Log::warning('[slow-query] ' . round($query->time) . ' ms: ' . $query->sql);
                }
            });
        }

        // Paginator
        Paginator::useTailwind();
        Paginator::defaultView('vendor.pagination.tailwind');
        Paginator::defaultSimpleView('vendor.pagination.simple-tailwind');


       // Register Email Layout as a Blade Component
        Blade::anonymousComponentPath(resource_path('views/emails'), 'emails');

        // Observers
        Post::observe(PostObserver::class);
        Category::observe(CategoryObserver::class);
        Tag::observe(TagObserver::class);

        // Queues
        Queue::before(function (JobProcessing $event) {
            Log::info('Queue: job starting', [
                'job'        => $event->job->resolveName(),
                'queue'      => $event->job->getQueue(),
                'attempt'    => $event->job->attempts(),
            ]);
        });

        Queue::after(function (JobProcessed $event) {
            Log::info('Queue: job completed', [
                'job'   => $event->job->resolveName(),
                'queue' => $event->job->getQueue(),
            ]);
        });

        Queue::failing(function (JobFailed $event) {
            Log::error('Queue: job failed permanently', [
                'job'       => $event->job->resolveName(),
                'queue'     => $event->job->getQueue(),
                'exception' => $event->exception->getMessage(),
            ]);
        });


        // Use the site name and tagline from Settings everywhere config('app.name') is used:
        // page titles, SEO tags, PDF exports, the 2FA app label, email sender name, RSS feed...
        try {
            $siteSettings = app(\App\Services\SettingsService::class);

            if ($siteName = $siteSettings->get('site_name')) {
                config(['app.name' => $siteName, 'mail.from.name' => $siteName]);
            }

            config(['app.tagline' => $siteSettings->get('site_tagline') ?: '']);
        } catch (\Throwable $e) {
            // The settings table does not exist yet (fresh install, migrating): keep APP_NAME from .env.
        }
    }
}

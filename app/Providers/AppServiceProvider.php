<?php

namespace App\Providers;

use App\Observers\AuditObserver;
use App\Models\Page;
use App\Models\Post;
use App\Models\Formation;
use App\Models\Event;
use App\Models\Testimonial;
use App\Models\Document;
use App\Models\Gallery;
use App\Models\Partner;
use App\Models\Category;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Register audit observers
        Page::observe(AuditObserver::class);
        Post::observe(AuditObserver::class);
        Formation::observe(AuditObserver::class);
        Event::observe(AuditObserver::class);
        Testimonial::observe(AuditObserver::class);
        Document::observe(AuditObserver::class);
        Gallery::observe(AuditObserver::class);
        Partner::observe(AuditObserver::class);
        Category::observe(AuditObserver::class);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Formation;
use App\Models\Post;
use App\Models\Event;
use App\Models\Testimonial;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class ApiController extends Controller
{
    /**
     * Get all pages.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function pages(): JsonResponse
    {
        $pages = Page::where('status', true)->get(['id', 'title', 'slug', 'content']);
        
        return response()->json([
            'success' => true,
            'data' => $pages
        ]);
    }

    /**
     * Get all formations.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function formations(): JsonResponse
    {
        $formations = Formation::where('status', true)->get(['id', 'title', 'description', 'duration', 'level']);
        
        return response()->json([
            'success' => true,
            'data' => $formations
        ]);
    }

    /**
     * Get all posts with categories.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function posts(): JsonResponse
    {
        $posts = Post::with('category:id,name')
            ->where('status', true)
            ->latest()
            ->get(['id', 'title', 'excerpt', 'content', 'category_id', 'created_at']);
        
        return response()->json([
            'success' => true,
            'data' => $posts
        ]);
    }

    /**
     * Get upcoming events.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function events(): JsonResponse
    {
        $events = Event::active()
            ->upcoming()
            ->orderBy('start_date')
            ->get(['id', 'title', 'description', 'start_date', 'end_date', 'location', 'image']);
        
        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }

    /**
     * Get testimonials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function testimonials(): JsonResponse
    {
        $testimonials = Testimonial::active()
            ->latest()
            ->get(['id', 'name', 'position', 'company', 'content', 'rating', 'image']);
        
        return response()->json([
            'success' => true,
            'data' => $testimonials
        ]);
    }

    /**
     * Get documents.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function documents(): JsonResponse
    {
        $documents = Document::active()
            ->latest()
            ->get(['id', 'title', 'description', 'category', 'file_name', 'file_size', 'download_count']);
        
        return response()->json([
            'success' => true,
            'data' => $documents
        ]);
    }

    /**
     * Search across all content.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(Request $request): JsonResponse
    {
        $query = $request->get('q');
        
        if (empty($query)) {
            return response()->json([
                'success' => false,
                'message' => 'Search query is required'
            ], 400);
        }

        $results = [];
        
        // Search in pages
        $pages = Page::where('status', true)
            ->where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                  ->orWhere('content', 'LIKE', "%{$query}%");
            })
            ->get(['id', 'title', 'slug'])
            ->map(function ($page) {
                return [
                    'type' => 'page',
                    'title' => $page->title,
                    'url' => route($page->slug),
                    'description' => Str::limit(strip_tags($page->content), 100)
                ];
            });

        // Search in formations
        $formations = Formation::where('status', true)
            ->where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%");
            })
            ->get(['id', 'title', 'description'])
            ->map(function ($formation) {
                return [
                    'type' => 'formation',
                    'title' => $formation->title,
                    'url' => route('formations'),
                    'description' => Str::limit(strip_tags($formation->description), 100)
                ];
            });

        // Search in posts
        $posts = Post::with('category:id,name')
            ->where('status', true)
            ->where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                  ->orWhere('content', 'LIKE', "%{$query}%");
            })
            ->get(['id', 'title', 'excerpt', 'category_id'])
            ->map(function ($post) {
                return [
                    'type' => 'post',
                    'title' => $post->title,
                    'url' => route('blog'),
                    'description' => $post->excerpt ?? Str::limit(strip_tags($post->content), 100),
                    'category' => $post->category->name ?? null
                ];
            });

        $results = $pages->concat($formations)->concat($posts);

        return response()->json([
            'success' => true,
            'data' => $results,
            'total' => $results->count()
        ]);
    }

    /**
     * Get site statistics.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function stats(): JsonResponse
    {
        $stats = [
            'formations' => Formation::where('status', true)->count(),
            'posts' => Post::where('status', true)->count(),
            'events' => Event::active()->upcoming()->count(),
            'testimonials' => Testimonial::active()->count(),
            'documents' => Document::active()->count(),
        ];
        
        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get navigation menu.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function navigation(): JsonResponse
    {
        $navigation = [
            [
                'name' => __('messages.navigation.home'),
                'url' => route('home'),
                'slug' => 'home'
            ],
            [
                'name' => __('messages.navigation.about'),
                'url' => route('about'),
                'slug' => 'about'
            ],
            [
                'name' => __('messages.navigation.formations'),
                'url' => route('formations'),
                'slug' => 'formations'
            ],
            [
                'name' => __('messages.navigation.admissions'),
                'url' => route('admissions'),
                'slug' => 'admissions'
            ],
            [
                'name' => __('messages.navigation.blog'),
                'url' => route('blog'),
                'slug' => 'blog'
            ],
            [
                'name' => __('messages.navigation.gallery'),
                'url' => route('galerie'),
                'slug' => 'gallery'
            ],
            [
                'name' => __('messages.navigation.contact'),
                'url' => route('contact'),
                'slug' => 'contact'
            ],
        ];
        
        return response()->json([
            'success' => true,
            'data' => $navigation
        ]);
    }
}

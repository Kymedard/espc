<?php

namespace App\Http\Controllers;

use App\Models\SearchIndex;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Display search results.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (empty($query)) {
            return back()->with('error', 'Veuillez entrer un terme de recherche.');
        }

        $results = SearchIndex::search($query)
            ->paginate(10);

        return view('search.results', compact('results', 'query'));
    }

    /**
     * API endpoint for AJAX search.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function apiSearch(Request $request)
    {
        $query = $request->get('q');
        
        if (empty($query)) {
            return response()->json(['results' => []]);
        }

        $results = SearchIndex::search($query)
            ->take(5)
            ->get();

        return response()->json([
            'results' => $results->map(function ($result) {
                return [
                    'title' => $result->title,
                    'content' => str_limit(strip_tags($result->content), 150),
                    'url' => $result->url,
                    'type' => $result->searchable_type
                ];
            })
        ]);
    }

    /**
     * Rebuild search index.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function rebuildIndex()
    {
        // Clear existing index
        SearchIndex::truncate();

        // Index pages
        foreach (\App\Models\Page::all() as $page) {
            SearchIndex::create([
                'searchable_type' => 'page',
                'searchable_id' => $page->id,
                'title' => $page->title,
                'content' => $page->content,
                'url' => route($page->slug),
                'meta' => ['type' => 'page']
            ]);
        }

        // Index formations
        foreach (\App\Models\Formation::all() as $formation) {
            SearchIndex::create([
                'searchable_type' => 'formation',
                'searchable_id' => $formation->id,
                'title' => $formation->title,
                'content' => $formation->description,
                'url' => route('formations'),
                'meta' => ['type' => 'formation', 'duration' => $formation->duration]
            ]);
        }

        // Index posts
        foreach (\App\Models\Post::with('category')->get() as $post) {
            SearchIndex::create([
                'searchable_type' => 'post',
                'searchable_id' => $post->id,
                'title' => $post->title,
                'content' => $post->content,
                'url' => route('blog'),
                'meta' => ['type' => 'post', 'category' => $post->category->name]
            ]);
        }

        return back()->with('success', 'Index de recherche reconstruit avec succès.');
    }
}

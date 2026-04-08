<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Formation;
use App\Models\Post;
use App\Models\Gallery;
use App\Models\Partner;

class PageController extends Controller
{
    public function home()
    {
        $page = Page::where('slug', 'home')->first();
        $formations = Formation::latest()->take(3)->get();
        $recentPosts = Post::where('status', true)->latest()->take(3)->get();
        
        return view('welcome', compact('page', 'formations', 'recentPosts'));
    }

    public function about()
    {
        $page = Page::where('slug', 'about')->first();
        return view('pages.about', compact('page'));
    }

    public function formations()
    {
        $page = Page::where('slug', 'formations')->first();
        $formations = Formation::all();
        return view('pages.formations', compact('page', 'formations'));
    }

    public function admissions()
    {
        $page = Page::where('slug', 'admissions')->first();
        return view('pages.admissions', compact('page'));
    }

    public function submitAdmission(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'current_level' => 'required|string|max:50',
            'target_formation' => 'required|string|max:100',
            'message' => 'nullable|string',
        ]);

        Admission::create([
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'current_level' => $validated['current_level'],
            'target_formation' => $validated['target_formation'],
            'message' => $validated['message'],
            'status' => 'pending'
        ]);

        return back()->with('success', 'Votre candidature a été envoyée avec succès !');
    }

    public function actualites()
    {
        $page = Page::where('slug', 'actualites')->first();
        $posts = Post::where('status', true)->with('category')->latest()->paginate(6);
        return view('pages.actualites', compact('page', 'posts'));
    }

    public function blog()
    {
        $page = Page::where('slug', 'blog')->first();
        $posts = Post::where('status', true)->with('category')->latest()->paginate(6);
        return view('pages.blog', compact('page', 'posts'));
    }

    public function galerie()
    {
        $page = Page::where('slug', 'galerie')->first();
        $galleryItems = Gallery::where('status', true)->latest()->get();
        $categories = ['Campus', 'Événements', 'Vie Étudiante', 'Projets'];
        
        return view('pages.galerie', compact('page', 'galleryItems', 'categories'));
    }

    public function contact()
    {
        $page = Page::where('slug', 'contact')->first();
        return view('pages.contact', compact('page'));
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Logic for contact submission can go here (saving or email)
        
        return back()->with('success', 'Votre message a été envoyé avec succès !');
    }

    public function vieAcademique()
    {
        $page = Page::where('slug', 'vie-academique')->first();
        return view('pages.vie-academique', compact('page'));
    }

    public function partenaires()
    {
        $page = Page::where('slug', 'partenaires')->first();
        $partners = Partner::latest()->get();
        return view('pages.partenaires', compact('page', 'partners'));
    }

    public function team()
    {
        $page = Page::where('slug', 'equipe')->first();
        $teamMembers = \App\Models\TeamMember::active()->ordered()->get();
        return view('pages.team', compact('page', 'teamMembers'));
    }
}

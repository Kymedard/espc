<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Admission;
use App\Models\Formation;
use App\Models\Page;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Partner;
use App\Models\TeamMember;

class AdminController extends Controller
{
    public function dashboard()
    {
        $postsCount = Post::count();
        $admissionsCount = Admission::count();
        $formationsCount = Formation::count();
        $pagesCount = Page::count();
        $galleryCount = Gallery::count();
        
        $recentAdmissions = Admission::latest()->take(5)->get();
        
        return view('admin.dashboard', compact('postsCount', 'admissionsCount', 'formationsCount', 'pagesCount', 'galleryCount', 'recentAdmissions'));
    }

    // Gestion des Pages
    public function pages()
    {
        $pages = Page::latest()->get();
        return view('admin.pages.index', compact('pages'));
    }

    public function createPage()
    {
        return view('admin.pages.create');
    }

    public function storePage(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:pages,slug',
            'content' => 'nullable|string',
            'meta_description' => 'nullable|string|max:255',
            'status' => 'boolean',
        ]);

        Page::create($validated);
        return redirect()->route('admin.pages')->with('success', 'Page créée avec succès');
    }

    public function editPage($id)
    {
        $page = Page::findOrFail($id);
        return view('admin.pages.edit', compact('page'));
    }

    public function updatePage(Request $request, $id)
    {
        $page = Page::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'meta_description' => 'nullable|string|max:255',
            'status' => 'boolean',
        ]);

        $page->update($validated);
        return redirect()->route('admin.pages')->with('success', 'Page mise à jour');
    }

    public function deletePage($id)
    {
        $page = Page::findOrFail($id);
        $page->delete();
        return redirect()->route('admin.pages')->with('success', 'Page supprimée');
    }

    // Gestion des Formations
    public function formations()
    {
        $formations = Formation::all();
        return view('admin.formations.index', compact('formations'));
    }

    public function createFormation()
    {
        return view('admin.formations.create');
    }

    public function storeFormation(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:formations,slug',
            'description' => 'required|string',
            'duration' => 'required|string',
            'level' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('formations', 'public');
            $validated['image'] = '/storage/' . $imagePath;
        }

        Formation::create($validated);
        return redirect()->route('admin.formations')->with('success', 'Formation créée avec succès');
    }

    public function editFormation($id)
    {
        $formation = Formation::findOrFail($id);
        return view('admin.formations.edit', compact('formation'));
    }

    public function updateFormation(Request $request, $id)
    {
        $formation = Formation::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'required|string',
            'level' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('formations', 'public');
            $validated['image'] = '/storage/' . $imagePath;
        }

        $formation->update($validated);
        return redirect()->route('admin.formations')->with('success', 'Formation mise à jour avec succès');
    }

    public function deleteFormation($id)
    {
        $formation = Formation::findOrFail($id);
        $formation->delete();
        return redirect()->route('admin.formations')->with('success', 'Formation supprimée');
    }

    // Gestion des Actualités (Blog)
    public function posts()
    {
        $posts = Post::with('category')->latest()->get();
        return view('admin.posts.index', compact('posts'));
    }

    public function createPost()
    {
        $categories = Category::all();
        return view('admin.posts.create', compact('categories'));
    }

    public function storePost(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:posts,slug',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'status' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blog', 'public');
            $validated['image'] = '/storage/' . $imagePath;
        }

        Post::create($validated);
        return redirect()->route('admin.posts')->with('success', 'Article créé avec succès');
    }

    public function editPost($id)
    {
        $post = Post::findOrFail($id);
        $categories = Category::all();
        return view('admin.posts.edit', compact('post', 'categories'));
    }

    public function updatePost(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'status' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('blog', 'public');
            $validated['image'] = '/storage/' . $imagePath;
        }

        $post->update($validated);
        return redirect()->route('admin.posts')->with('success', 'Article mis à jour avec succès');
    }

    public function deletePost($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return redirect()->route('admin.posts')->with('success', 'Article supprimé');
    }

    // Gestion des Partenaires
    public function partners()
    {
        $partners = Partner::latest()->paginate(10);
        return view('admin.partners', compact('partners'));
    }

    public function createPartner()
    {
        return view('admin.partners.create');
    }

    public function storePartner(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'link' => 'nullable|url|max:255',
        ]);

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('partners', 'public');
            $validated['logo'] = $logoPath;
        }

        Partner::create($validated);
        return redirect()->route('admin.partners')->with('success', 'Partenaire créé avec succès');
    }

    public function editPartner($id)
    {
        $partner = Partner::findOrFail($id);
        return view('admin.partners.edit', compact('partner'));
    }

    public function updatePartner(Request $request, $id)
    {
        $partner = Partner::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'link' => 'nullable|url|max:255',
        ]);

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('partners', 'public');
            $validated['logo'] = $logoPath;
        }

        $partner->update($validated);
        return redirect()->route('admin.partners')->with('success', 'Partenaire mis à jour avec succès');
    }

    public function deletePartner($id)
    {
        $partner = Partner::findOrFail($id);
        $partner->delete();
        return redirect()->route('admin.partners')->with('success', 'Partenaire supprimé avec succès');
    }

    // Gestion des Catégories
    public function categories()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:categories,slug',
        ]);

        Category::create($validated);
        return redirect()->route('admin.categories')->with('success', 'Catégorie créée');
    }

    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);
        if ($category->posts()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer une catégorie contenant des articles');
        }
        $category->delete();
        return redirect()->route('admin.categories')->with('success', 'Catégorie supprimée');
    }

    // Gestion de la Galerie
    public function gallery()
    {
        $items = Gallery::latest()->get();
        return view('admin.gallery.index', compact('items'));
    }

    public function createGallery()
    {
        return view('admin.gallery.create');
    }

    public function storeGallery(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:photo,video',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'media_url' => 'nullable|string',
            'category' => 'required|string',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('gallery', 'public');
            $validated['media_url'] = '/storage/' . $imagePath;
        }

        Gallery::create($validated);
        return redirect()->route('admin.gallery')->with('success', 'Média ajouté à la galerie');
    }

    public function deleteGallery($id)
    {
        $item = Gallery::findOrFail($id);
        $item->delete();
        return redirect()->route('admin.gallery')->with('success', 'Média supprimé');
    }

    // Gestion des Admissions
    public function admissions()
    {
        $admissions = Admission::latest()->paginate(10);
        return view('admin.admissions', compact('admissions'));
    }

    public function updateAdmissionStatus($id, $status)
    {
        $admission = Admission::findOrFail($id);
        if (in_array($status, ['accepted', 'rejected', 'pending'])) {
            $admission->update(['status' => $status]);
            return back()->with('success', 'Status de l\'admission mis à jour');
        }
        return back()->with('error', 'Status invalide');
    }

    public function deleteAdmission($id)
    {
        $admission = Admission::findOrFail($id);
        $admission->delete();
        return back()->with('success', 'Admission supprimée');
    }

    // Team Members Management
    public function team()
    {
        $teamMembers = TeamMember::active()->ordered()->get();
        return view('admin.team.index', compact('teamMembers'));
    }

    public function createTeamMember()
    {
        return view('admin.team.create');
    }

    public function storeTeamMember(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'bio' => 'required|string',
            'email' => 'nullable|email|max:255',
            'linkedin' => 'nullable|url|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean'
        ]);

        $data = $request->all();
        
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $photoName = time() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('storage/team'), $photoName);
            $data['photo'] = $photoName;
        }

        $data['order'] = $data['order'] ?? 0;
        $data['is_active'] = $request->has('is_active');

        TeamMember::create($data);
        return redirect()->route('admin.team')->with('success', 'Membre de l\'équipe ajouté avec succès');
    }

    public function editTeamMember($id)
    {
        $teamMember = TeamMember::findOrFail($id);
        return view('admin.team.edit', compact('teamMember'));
    }

    public function updateTeamMember(Request $request, $id)
    {
        $teamMember = TeamMember::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'bio' => 'required|string',
            'email' => 'nullable|email|max:255',
            'linkedin' => 'nullable|url|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean'
        ]);

        $data = $request->all();
        
        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($teamMember->photo) {
                $oldPhotoPath = public_path('storage/team/' . $teamMember->photo);
                if (file_exists($oldPhotoPath)) {
                    unlink($oldPhotoPath);
                }
            }
            
            $photo = $request->file('photo');
            $photoName = time() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('storage/team'), $photoName);
            $data['photo'] = $photoName;
        }

        $data['order'] = $data['order'] ?? 0;
        $data['is_active'] = $request->has('is_active');

        $teamMember->update($data);
        return redirect()->route('admin.team')->with('success', 'Membre de l\'équipe mis à jour avec succès');
    }

    public function deleteTeamMember($id)
    {
        $teamMember = TeamMember::findOrFail($id);
        
        // Delete photo
        if ($teamMember->photo) {
            $photoPath = public_path('storage/team/' . $teamMember->photo);
            if (file_exists($photoPath)) {
                unlink($photoPath);
            }
        }
        
        $teamMember->delete();
        return redirect()->route('admin.team')->with('success', 'Membre de l\'équipe supprimé avec succès');
    }

    public function bulkDeleteTeamMembers(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'required|integer|exists:team_members,id'
        ]);

        $ids = $request->ids;
        $teamMembers = TeamMember::whereIn('id', $ids)->get();

        foreach ($teamMembers as $teamMember) {
            // Delete photo
            if ($teamMember->photo) {
                $photoPath = public_path('storage/team/' . $teamMember->photo);
                if (file_exists($photoPath)) {
                    unlink($photoPath);
                }
            }
            $teamMember->delete();
        }

        return redirect()->route('admin.team')->with('success', count($teamMembers) . ' membre(s) de l\'équipe supprimé(s) avec succès');
    }

    public function exportTeamMembers(Request $request)
    {
        $teamMembers = TeamMember::query();
        
        // Apply filters if provided
        if ($request->has('ids')) {
            $ids = explode(',', $request->ids);
            $teamMembers->whereIn('id', $ids);
        }
        
        $teamMembers = $teamMembers->get();
        
        $csv = [];
        $csv[] = ['Nom', 'Position', 'Email', 'LinkedIn', 'Ordre', 'Statut', 'Biographie', 'Créé le', 'Modifié le'];
        
        foreach ($teamMembers as $member) {
            $csv[] = [
                $member->name,
                $member->position,
                $member->email ?? '',
                $member->linkedin ?? '',
                $member->order,
                $member->is_active ? 'Actif' : 'Inactif',
                str_replace(["\r", "\n"], " ", $member->bio),
                $member->created_at->format('d/m/Y H:i'),
                $member->updated_at->format('d/m/Y H:i')
            ];
        }
        
        $filename = 'equipe-espc-' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($csv) {
            $file = fopen('php://output', 'w');
            foreach ($csv as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    // Bulk Delete Methods
    public function bulkDeletePosts(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:posts,id'
        ]);

        Post::whereIn('id', $request->ids)->delete();
        
        return redirect()->route('admin.posts')->with('success', count($request->ids) . ' article(s) supprimé(s) avec succès');
    }

    public function bulkDeletePartners(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:partners,id'
        ]);

        Partner::whereIn('id', $request->ids)->delete();
        
        return redirect()->route('admin.partners')->with('success', count($request->ids) . ' partenaire(s) supprimé(s) avec succès');
    }

    public function bulkDeleteFormations(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:formations,id'
        ]);

        Formation::whereIn('id', $request->ids)->delete();
        
        return redirect()->route('admin.formations')->with('success', count($request->ids) . ' formation(s) supprimée(s) avec succès');
    }

    public function bulkUpdateAdmissionStatus(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:admissions,id',
            'status' => 'required|in:pending,accepted,rejected'
        ]);

        Admission::whereIn('id', $request->ids)->update(['status' => $request->status]);
        
        $statusText = $request->status === 'accepted' ? 'acceptée(s)' : 'refusée(s)';
        
        return redirect()->route('admin.admissions')->with('success', count($request->ids) . " demande(s) d'admission $statusText avec succès");
    }

    public function bulkDeleteAdmissions(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:admissions,id'
        ]);

        Admission::whereIn('id', $request->ids)->delete();
        
        return redirect()->route('admin.admissions')->with('success', count($request->ids) . ' demande(s) supprimée(s) avec succès');
    }
}

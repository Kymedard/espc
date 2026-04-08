<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    /**
     * Display a listing of documents.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Document::active();

        // Filter by category if provided
        if ($request->has('category') && $request->category) {
            $query->byCategory($request->category);
        }

        $documents = $query->latest()->paginate(12);
        $categories = Document::active()->distinct()->pluck('category')->filter();

        return view('documents.index', compact('documents', 'categories'));
    }

    /**
     * Download a document.
     *
     * @param  \App\Models\Document  $document
     * @return \Illuminate\Http\Response
     */
    public function download(Document $document)
    {
        if (!$document->status || !Storage::disk('public')->exists($document->file_path)) {
            abort(404);
        }

        // Increment download count
        $document->incrementDownloadCount();

        $fullPath = storage_path('app/public/' . $document->file_path);
        
        return response()->download($fullPath, $document->file_name);
    }

    /**
     * Show the form for creating a new document (Admin).
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Document::active()->distinct()->pluck('category')->filter();
        
        return view('admin.documents.create', compact('categories'));
    }

    /**
     * Store a newly created document in storage (Admin).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'file' => 'required|file|max:10240', // 10MB max
            'category' => 'required|string|max:100',
            'status' => 'boolean',
            'featured' => 'boolean'
        ]);

        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $filePath = $file->store('documents', 'public');

        Document::create([
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_size' => $file->getSize(),
            'file_type' => $file->getMimeType(),
            'category' => $request->category,
            'status' => $request->boolean('status', true),
            'featured' => $request->boolean('featured', false)
        ]);

        return redirect()->route('admin.documents')->with('success', 'Document téléchargé avec succès.');
    }

    /**
     * Show the form for editing the specified document (Admin).
     *
     * @param  \App\Models\Document  $document
     * @return \Illuminate\Http\Response
     */
    public function edit(Document $document)
    {
        $categories = Document::active()->distinct()->pluck('category')->filter();
        
        return view('admin.documents.edit', compact('document', 'categories'));
    }

    /**
     * Update the specified document in storage (Admin).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Document  $document
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Document $document)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'file' => 'nullable|file|max:10240', // 10MB max
            'category' => 'required|string|max:100',
            'status' => 'boolean',
            'featured' => 'boolean'
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'status' => $request->boolean('status', true),
            'featured' => $request->boolean('featured', false)
        ];

        if ($request->hasFile('file')) {
            // Delete old file
            Storage::disk('public')->delete($document->file_path);

            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $filePath = $file->store('documents', 'public');

            $data['file_path'] = $filePath;
            $data['file_name'] = $fileName;
            $data['file_size'] = $file->getSize();
            $data['file_type'] = $file->getMimeType();
        }

        $document->update($data);

        return redirect()->route('admin.documents')->with('success', 'Document mis à jour avec succès.');
    }

    /**
     * Remove the specified document from storage (Admin).
     *
     * @param  \App\Models\Document  $document
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Document $document)
    {
        // Delete file
        Storage::disk('public')->delete($document->file_path);

        $document->delete();

        return redirect()->route('admin.documents')->with('success', 'Document supprimé avec succès.');
    }

    /**
     * Toggle document status (Admin).
     *
     * @param  \App\Models\Document  $document
     * @return \Illuminate\Http\RedirectResponse
     */
    public function toggleStatus(Document $document)
    {
        $document->update(['status' => !$document->status]);

        return back()->with('success', 'Statut du document mis à jour.');
    }

    /**
     * Toggle document featured status (Admin).
     *
     * @param  \App\Models\Document  $document
     * @return \Illuminate\Http\RedirectResponse
     */
    public function toggleFeatured(Document $document)
    {
        $document->update(['featured' => !$document->featured]);

        return back()->with('success', 'Statut vedette du document mis à jour.');
    }

    /**
     * Display documents management page (Admin).
     *
     * @return \Illuminate\Http\Response
     */
    public function adminIndex(Request $request)
    {
        $query = Document::query();

        // Filter by category if provided
        if ($request->has('category') && $request->category) {
            $query->byCategory($request->category);
        }

        $documents = $query->latest()->paginate(20);
        $categories = Document::distinct()->pluck('category')->filter();

        return view('admin.documents.index', compact('documents', 'categories'));
    }
}

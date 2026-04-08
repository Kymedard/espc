<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\AdminLogController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/a-propos', [PageController::class, 'about'])->name('about');
Route::get('/formations', [PageController::class, 'formations'])->name('formations');
Route::get('/admissions', [PageController::class, 'admissions'])->name('admissions');
Route::post('/admissions', [PageController::class, 'submitAdmission'])->name('admissions.submit');
Route::get('/actualites', [PageController::class, 'actualites'])->name('actualites');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/galerie', [PageController::class, 'galerie'])->name('galerie');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit');
Route::get('/vie-academique', [PageController::class, 'vieAcademique'])->name('vie-academique');
Route::get('/partenaires', [PageController::class, 'partenaires'])->name('partenaires');

// Search Routes
Route::get('/recherche', [SearchController::class, 'search'])->name('search');
Route::get('/api/search', [SearchController::class, 'apiSearch'])->name('api.search');

// Newsletter Routes
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
Route::get('/newsletter/confirm/{newsletter}', [NewsletterController::class, 'confirm'])->name('newsletter.confirm');
Route::get('/newsletter/unsubscribe/{newsletter}', [NewsletterController::class, 'showUnsubscribe'])->name('newsletter.unsubscribe.show');
Route::post('/newsletter/unsubscribe/{newsletter}', [NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');

// Testimonials Routes
Route::get('/temoignages', [TestimonialController::class, 'index'])->name('testimonials.index');

// Events Routes
Route::get('/evenements', [EventController::class, 'index'])->name('events.index');
Route::get('/evenements/{event}', [EventController::class, 'show'])->name('events.show');
Route::post('/evenements/{event}/register', [EventController::class, 'register'])->name('events.register');

// Documents Routes
Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');

// Leadership Routes
Route::get('/equipe', [PageController::class, 'team'])->name('team');

// Language Switch Routes
Route::get('/language/{locale}', [LocaleController::class, 'switch'])->name('language.switch');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes (Protected by Auth)
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Admission Management
    Route::get('/admissions', [AdminController::class, 'admissions'])->name('admin.admissions');
    Route::put('/admissions/{id}/status/{status}', [AdminController::class, 'updateAdmissionStatus'])->name('admin.admissions.status');
    Route::delete('/admissions/{id}', [AdminController::class, 'deleteAdmission'])->name('admin.admissions.delete');
    Route::post('/admissions/bulk-status', [AdminController::class, 'bulkUpdateAdmissionStatus'])->name('admin.admissions.bulk-status');
    Route::delete('/admissions/bulk-delete', [AdminController::class, 'bulkDeleteAdmissions'])->name('admin.admissions.bulk-delete');
    
    // Page Management
    Route::get('/pages', [AdminController::class, 'pages'])->name('admin.pages');
    Route::get('/pages/create', [AdminController::class, 'createPage'])->name('admin.pages.create');
    Route::post('/pages', [AdminController::class, 'storePage'])->name('admin.pages.store');
    Route::get('/pages/{id}/edit', [AdminController::class, 'editPage'])->name('admin.pages.edit');
    Route::put('/pages/{id}', [AdminController::class, 'updatePage'])->name('admin.pages.update');
    Route::delete('/pages/{id}', [AdminController::class, 'deletePage'])->name('admin.pages.delete');

    // Formation Management
    Route::get('/formations', [AdminController::class, 'formations'])->name('admin.formations');
    Route::get('/formations/create', [AdminController::class, 'createFormation'])->name('admin.formations.create');
    Route::post('/formations', [AdminController::class, 'storeFormation'])->name('admin.formations.store');
    Route::get('/formations/{id}/edit', [AdminController::class, 'editFormation'])->name('admin.formations.edit');
    Route::put('/formations/{id}', [AdminController::class, 'updateFormation'])->name('admin.formations.update');
    Route::delete('/formations/{id}', [AdminController::class, 'deleteFormation'])->name('admin.formations.delete');
    Route::delete('/formations/bulk-delete', [AdminController::class, 'bulkDeleteFormations'])->name('admin.formations.bulk-delete');

    // Blog Management
    Route::get('/posts', [AdminController::class, 'posts'])->name('admin.posts');
    Route::get('/posts/create', [AdminController::class, 'createPost'])->name('admin.posts.create');
    Route::post('/posts', [AdminController::class, 'storePost'])->name('admin.posts.store');
    Route::get('/posts/{id}/edit', [AdminController::class, 'editPost'])->name('admin.posts.edit');
    Route::put('/posts/{id}', [AdminController::class, 'updatePost'])->name('admin.posts.update');
    Route::delete('/posts/{id}', [AdminController::class, 'deletePost'])->name('admin.posts.delete');
    Route::delete('/posts/bulk-delete', [AdminController::class, 'bulkDeletePosts'])->name('admin.posts.bulk-delete');

    // Partner Management
    Route::get('/partners', [AdminController::class, 'partners'])->name('admin.partners');
    Route::get('/partners/create', [AdminController::class, 'createPartner'])->name('admin.partners.create');
    Route::post('/partners', [AdminController::class, 'storePartner'])->name('admin.partners.store');
    Route::get('/partners/{id}/edit', [AdminController::class, 'editPartner'])->name('admin.partners.edit');
    Route::put('/partners/{id}', [AdminController::class, 'updatePartner'])->name('admin.partners.update');
    Route::delete('/partners/{id}', [AdminController::class, 'deletePartner'])->name('admin.partners.delete');
    Route::delete('/partners/bulk-delete', [AdminController::class, 'bulkDeletePartners'])->name('admin.partners.bulk-delete');

    // Category Management
    Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::delete('/categories/{id}', [AdminController::class, 'deleteCategory'])->name('admin.categories.delete');

    // Gallery Management
    Route::get('/gallery', [AdminController::class, 'gallery'])->name('admin.gallery');
    Route::get('/gallery/create', [AdminController::class, 'createGallery'])->name('admin.gallery.create');
    Route::post('/gallery', [AdminController::class, 'storeGallery'])->name('admin.gallery.store');
    Route::delete('/gallery/{id}', [AdminController::class, 'deleteGallery'])->name('admin.gallery.delete');

    // Admin Logs Management
    Route::get('/logs', [AdminLogController::class, 'index'])->name('admin.logs');
    Route::get('/logs/{id}', [AdminLogController::class, 'show'])->name('admin.logs.show');
    Route::get('/logs/export', [AdminLogController::class, 'export'])->name('admin.logs.export');

    // Search Management
    Route::get('/search', [SearchController::class, 'index'])->name('admin.search');
    Route::post('/search/rebuild', [SearchController::class, 'rebuildIndex'])->name('admin.search.rebuild');

    // Newsletter Management
    Route::get('/newsletter', [NewsletterController::class, 'index'])->name('admin.newsletter');
    Route::post('/newsletter/send', [NewsletterController::class, 'sendNewsletter'])->name('admin.newsletter.send');
    Route::delete('/newsletter/{newsletter}', [NewsletterController::class, 'destroy'])->name('admin.newsletter.delete');

    // Testimonials Management
    Route::get('/testimonials', [TestimonialController::class, 'index'])->name('admin.testimonials');
    Route::get('/testimonials/create', [TestimonialController::class, 'create'])->name('admin.testimonials.create');
    Route::post('/testimonials', [TestimonialController::class, 'store'])->name('admin.testimonials.store');
    Route::get('/testimonials/{testimonial}/edit', [TestimonialController::class, 'edit'])->name('admin.testimonials.edit');
    Route::put('/testimonials/{testimonial}', [TestimonialController::class, 'update'])->name('admin.testimonials.update');
    Route::delete('/testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('admin.testimonials.delete');

    // Team Management
    Route::get('/team', [AdminController::class, 'team'])->name('admin.team');
    Route::get('/team/create', [AdminController::class, 'createTeamMember'])->name('admin.team.create');
    Route::post('/team', [AdminController::class, 'storeTeamMember'])->name('admin.team.store');
    Route::get('/team/{id}/edit', [AdminController::class, 'editTeamMember'])->name('admin.team.edit');
    Route::put('/team/{id}', [AdminController::class, 'updateTeamMember'])->name('admin.team.update');
    Route::delete('/team/{id}', [AdminController::class, 'deleteTeamMember'])->name('admin.team.delete');
    Route::delete('/team/bulk-delete', [AdminController::class, 'bulkDeleteTeamMembers'])->name('admin.team.bulk-delete');
    Route::get('/team/export', [AdminController::class, 'exportTeamMembers'])->name('admin.team.export');
    Route::post('/testimonials/{testimonial}/toggle-status', [TestimonialController::class, 'toggleStatus'])->name('admin.testimonials.toggle-status');
    Route::post('/testimonials/{testimonial}/toggle-featured', [TestimonialController::class, 'toggleFeatured'])->name('admin.testimonials.toggle-featured');

    // Events Management
    Route::get('/events', [EventController::class, 'index'])->name('admin.events');
    Route::get('/events/create', [EventController::class, 'create'])->name('admin.events.create');
    Route::post('/events', [EventController::class, 'store'])->name('admin.events.store');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('admin.events.edit');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('admin.events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('admin.events.delete');
    Route::get('/events/{event}/registrations', [EventController::class, 'registrations'])->name('admin.events.registrations');

    // Documents Management
    Route::get('/documents', [DocumentController::class, 'adminIndex'])->name('admin.documents');
    Route::get('/documents/create', [DocumentController::class, 'create'])->name('admin.documents.create');
    Route::post('/documents', [DocumentController::class, 'store'])->name('admin.documents.store');
    Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])->name('admin.documents.edit');
    Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('admin.documents.update');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('admin.documents.delete');
    Route::post('/documents/{document}/toggle-status', [DocumentController::class, 'toggleStatus'])->name('admin.documents.toggle-status');
    Route::post('/documents/{document}/toggle-featured', [DocumentController::class, 'toggleFeatured'])->name('admin.documents.toggle-featured');
});

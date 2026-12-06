<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectGalleryController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileSayaController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactAdminController;
use App\Models\Experience;
use App\Models\Education;

Route::get('/contact', function () {
    if (auth()->check() && (auth()->user()->role === 'admin' || auth()->user()->is_admin)) {
        return redirect()->route('contacts.index');
    }

    return app(ContactController::class)->create();
})->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/home', function () {
    return view('home');
});

Route::get('/about', function () {
    $experiences = Cache::remember('portfolio.experiences', 3600, fn () => Experience::latest()->get());
    $educations  = Cache::remember('portfolio.educations', 3600, fn () => Education::latest()->get());

    return view('about', compact('experiences', 'educations'));
})->name('about');

Route::get('/education', function () {
    return view('education');
})->name('education');

Route::get('/dashboard', function () {
    return redirect()->route('home');
})->middleware(['auth', 'verified'])->name('dashboard');

// 1. Route Publik / User Biasa (Read-Only)
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

// 2. Route khusus Admin (Trash, Restore, Force Delete, Contacts, & Clear Cache)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/post/projects/trash', [ProjectController::class, 'trash'])->name('projects.trash');
    Route::post('/post/projects/{id}/restore', [ProjectController::class, 'restore'])->name('post.projects.restore');
    Route::delete('/post/projects/{id}/force-delete', [ProjectController::class, 'forceDelete'])->name('post.projects.force-delete');

    Route::get('/contacts', [ContactAdminController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/{contact}', [ContactAdminController::class, 'show'])->name('contacts.show');
    Route::delete('/contacts/{contact}', [ContactAdminController::class, 'destroy'])->name('contacts.destroy');

    Route::post('/admin/cache/clear', function () {
        Cache::forget('portfolio.featured');
        Cache::forget('portfolio.skills');
        Cache::forget('portfolio.categories');
        Cache::forget('portfolio.technologies');
        Cache::forget('portfolio.experiences');
        Cache::forget('portfolio.educations');

        return back()->with('success', 'Seluruh cache portofolio berhasil dibersihkan!');
    })->name('admin.cache.clear');
});

// 3. Route Grup /post khusus Management Admin
Route::prefix('post')->name('post.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('dashboard', DashboardController::class);
    Route::resource('projects', ProjectController::class);

    // Route Galeri Foto
    Route::post('/projects/{project}/gallery', [ProjectGalleryController::class, 'store'])->name('projects.gallery.store');
    Route::delete('/projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'destroy'])->name('projects.gallery.destroy');
    Route::put('/projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'updateCaption'])->name('projects.gallery.updateCaption');
    Route::put('/projects/{project}/gallery/{image}/replace', [ProjectGalleryController::class, 'updateImage'])->name('projects.gallery.updateImage');

    Route::resource('skills', SkillController::class)->except(['show']);
});

// 4. Route khusus User Login (Profile)
Route::middleware('auth')->group(function () {
    Route::get('/post/profile-saya', [ProfileController::class, 'edit'])->name('profile.saya');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
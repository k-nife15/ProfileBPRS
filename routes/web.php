<?php

use App\Http\Controllers\AdminController;
use App\Models\ContactMessage;
use App\Models\NewsArticle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $site = config('site');
    $news = NewsArticle::where('is_published', true)
        ->latest()
        ->take(4)
        ->get()
        ->map(fn (NewsArticle $item) => [
            'slug' => $item->slug,
            'title' => $item->title,
            'date' => $item->date_label,
            'image' => $item->image,
            'excerpt' => $item->excerpt,
        ])
        ->all();

    $categoryProducts = array_filter(
        $site['products'],
        fn (array $p) => ($p['is_category'] ?? true) === true
    );

    return view('home', [
        'banners' => $site['banners'],
        'values' => $site['values'],
        'products' => $categoryProducts,
        'news' => $news,
        'videos' => $site['videos'],
    ]);
})->name('home');

Route::get('/produk', function () {
    $allProducts = config('site.products');

    $categoryProducts = array_filter(
        $allProducts,
        fn (array $p) => ($p['is_category'] ?? true) === true
    );

    $subProducts = [];
    foreach ($allProducts as $slug => $product) {
        if (($product['is_category'] ?? true) === false) {
            $product['parent_category'] = str_starts_with($slug, 'tabungan-') ? 'tabungan' : 'pembiayaan';
            $subProducts[$slug] = $product;
        }
    }

    return view('products.index', [
        'products' => $categoryProducts,
        'subProducts' => $subProducts,
    ]);
})->name('products.index');

Route::get('/produk/{slug}', function (string $slug) {
    $products = config('site.products');
    abort_unless(isset($products[$slug]), 404);

    $product = $products[$slug];
    $otherProducts = array_filter(
        $products,
        fn (array $p, string $key) => $key !== $slug && ($p['is_category'] ?? false) === true,
        ARRAY_FILTER_USE_BOTH
    );

    return view('products.show', [
        'product' => $product,
        'otherProducts' => $otherProducts,
    ]);
})->name('products.show');

Route::get('/berita', function () {
    $news = NewsArticle::where('is_published', true)
        ->latest()
        ->get()
        ->map(fn (NewsArticle $item) => [
            'slug' => $item->slug,
            'title' => $item->title,
            'date' => $item->date_label,
            'image' => $item->image,
            'excerpt' => $item->excerpt,
        ])
        ->all();

    return view('news.index', [
        'news' => $news,
        'videos' => config('site.videos'),
    ]);
})->name('news.index');

Route::get('/berita/{slug}', function (string $slug) {
    $item = NewsArticle::where('slug', $slug)
        ->where('is_published', true)
        ->firstOrFail();

    $article = [
        'slug' => $item->slug,
        'title' => $item->title,
        'date' => $item->date_label,
        'image' => $item->image,
        'excerpt' => $item->excerpt,
        'paragraphs' => $item->paragraphs(),
    ];

    $otherNews = NewsArticle::where('is_published', true)
        ->where('id', '!=', $item->id)
        ->latest()
        ->take(3)
        ->get()
        ->map(fn (NewsArticle $other) => [
            'slug' => $other->slug,
            'title' => $other->title,
            'date' => $other->date_label,
            'image' => $other->image,
            'excerpt' => $other->excerpt,
        ])
        ->all();

    return view('news.show', [
        'article' => $article,
        'otherNews' => $otherNews,
    ]);
})->name('news.show');

Route::get('/profil', function () {
    return view('profile', [
        'profile' => config('site.profile'),
        'values' => config('site.values'),
    ]);
})->name('profile');

Route::get('/profil/visi-misi', function () {
    return view('profile.vision', [
        'visionMission' => config('site.profile.vision_mission'),
    ]);
})->name('profile.vision');

Route::get('/profil/penghargaan', function () {
    return view('profile.awards', [
        'awards' => config('site.profile.awards'),
    ]);
})->name('profile.awards');

Route::get('/profil/struktur-organisasi', function () {
    return view('profile.structure', [
        'chart' => config('site.profile.organization_chart'),
    ]);
})->name('profile.structure');

Route::get('/profil/laporan-keuangan', function () {
    return view('profile.reports', [
        'reports' => config('site.profile.financial_reports'),
    ]);
})->name('profile.reports');

Route::get('/profil/internship', function () {
    return view('profile.internship', [
        'internship' => config('site.profile.internship'),
    ]);
})->name('profile.internship');

Route::get('/galeri', function () {
    return view('gallery', [
        'gallery' => config('site.gallery'),
        'videos' => config('site.videos'),
    ]);
})->name('gallery');

Route::get('/kontak', function () {
    return view('contact');
})->name('contact');

Route::post('/kontak', function (Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:120'],
        'email' => ['required', 'email', 'max:160'],
        'address' => ['nullable', 'string', 'max:255'],
        'subject' => ['required', 'string', 'max:180'],
        'message' => ['required', 'string', 'max:3000'],
    ], [
        'name.required' => 'Nama lengkap wajib diisi.',
        'email.required' => 'Alamat email wajib diisi.',
        'email.email' => 'Format alamat email tidak valid.',
        'subject.required' => 'Subyek pesan wajib diisi.',
        'message.required' => 'Isi pesan wajib diisi.',
    ]);

    ContactMessage::create($validated);

    return redirect()
        ->route('contact')
        ->with('success', 'Terima kasih. Pesan Anda sudah kami terima dan akan ditindaklanjuti oleh tim Bank Mitra Syariah Ponorogo.');
})->name('contact.store');

// Admin authentication & panel
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.attempt');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/pesan', [AdminController::class, 'messages'])->name('messages');
    Route::delete('/pesan/{message}', [AdminController::class, 'destroyMessage'])->name('messages.destroy');

    Route::get('/berita', [AdminController::class, 'newsIndex'])->name('news.index');
    Route::get('/berita/tambah', [AdminController::class, 'newsCreate'])->name('news.create');
    Route::post('/berita', [AdminController::class, 'newsStore'])->name('news.store');
    Route::get('/berita/{article}/edit', [AdminController::class, 'newsEdit'])->name('news.edit');
    Route::put('/berita/{article}', [AdminController::class, 'newsUpdate'])->name('news.update');
    Route::delete('/berita/{article}', [AdminController::class, 'newsDestroy'])->name('news.destroy');
});

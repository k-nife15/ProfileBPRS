<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\NewsArticle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
            ->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'messageCount' => ContactMessage::count(),
            'newsCount' => NewsArticle::count(),
            'productCount' => count(config('site.products', [])),
            'latestMessages' => ContactMessage::latest()->take(5)->get(),
            'latestNews' => NewsArticle::latest()->take(5)->get(),
        ]);
    }

    public function messages(): View
    {
        return view('admin.messages', [
            'messages' => ContactMessage::latest()->paginate(15),
        ]);
    }

    public function destroyMessage(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages')->with('success', 'Pesan berhasil dihapus.');
    }

    public function newsIndex(): View
    {
        return view('admin.news.index', [
            'articles' => NewsArticle::latest()->paginate(15),
        ]);
    }

    public function newsCreate(): View
    {
        return view('admin.news.form', [
            'article' => new NewsArticle(['is_published' => true, 'date_label' => now()->translatedFormat('j F Y')]),
        ]);
    }

    public function newsStore(Request $request): RedirectResponse
    {
        $validated = $this->validateNews($request);
        $validated['slug'] = $this->uniqueSlug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeUploadedImage($request);
        } else {
            $validated['image'] = 'images/news/news-1.png';
        }

        NewsArticle::create($validated);

        return redirect()->route('admin.news.index')->with('success', 'Berita baru berhasil ditambahkan.');
    }

    public function newsEdit(NewsArticle $article): View
    {
        return view('admin.news.form', compact('article'));
    }

    public function newsUpdate(Request $request, NewsArticle $article): RedirectResponse
    {
        $validated = $this->validateNews($request);
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeUploadedImage($request);
        } else {
            unset($validated['image']);
        }

        $article->update($validated);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function newsDestroy(NewsArticle $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateNews(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'date_label' => ['required', 'string', 'max:60'],
            'excerpt' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'title.required' => 'Judul berita wajib diisi.',
            'date_label.required' => 'Tanggal berita wajib diisi.',
            'excerpt.required' => 'Ringkasan berita wajib diisi.',
            'body.required' => 'Isi berita wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    private function storeUploadedImage(Request $request): string
    {
        $file = $request->file('image');
        $extension = $file->extension() ?: 'jpg';
        $filename = Str::uuid()->toString() . '.' . $extension;
        $file->move(public_path('images/news'), $filename);

        return 'images/news/' . $filename;
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'berita';
        $slug = $base;
        $counter = 2;

        while (NewsArticle::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}

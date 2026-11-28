<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Hopledger will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'taproom-service' => [
                'title' => 'Taproom Service',
                'summary' => 'Pours, flights, and taproom food partners.',
                'body' => 'Hopledger taproom tickets track line status so the board matches the bright tank.',
                'image' => 'https://images.unsplash.com/photo-1555658636-6e4e9995ed23?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-tour' => [
                'title' => 'Private Brewery Tour',
                'summary' => 'Guided tour with tasting flights.',
                'body' => 'Tours are scheduled around brew days — not over them.',
                'image' => 'https://images.unsplash.com/photo-1571613316887-6f8d5cbf7ef7?auto=format&fit=crop&w=1600&q=80',
            ],
            'release-day' => [
                'title' => 'Release Day Event',
                'summary' => 'Limited drops with crowler and keg counts.',
                'body' => 'Release tickets lock inventory holds before social posts go live.',
                'image' => 'https://images.unsplash.com/photo-1608270586620-248524c67de9?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-keg' => [
                'title' => 'Wholesale Keg Account',
                'summary' => 'Accounts for local bars and restaurants.',
                'body' => 'Wholesale invoices track deposits, returns, and style availability.',
                'image' => 'https://images.unsplash.com/photo-1436076863939-06870fe779c2?auto=format&fit=crop&w=1600&q=80',
            ],
            'brew-day-experience' => [
                'title' => 'Brew Day Experience',
                'summary' => 'Hands-on brew day for small groups.',
                'body' => 'Guests get safety briefings and batch notes without interrupting production.',
                'image' => 'https://images.unsplash.com/photo-1535958636474-b021ee887b13?auto=format&fit=crop&w=1600&q=80',
            ],
            'taproom-buyout' => [
                'title' => 'Private Taproom Buyout',
                'summary' => 'Closed taproom for private groups.',
                'body' => 'Buyouts include capacity, pour packages, and deposit invoices.',
                'image' => 'https://images.unsplash.com/photo-1618885472179-5e474019f2a9?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}

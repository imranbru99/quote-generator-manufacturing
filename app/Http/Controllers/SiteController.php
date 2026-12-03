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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Quote Generator Manufacturing',
                'category' => 'Manufacturing',
                'blurb' => 'Quote number, Prospect, Valid until, Good quantity, Scrap, Due',
                'body' => 'Keelhouse records Quote Generator Manufacturing for Quote Generator Manufacturing in Karachi.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Quote Generator Manufacturing',
                'category' => 'Manufacturing',
                'blurb' => 'Account, Contact, City, Reference, Amount, Balance',
                'body' => 'Keelhouse records Accounts · Quote Generator Manufacturing for Quote Generator Manufacturing in Karachi.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Keelhouse',
                'category' => 'Manufacturing',
                'blurb' => 'Payer, Issued, Tax, Method, Money state, Reference',
                'body' => 'Keelhouse records Money · Keelhouse for Quote Generator Manufacturing in Karachi.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Karachi',
                'category' => 'Manufacturing',
                'blurb' => 'Role title, Shift, Hours this week, Station, Crew note, Language',
                'body' => 'Keelhouse records Crew · Karachi for Quote Generator Manufacturing in Karachi.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Quote Generator Manufacturing',
                'category' => 'Manufacturing',
                'blurb' => 'Item, Supplier SKU, Minimum order, Contract until, Quality ok, Currency',
                'body' => 'Keelhouse records Suppliers · Quote Generator Manufacturing for Quote Generator Manufacturing in Karachi.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Keelhouse',
                'category' => 'Manufacturing',
                'blurb' => 'Owner, Location, What happened, Minutes, Cost impact, Happened',
                'body' => 'Keelhouse records Diary · Keelhouse for Quote Generator Manufacturing in Karachi.',
                'image' => '',
            ],
        ];
    }
}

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

        return back()->with('success', 'Thanks! Pipestitch will follow up within one business day.');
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
            'wedding-cake' => [
                'title' => 'Wedding Cake Design',
                'summary' => 'Multi-tier wedding cakes with structure plans and venue setup.',
                'body' => 'Pipestitch locks sketches, flavors, and delivery windows before wedding week.',
                'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1600&q=80',
            ],
            'birthday-showpiece' => [
                'title' => 'Birthday Showpiece',
                'summary' => 'Custom sculpted and piped cakes for milestone birthdays.',
                'body' => 'Showpieces include support notes so tall designs travel safely.',
                'image' => 'https://images.unsplash.com/photo-1464349095439-e5a9af89a5a4?auto=format&fit=crop&w=1600&q=80',
            ],
            'corporate-dessert' => [
                'title' => 'Corporate Dessert Table',
                'summary' => 'Branded dessert tables for launches and galas.',
                'body' => 'Corporate jobs document logo colors, counts, and load-in times.',
                'image' => 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?auto=format&fit=crop&w=1600&q=80',
            ],
            'cupcake-tower' => [
                'title' => 'Cupcake Tower',
                'summary' => 'Tiered cupcake displays with matching toppers.',
                'body' => 'Towers stage with assembly checklists for venue staff.',
                'image' => 'https://images.unsplash.com/photo-1535254973040-607b474cb50d?auto=format&fit=crop&w=1600&q=80',
            ],
            'tasting-flight' => [
                'title' => 'Tasting Flight',
                'summary' => 'Flavor flights before booking a full cake.',
                'body' => 'Tastings reserve studio time and attach chosen flavors to the event job.',
                'image' => 'https://images.unsplash.com/photo-1621303837174-89787a7d4729?auto=format&fit=crop&w=1600&q=80',
            ],
            'venue-delivery' => [
                'title' => 'Venue Delivery & Setup',
                'summary' => 'Climate-aware delivery and on-site tier assembly.',
                'body' => 'Delivery windows include contact names and elevator notes for Nashville venues.',
                'image' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}

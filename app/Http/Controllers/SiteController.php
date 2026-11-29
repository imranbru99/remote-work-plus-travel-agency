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

        return back()->with('success', 'Thanks! Hybridroute will follow up within one business day.');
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
            'hybrid-travel-brief' => [
                'title' => 'Hybrid Travel Brief',
                'summary' => 'Team size, focus needs, and dates.',
                'body' => 'Hybridroute stores meeting-zone needs and the first venue hold on one board.',
                'image' => 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=1600&q=80',
            ],
            'workation-itinerary' => [
                'title' => 'Workation Itinerary',
                'summary' => 'Day plans with focus and explore blocks.',
                'body' => 'Workation jobs publish quiet hours and Wi-Fi notes.',
                'image' => 'https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1600&q=80',
            ],
            'offsite-venue-desk' => [
                'title' => 'Offsite Venue Desk',
                'summary' => 'Rooms, AV, and catering windows.',
                'body' => 'Venue jobs attach confirmations and deposit dates.',
                'image' => 'https://images.unsplash.com/photo-1517048676732-d65fc01fced5?auto=format&fit=crop&w=1600&q=80',
            ],
            'team-lodging-stack' => [
                'title' => 'Team Lodging Stack',
                'summary' => 'Rooming maps for hybrid teams.',
                'body' => 'Lodging jobs store bed maps and cancellation rules.',
                'image' => 'https://images.unsplash.com/photo-1516483638261-f4dbaf036d25?auto=format&fit=crop&w=1600&q=80',
            ],
            'meeting-zone-plan' => [
                'title' => 'Meeting-Zone Plan',
                'summary' => 'Time-zone overlap and room blocks.',
                'body' => 'Meeting jobs publish overlap charts and dial-in notes.',
                'image' => 'https://images.unsplash.com/photo-1523906834658-6e24eeeee38b?auto=format&fit=crop&w=1600&q=80',
            ],
            'trip-week-support' => [
                'title' => 'Trip-Week Support',
                'summary' => 'Day-of changes with status boards.',
                'body' => 'Support jobs flag urgency and the next supplier callback.',
                'image' => 'https://images.unsplash.com/photo-1488082567084-e0cfaa028f4e?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}

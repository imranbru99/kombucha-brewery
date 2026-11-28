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

        return back()->with('success', 'Thanks! Scobytrail will follow up within one business day.');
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
            'wholesale-bottles' => [
                'title' => 'Wholesale Bottled Kombucha',
                'summary' => 'Case packs of living kombucha for cafes and natural retailers.',
                'body' => 'Scobytrail bottles after verified pH windows and ships cold with lot codes buyers can scan into their own inventory.',
                'image' => 'https://images.unsplash.com/photo-1622597467836-f3285f2131b8?auto=format&fit=crop&w=1600&q=80',
            ],
            'keg-program' => [
                'title' => 'Draft Keg Program',
                'summary' => 'Half-barrel and sixtel kegs for draft menus with rotation calendars.',
                'body' => 'We schedule pulls against shelf life so bars are not stuck with flat or over-acid lots.',
                'image' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-label' => [
                'title' => 'Private-Label Runs',
                'summary' => 'Custom brands with sweetener, tea base, and label specs on one job.',
                'body' => 'Artwork approvals, case counts, and ship dates sit next to ferment logs — not in a separate spreadsheet.',
                'image' => 'https://images.unsplash.com/photo-1595981267035-7b04ca84a82d?auto=format&fit=crop&w=1600&q=80',
            ],
            'flavor-rd' => [
                'title' => 'Flavor R&D Sessions',
                'summary' => 'Pilot ferments for seasonal menus and limited drops.',
                'body' => 'Pilot notes capture tea origin, second-ferment fruit, and target acidity before scaling.',
                'image' => 'https://images.unsplash.com/photo-1571934811356-5cc061b6821f?auto=format&fit=crop&w=1600&q=80',
            ],
            'brewery-tour' => [
                'title' => 'Brewery Tours',
                'summary' => 'Small-group cellar walks covering SCOBY care and bottling.',
                'body' => 'Tours book against brew quiet hours so production is not interrupted mid-transfer.',
                'image' => 'https://images.unsplash.com/photo-1550507992-205951d6754a?auto=format&fit=crop&w=1600&q=80',
            ],
            'tasting-event' => [
                'title' => 'Tasting Events',
                'summary' => 'On-site or pop-up tastings with pairings for retail launches.',
                'body' => 'Event kits and staffing hours are inventory-tracked like any other order.',
                'image' => 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}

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
        return view('pages.services', ['services' => $this->serviceCatalog()]);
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

        return back()->with('success', 'Thanks! HelixSafe Lead Abatement will follow up within one business day.');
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
            'lead-inspection' => [
                'title' => 'Lead Inspection & XRF Testing',
                'summary' => 'Room-by-room surveys with documented readings for sales, rentals, and renovations.',
                'body' => 'Pre-1978 Providence housing often hides lead under multiple coats. HelixSafe technicians map painted components, friction surfaces, and dust pathways, then deliver a written summary you can share with buyers, landlords, or lenders. We coordinate dust wipe sampling when your scope or city process requires it.',
                'image' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80',
            ],
            'full-abatement' => [
                'title' => 'Full Paint Abatement',
                'summary' => 'Contained removal with HEPA controls and disposal documentation.',
                'body' => 'When peeling, chalking, or high-traffic surfaces demand removal, we set containment, protect HVAC returns, and work with wet methods plus HEPA vacuums. Debris is bagged and tracked. You get daily progress notes in the job record so property managers know what cleared each day.',
                'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80',
            ],
            'encapsulation' => [
                'title' => 'Encapsulation Systems',
                'summary' => 'Durable encapsulant coatings when removal is not the safest or most practical path.',
                'body' => 'Stable substrates sometimes call for professional encapsulants instead of full strip-out. We prep surfaces, apply manufacturer-rated systems, and document film thickness expectations so inspectors understand the interim or long-term control strategy.',
                'image' => 'https://images.unsplash.com/photo-1562259949-e8e7689d7828?auto=format&fit=crop&w=1600&q=80',
            ],
            'window-door-rehab' => [
                'title' => 'Window & Door Rehab',
                'summary' => 'Friction-surface remediation for sashes, jambs, and door casings.',
                'body' => 'Windows and doors generate lead dust every time they open. We stabilize or replace friction components, install stops where needed, and clean adjacent sills with HEPA protocols so clearance dust wipes have a fighting chance.',
                'image' => 'https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=1600&q=80',
            ],
            'soil-remediation' => [
                'title' => 'Soil & Exterior Controls',
                'summary' => 'Yard and drip-line strategies for exterior lead paint debris.',
                'body' => 'Scraping history and weathered clapboards leave lead in drip lines. We assess bare soil near foundations, recommend covering or replacement strategies, and coordinate exterior work so kids and pets are not playing in contaminated mulch beds.',
                'image' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1600&q=80',
            ],
            'clearance-testing' => [
                'title' => 'Clearance Coordination',
                'summary' => 'Post-work dust wipe coordination and documentation handoff.',
                'body' => 'Abatement is incomplete without clearance. We clean to visual standards, schedule independent clearance when required, and package reports so your rental license, sale, or city file moves forward without another round of mystery dust.',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}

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

        return back()->with('success', 'Thanks! Ridgeos will follow up within one business day — sooner for urgent triage.');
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
            'wisdom-teeth' => [
                'title' => 'Wisdom Teeth Removal',
                'summary' => 'Impacted and erupted third-molar removal with imaging review.',
                'body' => 'Ridgeos maps roots and sinus proximity before booking so anesthesia and recovery plans match the case.',
                'image' => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1600&q=80',
            ],
            'dental-implant' => [
                'title' => 'Dental Implant Placement',
                'summary' => 'Single and multi-unit implant placement with restorative coordination.',
                'body' => 'Implant jobs store site notes and restorative partner contacts so the prosthetic phase is not a surprise.',
                'image' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1600&q=80',
            ],
            'bone-graft' => [
                'title' => 'Bone Grafting',
                'summary' => 'Socket and ridge grafts timed with extraction or implant plans.',
                'body' => 'Graft materials are inventoried and linked to the case so sterile kits match the schedule.',
                'image' => 'https://images.unsplash.com/photo-1581595220892-b0739db3b8c5?auto=format&fit=crop&w=1600&q=80',
            ],
            'oral-biopsy' => [
                'title' => 'Oral Biopsy',
                'summary' => 'Soft-tissue biopsy with pathology tracking and result callbacks.',
                'body' => 'Biopsy cases keep specimen IDs and callback windows on the ERP record.',
                'image' => 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?auto=format&fit=crop&w=1600&q=80',
            ],
            'iv-sedation' => [
                'title' => 'IV Sedation Cases',
                'summary' => 'Sedation-supported surgery with med reconciliation and NPO coaching.',
                'body' => 'Sedation notes travel with the OR block so every handoff sees allergies and fasting status.',
                'image' => 'https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1600&q=80',
            ],
            'post-op-followup' => [
                'title' => 'Post-Op Follow-Up',
                'summary' => 'Recovery check-ins with swelling and diet guidance.',
                'body' => 'Follow-ups are scheduled at booking so patients know when we will call.',
                'image' => 'https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}

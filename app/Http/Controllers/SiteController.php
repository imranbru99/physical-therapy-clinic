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

        return back()->with('success', 'Thanks! Motionpath will follow up within one business day.');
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
            'pt-evaluation' => [
                'title' => 'PT Evaluation',
                'summary' => 'Full orthopedic evaluation with goals and a loading plan.',
                'body' => 'Motionpath documents tests and baseline pain so progress is measurable from day one.',
                'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1600&q=80',
            ],
            'ortho-followup' => [
                'title' => 'Ortho Follow-up Session',
                'summary' => 'Progressive strengthening and mobility for joint and soft-tissue issues.',
                'body' => 'Follow-ups update load and HEP notes so you know what to do between visits.',
                'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80',
            ],
            'post-op-rehab' => [
                'title' => 'Post-Op Rehab',
                'summary' => 'Protocol-aware rehab after orthopedic procedures.',
                'body' => 'Post-op cases track phase criteria and surgeon notes on the therapy record.',
                'image' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80',
            ],
            'sports-pt' => [
                'title' => 'Sports Physical Therapy',
                'summary' => 'Return-to-sport testing and progressive field/gym loading.',
                'body' => 'Sports PT focuses on capacity, not just pain-free walking.',
                'image' => 'https://images.unsplash.com/photo-1594737625785-a6cbdabd333c?auto=format&fit=crop&w=1600&q=80',
            ],
            'vestibular-session' => [
                'title' => 'Vestibular Session',
                'summary' => 'Dizziness and balance sessions with guided progression.',
                'body' => 'Vestibular visits leave clear home drills and stop rules.',
                'image' => 'https://images.unsplash.com/photo-1517836359111-3d1c1ccfbdf4?auto=format&fit=crop&w=1600&q=80',
            ],
            'discharge-hep' => [
                'title' => 'Discharge / HEP Review',
                'summary' => 'Final review of goals and a lasting home program.',
                'body' => 'Discharge locks in HEP on the case so gains do not fade.',
                'image' => 'https://images.unsplash.com/photo-1576678927484-cc907957088c?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}

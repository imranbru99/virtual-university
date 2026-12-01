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

        return back()->with('success', 'Thanks! Cloudhall will follow up within one business day.');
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
            'virtual-admissions' => [
                'title' => 'Virtual Admissions',
                'summary' => 'Immersive briefing tours with avatar onboarding queue.',
                'body' => 'Cloudhall admissions desks log briefing RSVPs, device checks, and avatar profiles on one ERP application record.',
                'image' => 'https://images.unsplash.com/photo-1562774053-76a701b92552?auto=format&fit=crop&w=1600&q=80',
            ],
            'immersive-campuses' => [
                'title' => 'Immersive Campuses',
                'summary' => 'Metaverse quad spaces with scheduled world events.',
                'body' => 'Campus worlds store world capacity, event rosters, and facilitator notes registrars use before credit awards.',
                'image' => 'https://images.unsplash.com/photo-1523240791311-760e063f6116?auto=format&fit=crop&w=1600&q=80',
            ],
            'avatar-collaboration-labs' => [
                'title' => 'Avatar Collaboration Labs',
                'summary' => 'Team labs with whiteboards and recorded presence.',
                'body' => 'Avatar lab jobs track session hours, collaboration rubrics, and billing codes sponsors expect.',
                'image' => 'https://images.unsplash.com/photo-1541337867411-e94e4f55b4b6?auto=format&fit=crop&w=1600&q=80',
            ],
            'synchronous-studios' => [
                'title' => 'Synchronous Studios',
                'summary' => 'Live studios with mixed-reality attendance capture.',
                'body' => 'Studio cases attach to the same profile cloud registrars reference.',
                'image' => 'https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1600&q=80',
            ],
            'cloud-registrar' => [
                'title' => 'Cloud Registrar',
                'summary' => 'Enrollment, transcripts, and virtual ID credentials.',
                'body' => 'Cloud registrar workflows gate commencement holds so learners see one consolidated status page.',
                'image' => 'https://images.unsplash.com/photo-1498243693201-029b51116855?auto=format&fit=crop&w=1600&q=80',
            ],
            'virtual-commencement' => [
                'title' => 'Virtual Commencement',
                'summary' => 'Avatar procession events with ticketed guest passes.',
                'body' => 'Commencement enrollments stack photo moments and credential drops when learners complete degree maps.',
                'image' => 'https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}

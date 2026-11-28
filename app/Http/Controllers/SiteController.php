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

        return back()->with('success', 'Thanks! Pulpwell will follow up within one business day — sooner for trauma triage.');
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
            'root-canal-therapy' => [
                'title' => 'Root Canal Therapy',
                'summary' => 'Microscope-assisted RCT with working-length notes.',
                'body' => 'Pulpwell documents canals and obturation so restorative partners know what is ready for coverage.',
                'image' => 'https://images.unsplash.com/photo-1609840114154-6bbfa726f2a5?auto=format&fit=crop&w=1600&q=80',
            ],
            'endo-retreatment' => [
                'title' => 'Endodontic Retreatment',
                'summary' => 'Failed RCT retreatment with CBCT review when indicated.',
                'body' => 'Retreat cases store prior materials and perforation risks on the job record.',
                'image' => 'https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80',
            ],
            'apicoectomy' => [
                'title' => 'Apicoectomy',
                'summary' => 'Surgical endodontics with microsurgical instruments.',
                'body' => 'Apico jobs track membrane use and suture plans for healing checks.',
                'image' => 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?auto=format&fit=crop&w=1600&q=80',
            ],
            'cracked-tooth-eval' => [
                'title' => 'Cracked Tooth Evaluation',
                'summary' => 'Bite and transillumination diagnosis with save-vs-extract clarity.',
                'body' => 'Crack evals produce written recommendations for the referring dentist the same day when possible.',
                'image' => 'https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=1600&q=80',
            ],
            'trauma-triage' => [
                'title' => 'Dental Trauma Triage',
                'summary' => 'Same-week slots for avulsion, luxation, and fractured teeth.',
                'body' => 'Trauma notes include time-since-injury and storage medium so protocols stay correct.',
                'image' => 'https://images.unsplash.com/photo-1598256989800-fe5f95da9787?auto=format&fit=crop&w=1600&q=80',
            ],
            'restorative-handoff' => [
                'title' => 'Restorative Handoff Notes',
                'summary' => 'Post-endo reports with ferrule and post recommendations.',
                'body' => 'Handoffs are attached to the case so crown appointments start with facts.',
                'image' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}

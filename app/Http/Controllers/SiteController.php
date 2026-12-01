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

        return back()->with('success', 'Thanks! Sanctumvale will follow up within one business day.');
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
            'campus-parish-tour' => [
                'title' => 'Campus & Parish Tour',
                'summary' => 'Campus & Parish Tour intake with ERP tracking.',
                'body' => 'Sanctumvale campus & parish tour desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80',
            ],
            'parochial-enrollment' => [
                'title' => 'Parochial Enrollment',
                'summary' => 'Parochial Enrollment intake with ERP tracking.',
                'body' => 'Sanctumvale parochial enrollment desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1503676151724-2577492512d9?auto=format&fit=crop&w=1600&q=80',
            ],
            'sacrament-prep-block' => [
                'title' => 'Sacrament Prep Block',
                'summary' => 'Sacrament Prep Block intake with ERP tracking.',
                'body' => 'Sanctumvale sacrament prep block desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80',
            ],
            'family-parish-conference' => [
                'title' => 'Family Parish Conference',
                'summary' => 'Family Parish Conference intake with ERP tracking.',
                'body' => 'Sanctumvale family parish conference desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1600&q=80',
            ],
            'after-school-care' => [
                'title' => 'After-School Care',
                'summary' => 'After-School Care intake with ERP tracking.',
                'body' => 'Sanctumvale after-school care desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1503454537195-1c649d5752e5?auto=format&fit=crop&w=1600&q=80',
            ],
            'summer-faith-camp' => [
                'title' => 'Summer Faith Camp',
                'summary' => 'Summer Faith Camp intake with ERP tracking.',
                'body' => 'Sanctumvale summer faith camp desks log placement notes, guardian updates, and billing on one pupil record.',
                'image' => 'https://images.unsplash.com/photo-1580582932707-520aed937bd7?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}

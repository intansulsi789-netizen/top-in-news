<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Comment;

class NewsController extends Controller
{
   public function index(Request $request)
{
    $query = News::where('status', 'published');

    // SEARCH
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }

    // CATEGORY
    if ($request->filled('category')) {
        $query->where('category', $request->category);
    }

    $news = $query->latest()->paginate(12);

    $items = collect($news->items());

    $hero = $items->shift();
    $grid = $items;

    $trending = $this->getTrending();
    $breaking = News::where('is_live', 1)
        ->latest()
        ->take(5)
        ->get();
    $live = News::where('is_live', 1)
        ->where('status', 'published')
        ->latest()
        ->take(5)
        ->get();
    $popular = $this->getPopular();

    return view('top-news', compact('news', 'hero', 'grid', 'trending', 'breaking', 'live', 'popular'));
   }
    // ===================== ALL NEWS =====================
    public function allNews(Request $request)
    {
        $query = News::query();
        $query->where('status', 'published');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $news = $query->latest()->paginate(16);

        return view('all-news', compact('news'));
    }

    // ===================== CATEGORY =====================
    public function category($name)
    {
        $news = News::where('category', $name)
            ->where('status', 'published')
            ->orderBy('views', 'desc')
            ->latest()
            ->paginate(12);

        $items = collect($news->items());
        $hero = $items->shift();
        $grid = $items->splice(0, 4);
        $sidebar = $items->take(5);

        return view('category-news', compact('news', 'hero', 'grid', 'sidebar', 'name'));
    }

    // ===================== DETAIL =====================
    public function detail($id)
    {
        $news = News::findOrFail($id);

            if ($news->status !== 'published') {
        abort(404);
    }
   

        $news->increment('views');

        $trending = News::where('is_trending', 1)
            ->latest()
            ->take(5)
            ->get();

        $related = News::where('category', $news->category)
            ->where('id', '!=', $news->id)
            ->latest()
            ->take(5)
            ->get();
        $comments = Comment::where('news_id', $id)
            ->latest()
            ->get();

        

        return view('detail-news', compact('news', 'trending', 'related', 'comments'));
    }
   
    // ===================== STORE =====================
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'category' => 'required',
        ]);

        News::create([
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'status' => 'draft',
            'views' => 0,
            'is_live' => 0,
            'is_trending' => 0,
        ]);

        return redirect('/admin/news')->with('success', 'News created successfully');
    }

    // ===================== UPDATE =====================
    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $news->update([
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
        ]);

        return redirect('/admin/news')->with('success', 'News updated successfully');
    }

    // ===================== LIVE =====================
    public function live()
    {
        $liveNews = News::where('is_live', 1)
            ->where('status', 'published')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('live', compact('liveNews'));
    }

    // ===================== TRENDING =====================
    public function trending()
    {
        $news = News::where('is_trending', 1)
            ->where('status', 'published')
            ->orderBy('views', 'desc')
            ->paginate(12);

        return view('trending', compact('news'));
    }

    // ===================== ADMIN =====================
    public function create()
    {
        return view('admin.news.create');
    }

    public function adminIndex()
    {
        $news = News::latest()->paginate(10);
        return view('admin.news.index', compact('news'));
    }

    public function edit($id)
    {
        $news = News::findOrFail($id);
        return view('admin.news.edit', compact('news'));
    }

    public function delete($id)
    {
        $news = News::findOrFail($id);
        $news->delete();

        return redirect('/admin/news')->with('success', 'News deleted successfully');
    }

    public function toggle($id)
    {
        $news = News::findOrFail($id);

        $news->status = $news->status == 'draft' ? 'published' : 'draft';
        $news->save();

        return redirect('/admin/news')->with('success', 'Status updated!');
    }
    public function comment(Request $request, $id)
{
    $request->validate([
        'name' => 'required',
        'comment' => 'required',
    ]);

    Comment::create([
        'news_id' => $id,
        'name' => $request->name,
        'comment' => $request->comment
    ]);

    return back()->with('success', 'Comment added!');
}
    {
        return News::where('status', 'published')
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();
    }
    private function getPopular()
    {
    return News::where('status', 'published')
        ->orderBy('views', 'desc')
        ->take(5)
        ->get();
    }

   
}
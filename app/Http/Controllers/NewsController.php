<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\School;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::all();
        $schools = School::all();
        return view('news.index', compact('news', 'schools'));
    }

    public function create()
    {
        $schools = School::all();
        return view('news.create', compact('schools'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'school_id'    => 'required|exists:schools,id',
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'published_at' => 'nullable|date',
        ]);

        $data = [
            'school_id'    => $request->school_id,
            'title'        => $request->title,
            'content'      => $request->content,
            'published_at' => $request->published_at,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news_images', 'public');
        }

        News::create($data);

        return redirect()->route('news.index')->with('success', 'Новость добавлена!');
    }

    public function edit(News $news)
    {
        $schools = School::all();
        return view('news.edit', compact('news', 'schools'));
    }

    public function update(Request $request, News $news)
    {
        $request->validate([
            'school_id'    => 'required|exists:schools,id',
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'published_at' => 'nullable|date',
        ]);

        $data = [
            'school_id'    => $request->school_id,
            'title'        => $request->title,
            'content'      => $request->content,
            'published_at' => $request->published_at,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('news_images', 'public');
        }

        $news->update($data);

        return redirect()->route('news.index')->with('success', 'Новость обновлена!');
    }

    public function show(News $news)
    {
        return view('news.show', compact('news'));
    }

    public function destroy(News $news)
    {
        $news->delete();
        return redirect()->route('news.index')->with('success', 'Новость удалена!');
    }
}

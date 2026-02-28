<?php

namespace App\Http\Controllers;

use App\Models\Comic;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ComicController extends Controller
{
    // User: list comics
    public function index()
    {
        $comics = Comic::orderBy('created_at', 'desc')->get();
        return view('comics.index', compact('comics'));
    }

    // User: show single comic
    public function show($slug)
    {
        $comic = Comic::where('slug', $slug)->firstOrFail();
        return view('comics.show', compact('comic'));
    }

    // Admin: list
    public function adminIndex()
    {
        $comics = Comic::orderBy('created_at', 'desc')->get();
        return view('comics.admin.index', compact('comics'));
    }

    // Admin: show create form
    public function create()
    {
        return view('comics.admin.create');
    }

    // Admin: store
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'stock' => 'nullable|integer|min:0',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $data['slug'] = Str::slug($data['title']).'-'.Str::random(6);
        if (!isset($data['stock'])) {
            $data['stock'] = 0;
        }

        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $path = $file->store('covers', 'public');
            $data['cover'] = $path; // stored in storage/app/public/covers/...
        }

        Comic::create($data);

        return redirect()->route('comics.admin.index');
    }

    // Admin: edit
    public function edit(Comic $comic)
    {
        return view('comics.admin.edit', compact('comic'));
    }

    // Admin: update
    public function update(Request $request, Comic $comic)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'stock' => 'nullable|integer|min:0',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if ($comic->title !== $data['title']) {
            $data['slug'] = Str::slug($data['title']).'-'.Str::random(6);
        }

        if (!isset($data['stock'])) {
            $data['stock'] = $comic->stock ?? 0;
        }

        if ($request->hasFile('cover')) {
            // remove old cover if exists on public disk
            if (!empty($comic->cover) && Storage::disk('public')->exists($comic->cover)) {
                Storage::disk('public')->delete($comic->cover);
            }

            $file = $request->file('cover');
            $path = $file->store('covers', 'public');
            $data['cover'] = $path;
        }

        $comic->update($data);

        return redirect()->route('comics.admin.index');
    }

    // Admin: destroy
    public function destroy(Comic $comic)
    {
        if (!empty($comic->cover) && Storage::disk('public')->exists($comic->cover)) {
            Storage::disk('public')->delete($comic->cover);
        }

        $comic->delete();
        return back();
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlogPostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Auth::user()->blogPosts()->whereNull('archived_at');

        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('content', 'like', '%' . $request->search . '%');
            });
        }

        $posts = $query->withCount(['tweets' => function ($q) {
            $q->where('status', 'pending');
        }])->latest()->paginate(10);

        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        $post = Auth::user()->blogPosts()->create($validated);

        return redirect()->route('posts.show', $post)->with('success', 'Blog post created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(BlogPost $post)
    {
        $this->authorize('view', $post);

        $post->load(['tweets' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }]);

        $pendingCount = $post->tweets()->where('status', 'pending')->count();

        return view('posts.show', compact('post', 'pendingCount'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BlogPost $post)
    {
        $this->authorize('update', $post);
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BlogPost $post)
    {
        $this->authorize('update', $post);

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        $post->update($validated);

        return redirect()->route('posts.show', $post)->with('success', 'Blog post updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BlogPost $post)
    {
        $this->authorize('delete', $post);
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Blog post deleted successfully!');
    }

    /**
     * Archive the specified resource.
     */
    public function archive(BlogPost $post)
    {
        $this->authorize('update', $post);
        $post->update(['archived_at' => now()]);
        return redirect()->route('posts.index')->with('success', 'Blog post archived successfully!');
    }
}

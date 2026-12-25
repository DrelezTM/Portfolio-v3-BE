<?php

namespace App\Http\Controllers\Article;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Stevebauman\Purify\Facades\Purify;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'limit'  => 'nullable|integer|min:1|max:50',
        ]);

        $limit = $request->limit ?? 10;
        $search = $request->search;

        $query = Article::with(['user:id,username,fullname,role', 'category'])->latest();

        if (Auth::user()->role === 'author') {
            $query->where('user_id', Auth::id());
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")->orWhere('content', 'like', "%{$search}%");
            });
        }

        $articles = $query->paginate($limit);
        return response()->json([
            'message' => 'Get all articles success',
            'articles' => $articles
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:articles,slug|regex:/^[a-zA-Z0-9.-]+$/',
            'content' => 'required|string|min:10|max:100000',
            'description' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'status' => 'nullable|in:draft,published',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();
        $slug = Str::slug($validate['slug'], '-');

        if (Article::where('slug', $slug)->exists()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => ['slug' => ['The slug has already been taken.']]
        ], 422);

        $thumbnailPath = null;

        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('thumbnail', 'public');
        }

        $createArticle = Article::create([
            'user_id' => Auth::id(),
            'category_id' => $validate['category_id'] ?? null,
            'title' => $validate['title'],
            'slug' => $slug,
            'thumbnail' => $thumbnailPath,
            'description' => $validate['description'] ?? null,
            'content' => Purify::clean($validate['content']),
            'status' => $validate['status'] ?? 'published'
        ]);

        return response()->json([
            'message' => 'Create article success',
            'article' => $createArticle
        ], 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $article = Article::with(['user:id,username,fullname,role', 'category'])->where('id', $id)->first();

        if (!$article) return response()->json([
            'message' => 'Article not found'
        ], 404);

        if ((int)$article->user_id !== (int)Auth::id() && Auth::user()->role !== 'admin') return response()->json([
            'message' => 'Forbidden'
        ], 403);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'regex:/^[a-zA-Z0-9.-]+$/',
                Rule::unique('articles', 'slug')->ignore($article->id)
            ],
            'content' => 'required|string|min:10|max:100000',
            'description' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'status' => 'nullable|in:draft,published',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();
        $thumbnailPath = $article->thumbnail;
        $slug = Str::slug($validate['slug'], '-');

        if (Article::where('slug', $slug)->where('id', '!=', $article->id)->exists()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => ['slug' => ['The slug has already been taken.']]
        ], 422);

        if ($request->hasFile('thumbnail')) {
            if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
                Storage::disk('public')->delete($article->thumbnail);
            }

            $thumbnailPath = $request->file('thumbnail')->store('thumbnail', 'public');
        }

        $article->update([
            'title' => $validate['title'],
            'slug' => $slug,
            'thumbnail' => $thumbnailPath,
            'description' => $validate['description'] ?? null,
            'content' => Purify::clean($validate['content']),
            'category_id' => $validate['category_id'] ?? null,
            'status' => $validate['status'] ?? $article->status
        ]);

         return response()->json([
            'message' => 'Update article success',
            'article' => $article->fresh()
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $article = Article::with(['user:id,username,fullname,role', 'category'])->find($id);

        if (!$article) return response()->json([
            'message' => 'Article not found'
        ], 404);

        if ((int)$article->user_id !== (int)Auth::id() && Auth::user()->role !== 'admin') return response()->json([
            'message' => 'Forbidden'
        ], 403);

        if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
            Storage::disk('public')->delete($article->thumbnail);
        }

        $this->deleteUnreferencedContentImages($article);

        $article->delete();
        return response()->json([
            'message' => 'Delete article success'
        ], 200);
    }

    private function deleteUnreferencedContentImages(Article $article): void
    {
        if (!$article->content) {
            return;
        }

        if (!preg_match_all('/\/storage\/(articles\/content\/[^\s"\'<>]+)/', $article->content, $matches)) {
            return;
        }

        foreach (array_unique($matches[1]) as $path) {
            $stillReferenced = Article::where('id', '!=', $article->id)
                ->where('content', 'like', "%{$path}%")
                ->exists();

            if (!$stillReferenced && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }
    }

    /**
     * Upload an inline image for article rich text content.
     */
    public function uploadImage(Request $request)
    {
        $rateLimitKey = 'post-image-upload:' . Auth::id();
        if (RateLimiter::tooManyAttempts($rateLimitKey, 20)) {
            return response()->json([
                'message' => 'Upload quota exceeded. Please try again later.',
            ], 429);
        }

        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:2048',
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        RateLimiter::hit($rateLimitKey, 3600);
        $path = $request->file('image')->store('articles/content/' . Auth::id(), 'public');

        return response()->json([
            'message' => 'Upload image success',
            'path' => $path,
            'url' => asset('storage/' . $path),
        ], 201);
    }
}

<?php

namespace App\Http\Controllers\Tag;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TagController extends Controller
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

        $query = Tag::withCount(['projects', 'journeys'])->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%");
            });
        }

        $tags = $query->paginate($limit);

        return response()->json([
            'message' => 'Get all tags success',
            'tags' => $tags
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'slug' => 'required|string|unique:tags,slug|regex:/^[a-zA-Z0-9.-]+$/',
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();
        $slug = Str::slug($validate['slug'], '-');

        $tag = Tag::where('slug', $slug)->first();
        if ($tag) return response()->json([
            'message' => 'Invalid field',
            'errors'  => ['slug' => ['The slug has already been taken.']]
        ], 422);

        $createTag = Tag::create([
            'name' => $validate['name'],
            'slug' => $slug,
            'description' => $validate['description'] ?? null
        ]);

        return response()->json([
            'message' => 'Create tag success',
            'tag' => $createTag
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        $tag = Tag::with([
            'projects' => fn($q) => $q->with('tags')->latest(),
            'journeys' => fn($q) => $q->with('tags')->orderBy('start_date', 'desc'),
        ])->where('slug', $slug)->first();
        if (!$tag) return response()->json([
            'message' => 'Tag not found'
        ], 404);

        return response()->json([
            'message' => 'Get tag success',
            'tag' => $tag
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tag = Tag::where('id', $id)->first();
        if (!$tag) return response()->json([
            'message' => 'Tag not found'
        ], 404);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'slug' => [
                'required',
                'regex:/^[a-zA-Z0-9.-]+$/',
                Rule::unique('tags', 'slug')->ignore($tag->id)
            ],
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();
        $slug = Str::slug($validate['slug'], '-');

        if (Tag::where('slug', $slug)->where('id', '!=', $tag->id)->exists()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => ['slug' => ['The slug has already been taken.']]
        ], 422);

        $tag->update([
            'name' => $validate['name'],
            'slug' => $slug,
            'description' => $validate['description'] ?? null
        ]);

        return response()->json([
            'message' => 'Update tag success',
            'tag' => $tag->fresh()
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tag = Tag::where('id', $id)->first();
        if (!$tag) return response()->json([
            'message' => 'Tag not found'
        ], 404);

        $tag->delete();

        return response()->json([
            'message' => 'Delete tag success'
        ], 200);
    }
}

<?php

namespace App\Http\Controllers\Technology;

use App\Http\Controllers\Controller;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TechnologyController extends Controller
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

        $query = Technology::latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%");
            });
        }

        $technologies = $query->paginate($limit);

        return response()->json([
            'message' => 'Get all technologies success',
            'technologies' => $technologies
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'slug' => 'required|string|unique:technologies,slug|regex:/^[a-zA-Z0-9.-]+$/',
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();
        $slug = Str::slug($validate['slug'], '-');

        $technology = Technology::where('slug', $slug)->first();
        if ($technology) return response()->json([
            'message' => 'Invalid field',
            'errors'  => ['slug' => ['The slug has already been taken.']]
        ], 422);

        $createTechnology = Technology::create([
            'name' => $validate['name'],
            'slug' => $slug,
            'description' => $validate['description'] ?? null
        ]);

        return response()->json([
            'message' => 'Create technology success',
            'technology' => $createTechnology
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        $technology = Technology::where('slug', $slug)->first();
        if (!$technology) return response()->json([
            'message' => 'Technology not found'
        ], 404);

        return response()->json([
            'message' => 'Get technology success',
            'technology' => $technology
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $technology = Technology::where('id', $id)->first();
        if (!$technology) return response()->json([
            'message' => 'Technology not found'
        ], 404);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'slug' => [
                'required',
                'regex:/^[a-zA-Z0-9.-]+$/',
                Rule::unique('technologies', 'slug')->ignore($technology->id)
            ],
            'description' => 'nullable|string'
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();
        $slug = Str::slug($validate['slug'], '-');

        if (Technology::where('slug', $slug)->where('id', '!=', $technology->id)->exists()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => ['slug' => ['The slug has already been taken.']]
        ], 422);

        $technology->update([
            'name' => $validate['name'],
            'slug' => $slug,
            'description' => $validate['description'] ?? null
        ]);

        return response()->json([
            'message' => 'Update technology success',
            'technology' => $technology->fresh()
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $technology = Technology::where('id', $id)->first();
        if (!$technology) return response()->json([
            'message' => 'Technology not found'
        ], 404);

        $technology->delete();

        return response()->json([
            'message' => 'Delete technology success'
        ], 200);
    }
}

<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProjectController extends Controller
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

        $query = Project::with('technologies')->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('description', 'like', "%{$search}%");
            });
        }

        $projects = $query->paginate($limit);

        return response()->json([
            'message' => 'Get all projects success',
            'projects' => $projects
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // assuming image upload or string path later, but validation for string or image depends on how the user handles it. We'll use string since the user specified "thumbnail (image, nullable)" which could mean file upload.
            'github' => 'nullable|url',
            'github2' => 'nullable|url',
            'url' => 'nullable|url',
            'technology_ids' => 'nullable|array',
            'technology_ids.*' => 'exists:technologies,id'
        ]);

        // Wait, if it's an image upload, it should be handled differently. Let's make it string for now or check how other controllers do it.
        // The user wrote: "thumbnail (image, nullable)" -> this probably means a file upload.
        // Let's implement basic file upload logic if it's a file, otherwise assume it's a string.

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('projects', 'public');
        }

        $project = Project::create([
            'name' => $validate['name'],
            'description' => $validate['description'] ?? null,
            'thumbnail' => $thumbnailPath,
            'github' => $validate['github'] ?? null,
            'github2' => $validate['github2'] ?? null,
            'url' => $validate['url'] ?? null,
        ]);

        if (isset($validate['technology_ids'])) {
            $project->technologies()->sync($validate['technology_ids']);
        }

        return response()->json([
            'message' => 'Create project success',
            'project' => $project->load('technologies')
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $project = Project::with('technologies')->where('id', $id)->first();
        if (!$project) return response()->json([
            'message' => 'Project not found'
        ], 404);

        return response()->json([
            'message' => 'Get project success',
            'project' => $project
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $project = Project::where('id', $id)->first();
        if (!$project) return response()->json([
            'message' => 'Project not found'
        ], 404);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'github' => 'nullable|url',
            'github2' => 'nullable|url',
            'url' => 'nullable|url',
            'technology_ids' => 'nullable|array',
            'technology_ids.*' => 'exists:technologies,id'
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();

        $thumbnailPath = $project->thumbnail;
        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail && Storage::disk('public')->exists($project->thumbnail)) {
                Storage::disk('public')->delete($project->thumbnail);
            }

            $thumbnailPath = $request->file('thumbnail')->store('projects', 'public');
        }

        $project->update([
            'name' => $validate['name'],
            'description' => $validate['description'] ?? null,
            'thumbnail' => $thumbnailPath,
            'github' => $validate['github'] ?? null,
            'github2' => $validate['github2'] ?? null,
            'url' => $validate['url'] ?? null,
        ]);

        if (isset($validate['technology_ids'])) {
            $project->technologies()->sync($validate['technology_ids']);
        }

        return response()->json([
            'message' => 'Update project success',
            'project' => $project->load('technologies')
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $project = Project::where('id', $id)->first();
        if (!$project) return response()->json([
            'message' => 'Project not found'
        ], 404);

        if ($project->thumbnail && Storage::disk('public')->exists($project->thumbnail)) {
            Storage::disk('public')->delete($project->thumbnail);
        }

        $project->delete();

        return response()->json([
            'message' => 'Delete project success'
        ], 200);
    }
}

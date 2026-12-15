<?php

namespace App\Http\Controllers\Journey;

use App\Http\Controllers\Controller;
use App\Models\Journey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JourneyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $journeys = Journey::with('tags')->orderBy('start_date', 'desc')->get();

        $education = [];
        $experience = [];

        foreach ($journeys as $journey) {
            if ($journey->type === 'education') {
                $education[] = $journey;
            } else {
                $experience[] = $journey;
            }
        }

        return response()->json([
            'message' => 'Get all journeys success',
            'journeys' => [
                'education' => $education,
                'experience' => $experience
            ]
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:experience,education',
            'title' => 'required|string',
            'organization' => 'required|string',
            'location' => 'required|string',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'employement_type' => 'nullable|string',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id'
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();

        $journey = Journey::create([
            'type' => $validate['type'],
            'title' => $validate['title'],
            'organization' => $validate['organization'],
            'location' => $validate['location'],
            'description' => $validate['description'] ?? null,
            'start_date' => $validate['start_date'],
            'end_date' => $validate['end_date'] ?? null,
            'employement_type' => $validate['employement_type'] ?? null,
        ]);

        if (isset($validate['tag_ids'])) {
            $journey->tags()->sync($validate['tag_ids']);
        }

        return response()->json([
            'message' => 'Create journey success',
            'journey' => $journey->load('tags')
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $journey = Journey::with('tags')->where('id', $id)->first();
        if (!$journey) return response()->json([
            'message' => 'Journey not found'
        ], 404);

        return response()->json([
            'message' => 'Get journey success',
            'journey' => $journey
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $journey = Journey::where('id', $id)->first();
        if (!$journey) return response()->json([
            'message' => 'Journey not found'
        ], 404);

        $validator = Validator::make($request->all(), [
            'type' => 'required|in:experience,education',
            'title' => 'required|string',
            'organization' => 'required|string',
            'location' => 'required|string',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'employement_type' => 'nullable|string',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id'
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();

        $journey->update([
            'type' => $validate['type'],
            'title' => $validate['title'],
            'organization' => $validate['organization'],
            'location' => $validate['location'],
            'description' => $validate['description'] ?? null,
            'start_date' => $validate['start_date'],
            'end_date' => $validate['end_date'] ?? null,
            'employement_type' => $validate['employement_type'] ?? null,
        ]);

        if (isset($validate['tag_ids'])) {
            $journey->tags()->sync($validate['tag_ids']);
        }

        return response()->json([
            'message' => 'Update journey success',
            'journey' => $journey->load('tags')
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $journey = Journey::where('id', $id)->first();
        if (!$journey) return response()->json([
            'message' => 'Journey not found'
        ], 404);

        $journey->delete();

        return response()->json([
            'message' => 'Delete journey success'
        ], 200);
    }
}

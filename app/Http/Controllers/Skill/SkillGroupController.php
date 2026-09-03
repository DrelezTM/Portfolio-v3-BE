<?php

namespace App\Http\Controllers\Skill;

use App\Http\Controllers\Controller;
use App\Models\SkillGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SkillGroupController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'limit'  => 'nullable|integer|min:1|max:50',
        ]);

        $limit = $request->limit ?? 10;
        $search = $request->search;

        $query = SkillGroup::with('items')->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $groups = $query->paginate($limit);
        return response()->json([
            'message' => 'Get all skill group success',
            'skills' => $groups
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();

        if (!SkillGroup::whereKey($validate['article_id'])->exists()) return response()->json([
            'message' => 'Skill group not found'
        ], 404);

        $createGroup = SkillGroup::create([ 'name' => $validate['name'] ]);

        return response()->json([
            'message' => 'Create skill group success',
            'skill' => $createGroup
        ], 201);
    }

    public function show($id)
    {
        $groups = SkillGroup::with('items')->where('id', $id)->first();
        if (!$groups) return response()->json([
            'message' => 'Skill group not found'
        ], 404);

        return response()->json([
            'message' => 'Get skill group success',
            'skill' => $groups
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $groups = SkillGroup::where('id', $id)->first();
        if (!$groups) return response()->json([
            'message' => 'Skill group not found'
        ], 404);

        $validator = Validator::make($request->all(), [ 'name' => 'required|string' ]);

        $validate = $validator->validate();

        $groups->update([ 'name' => $validate['name'] ]);

        return response()->json([
            'message' => 'Update skill group success',
            'skill' => $groups->fresh()
        ], 200);
    }

    public function destroy($id)
    {
        $group = SkillGroup::where('id', $id)->first();
        if (!$group) return response()->json([
            'message' => 'Skill group not found'
        ], 404);

        $group->delete();

        return response()->json([
            'message' => 'Skill group deleted successfully'
        ], 200);
    }
}

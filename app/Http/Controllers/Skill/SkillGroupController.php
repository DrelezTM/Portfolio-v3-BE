<?php

namespace App\Http\Controllers\Skill;

use App\Http\Controllers\Controller;
use App\Models\SkillGroup;
use Illuminate\Http\Request;

class SkillGroupController extends Controller
{
    public function index()
    {
        $groups = SkillGroup::with('items')->get();
        return response()->json($groups);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $group = SkillGroup::create($request->only('name'));

        return response()->json($group, 201);
    }

    public function show($id)
    {
        $group = SkillGroup::with('items')->findOrFail($id);
        return response()->json($group);
    }

    public function update(Request $request, $id)
    {
        $group = SkillGroup::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $group->update($request->only('name'));

        return response()->json($group);
    }

    public function destroy($id)
    {
        $group = SkillGroup::findOrFail($id);
        $group->delete();

        return response()->json(['message' => 'Skill group deleted successfully']);
    }
}

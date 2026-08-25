<?php

namespace App\Http\Controllers\Skill;

use App\Http\Controllers\Controller;
use App\Models\SkillItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SkillItemController extends Controller
{
    public function index()
    {
        $items = SkillItem::with('group')->get();
        return response()->json($items);
    }

    public function store(Request $request)
    {
        $request->validate([
            'skill_group_id' => 'required|exists:skill_groups,id',
            'name' => 'required|string|max:255',
            'icon' => 'required|file|mimes:svg,svg+xml|max:2048',
        ]);

        $iconPath = null;
        if ($request->hasFile('icon')) {
            $iconPath = $request->file('icon')->store('skills/icons', 'public');
        }

        $item = SkillItem::create([
            'skill_group_id' => $request->skill_group_id,
            'name' => $request->name,
            'icon' => $iconPath,
        ]);

        return response()->json($item, 201);
    }

    public function show($id)
    {
        $item = SkillItem::with('group')->findOrFail($id);
        return response()->json($item);
    }

    public function update(Request $request, $id)
    {
        $item = SkillItem::findOrFail($id);

        $request->validate([
            'skill_group_id' => 'sometimes|required|exists:skill_groups,id',
            'name' => 'sometimes|required|string|max:255',
            'icon' => 'sometimes|nullable|file|mimes:svg,svg+xml|max:2048',
        ]);

        $data = $request->only(['skill_group_id', 'name']);

        if ($request->hasFile('icon')) {
            // Delete old icon if exists
            if ($item->icon && Storage::disk('public')->exists($item->icon)) {
                Storage::disk('public')->delete($item->icon);
            }
            $data['icon'] = $request->file('icon')->store('skills/icons', 'public');
        }

        $item->update($data);

        return response()->json($item);
    }

    public function destroy($id)
    {
        $item = SkillItem::findOrFail($id);
        
        // Delete icon file if it exists
        if ($item->icon && Storage::disk('public')->exists($item->icon)) {
            Storage::disk('public')->delete($item->icon);
        }

        $item->delete();

        return response()->json(['message' => 'Skill item deleted successfully']);
    }
}

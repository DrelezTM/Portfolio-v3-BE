<?php

namespace App\Http\Controllers\Skill;

use App\Http\Controllers\Controller;
use App\Models\SkillItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class SkillItemController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'limit'  => 'nullable|integer|min:1|max:50',
        ]);

        $limit = $request->limit ?? 10;
        $search = $request->search;

        $query = SkillItem::with('group')->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $items = $query->paginate($limit);
        return response()->json([
            'message' => 'Get all skill items success',
            'skills' => $items
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'skill_group_id' => 'required|exists:skill_groups,id',
            'name' => 'required|string|max:255',
            'icon' => 'required|file|mimes:svg|max:2048'
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();

        $iconPath = null;
        if ($request->hasFile('icon')) {
            $iconPath = $request->file('icon')->store('skills/icons', 'public');
        }

        $createItem = SkillItem::create([
            'skill_group_id' => $validate['skill_group_id'],
            'name' => $validate['name'],
            'icon' => $iconPath,
        ]);

        return response()->json([
            'message' => 'Create skill item success',
            'skill' => $createItem
        ], 201);
    }

    public function show($id)
    {
        $items = SkillItem::with('group')->where('id', $id)->first();
        if (!$items) return response()->json([
            'message' => 'Skill item not found'
        ], 404);

        return response()->json([
            'message' => 'Get skill item success',
            'skill' => $items
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'skill_group_id' => 'sometimes|required|exists:skill_groups,id',
            'name' => 'sometimes|required|string|max:255',
            'icon' => 'sometimes|nullable|file|mimes:svg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Invalid field',
                'errors' => $validator->errors(),
            ], 422);
        }

        $item = SkillItem::find($id);
        if (!$item) return response()->json([
            'message' => 'Skill item not found'
        ], 404);

        $data = $request->only([ 'skill_group_id', 'name', ]);

        if ($request->hasFile('icon')) {
            // Hapus icon lama jika ada
            if ($item->icon && Storage::disk('public')->exists($item->icon)) {
                Storage::disk('public')->delete($item->icon);
            }

            // Simpan icon baru
            $data['icon'] = $request->file('icon')->store( 'skills/icons', 'public' );
        }

        $item->update($data);
        $item->refresh();

        return response()->json([
            'message' => 'Update skill item success',
            'skill' => $item,
        ], 200);
    }

    public function destroy($id)
    {
        $item = SkillItem::where('id', $id)->first();
        if (!$item) return response()->json([
            'message' => 'Skill item not found'
        ], 404);
        
        // Delete icon file if it exists
        if ($item->icon && Storage::disk('public')->exists($item->icon)) {
            Storage::disk('public')->delete($item->icon);
        }

        $item->delete();

        return response()->json([
            'message' => 'Delete skill item success'
        ], 200);
    }
}

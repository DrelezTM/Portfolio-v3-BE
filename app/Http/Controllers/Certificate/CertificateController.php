<?php

namespace App\Http\Controllers\Certificate;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CertificateController extends Controller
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

        $query = Certificate::latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")->orWhere('issuer', 'like', "%{$search}%");
            });
        }

        $certificates = $query->paginate($limit);

        return response()->json([
            'message' => 'Get all certificates success',
            'certificates' => $certificates
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string',
            'type' => 'required|in:competition,training',
            'issuer' => 'required|string',
            'url' => 'nullable|url',
            'date' => 'required|date'
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();

        $certificate = Certificate::create([
            'title' => $validate['title'],
            'type' => $validate['type'],
            'issuer' => $validate['issuer'],
            'url' => $validate['url'] ?? null,
            'date' => $validate['date']
        ]);

        return response()->json([
            'message' => 'Create certificate success',
            'certificate' => $certificate
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $certificate = Certificate::where('id', $id)->first();
        if (!$certificate) return response()->json([
            'message' => 'Certificate not found'
        ], 404);

        return response()->json([
            'message' => 'Get certificate success',
            'certificate' => $certificate
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $certificate = Certificate::where('id', $id)->first();
        if (!$certificate) return response()->json([
            'message' => 'Certificate not found'
        ], 404);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string',
            'type' => 'required|in:competition,training',
            'issuer' => 'required|string',
            'url' => 'nullable|url',
            'date' => 'required|date'
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();

        $certificate->update([
            'title' => $validate['title'],
            'type' => $validate['type'],
            'issuer' => $validate['issuer'],
            'url' => $validate['url'] ?? null,
            'date' => $validate['date']
        ]);

        return response()->json([
            'message' => 'Update certificate success',
            'certificate' => $certificate->fresh()
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $certificate = Certificate::where('id', $id)->first();
        if (!$certificate) return response()->json([
            'message' => 'Certificate not found'
        ], 404);

        $certificate->delete();

        return response()->json([
            'message' => 'Delete certificate success'
        ], 200);
    }
}

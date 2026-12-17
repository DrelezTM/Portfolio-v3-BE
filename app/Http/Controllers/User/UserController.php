<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'limit'  => 'nullable|integer|min:1|max:50',
            'role'  => 'nullable|in:admin,author',
        ]);

        $limit = $request->limit ?? 10;
        $search = $request->search;
        $role = $request->role;

        $query = User::with([
            'articles:id,user_id,category_id,title,slug,status,created_at',
            'articles.category:id,name,slug'
        ]);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('fullname', 'like', "%{$search}%")->orWhere('username', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role) {
            $query->where('role', $role);
        }

        $users = $query->paginate($limit);
        return response()->json([
            'message' => 'Get all users success',
            'users' => $users
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = User::with([
            'articles:id,user_id,category_id,title,slug,status,created_at',
            'articles.category:id,name,slug'
        ])->where('id', $id)->first();
        if (!$user) return response()->json([
            'message' => 'User not found'
        ], 404);

        return response()->json([
            'message' => 'Get user success',
            'user' => $user
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::where('id', $id)->first();
        if (!$user) return response()->json([
            'message' => 'User not found'
        ], 404);

        $user->delete();

        return response()->json([
            'message' => 'Delete user success'
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::where('id', $id)->first();
        if (!$user) return response()->json([
            'message' => 'User not found'
        ], 404);

        $validator = Validator::make($request->all(), [
            'fullname' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id)
            ],
            'role' => 'required|in:admin,author'
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();

        $user->forceFill([
            'fullname' => $validate['fullname'],
            'email' => $validate['email'],
            'role' => $validate['role'],
        ])->save();

        return response()->json([
            'message' => 'Update user success',
            'user' => $user->fresh()
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fullname' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'unique:users,username',
                'regex:/^[A-Za-z][A-Za-z0-9_]*$/'
            ],
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,author'
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();
        $user = new User();
        $user->forceFill([
            'fullname' => $validate['fullname'],
            'username' => $validate['username'],
            'email' => $validate['email'],
            'password' => Hash::make($validate['password']),
            'role' => $validate['role'],
        ]);
        $user->save();

        return response()->json([
            'message' => 'Create user success',
            'user' => [
                'id' => $user->id,
                'fullname' => $user->fullname,
                'username' => $user->username,
                'email' => $user->email,
                'role' => $user->role ?? 'author',
            ]
        ], 201);
    }
}

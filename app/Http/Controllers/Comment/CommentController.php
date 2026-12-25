<?php

namespace App\Http\Controllers\Comment;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    private function canManageComment(Comment $comment): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        if ($user->role === 'admin') {
            return true;
        }

        return (int) $comment->article?->user_id === (int) $user->id;
    }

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

        $query = Comment::with(['article:id,title,slug'])->latest();

        if (Auth::user()?->role !== 'admin') {
            $query->whereHas('article', function ($q) {
                $q->where('user_id', Auth::id());
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('message', 'like', "%{$search}%");
            });
        }

        $comments = $query->paginate($limit);
        $comments->getCollection()->each->makeVisible('email');

        return response()->json([
            'message' => 'Get all comments success',
            'comments' => $comments
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'message' => 'required|string|max:5000',
            'article_id' => 'required|integer'
        ]);

        if ($validator->fails()) return response()->json([
            'message' => 'Invalid field',
            'errors'  => $validator->errors()
        ], 422);

        $validate = $validator->validate();

        if (!Article::whereKey($validate['article_id'])->where('status', 'published')->exists()) return response()->json([
            'message' => 'Article not found'
        ], 404);

        $createComment = Comment::create([
            'name' => $validate['name'],
            'email' => $validate['email'],
            'message' => $validate['message'],
            'article_id' => $validate['article_id'],
            'is_approved' => false
        ]);

        return response()->json([
            'message' => 'Create comment success',
            'comment' => $createComment
        ], 201);
    }

    /**
     * Toggle the approved status of the specified comment.
     */
    public function approve(string $id)
    {
        $comment = Comment::with('article:id,user_id')->find($id);
        if (!$comment) return response()->json([
            'message' => 'Comment not found'
        ], 404);

        if (!$this->canManageComment($comment)) return response()->json([
            'message' => 'Forbidden'
        ], 403);

        $comment->update([
            'is_approved' => !$comment->is_approved
        ]);

        return response()->json([
            'message' => 'Update comment approval status success',
            'comment' => $comment->fresh()
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $comment = Comment::with('article:id,user_id')->where('id', $id)->first();
        if (!$comment) return response()->json([
            'message' => 'Comment not found'
        ], 404);

        if (!$this->canManageComment($comment)) return response()->json([
            'message' => 'Forbidden'
        ], 403);

        $comment->delete();

        return response()->json([
            'message' => 'Delete comment success'
        ], 200);
    }
}

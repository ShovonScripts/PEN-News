<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'article_id' => [
                'required',
                Rule::exists('articles', 'id')->where('status', 'published')->whereNull('deleted_at'),
            ],
            'body' => 'required|string|max:2000',
            'parent_id' => [
                'nullable',
                Rule::exists('comments', 'id')->where('article_id', $request->input('article_id')),
            ],
        ]);

        Comment::create([
            'article_id' => $validated['article_id'],
            'user_id' => Auth::id(),
            'body' => $validated['body'],
            'parent_id' => $validated['parent_id'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'আপনার মন্তব্য জমা হয়েছে। পর্যালোচনার পর তা প্রকাশ করা হবে।');
    }
}

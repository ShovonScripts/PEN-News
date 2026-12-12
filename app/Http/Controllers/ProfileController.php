<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(): View
    {
        $user = Auth::user()->load(['district', 'comments.article', 'likedArticles' => function ($q) {
            $q->where('status', 'published')->latest('published_at');
        }]);

        $comments = $user->comments()->with('article')->latest()->paginate(10, ['*'], 'comments_page');
        $likedArticles = $user->likedArticles()
            ->where('status', 'published')
            ->with('category')
            ->latest('published_at')
            ->paginate(10, ['*'], 'liked_page');
        $savedArticles = Article::whereIn('id', $user->savedArticles()->pluck('article_id'))
            ->where('status', 'published')
            ->with('category')
            ->latest('published_at')
            ->paginate(10, ['*'], 'saved_page');

        return view('profile.show', compact('user', 'comments', 'likedArticles', 'savedArticles'));
    }

    public function edit(): View
    {
        $user = Auth::user()->load('district');
        $districts = District::orderBy('name_bn')->get();

        return view('profile.edit', compact('user', 'districts'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20|unique:users,phone,'.$user->id,
            'country' => 'nullable|string|max:100',
            'birthday' => 'nullable|date',
            'gender' => 'nullable|string|in:পুরুষ,নারী,অন্যান্য',
            'district_id' => 'nullable|exists:districts,id',
            'upazila' => 'nullable|string|max:255',
            'school_name' => 'nullable|string|max:255',
            'designation' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $oldAvatar = $user->avatar;

            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');

            // Delete the previously stored local file (skip external URLs).
            if ($oldAvatar
                && (str_starts_with($oldAvatar, 'users/') || str_starts_with($oldAvatar, 'avatars/'))
                && ! preg_match('#^(https?://|data:|//)#i', $oldAvatar)) {
                Storage::disk('public')->delete($oldAvatar);
            }
        } else {
            unset($validated['avatar']);
        }

        $user->update($validated);

        return redirect()->route('profile.show')
            ->with('success', 'প্রোফাইল আপডেট করা হয়েছে!');
    }
}

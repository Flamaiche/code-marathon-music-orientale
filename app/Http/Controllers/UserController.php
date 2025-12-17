<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function show(User $user): View
    {
        $user->load([
            'likes.rythme',
            'likes.accessibilite',
            'likes.conclusion',
            'suiveurs',
            'suivis',
        ]);

        $likedArticles = $user->likes;

        $favoriteRythmes = $likedArticles
            ->pluck('rythme')
            ->filter()
            ->groupBy('id')
            ->sortByDesc(fn($group) => $group->count())
            ->take(3);

        $favoriteAmbiances = $likedArticles
            ->pluck('accessibilite')
            ->filter()
            ->groupBy('id')
            ->sortByDesc(fn($group) => $group->count())
            ->take(3);

        $followersCount = $user->suiveurs()->count();
        $followingsCount = $user->suivis()->count();

        $isFollowing = auth()->check()
            ? auth()->user()->suivis()->where('suivi_id', $user->id)->exists()
            : false;

        return view('users.show', compact(
            'user',
            'likedArticles',
            'favoriteRythmes',
            'favoriteAmbiances',
            'followersCount',
            'followingsCount',
            'isFollowing',
        ));
    }

    public function toggleFollow(User $user): RedirectResponse
    {
        $me = auth()->user();

        if ($me->id === $user->id) {
            abort(403);
        }

        $already = $me->suivis()
            ->where('suivi_id', $user->id)
            ->exists();

        if ($already) {
            $me->suivis()->detach($user->id);
        } else {
            $me->suivis()->attach($user->id);
        }

        return back();
    }
}

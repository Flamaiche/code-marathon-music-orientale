<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Avis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvisController extends Controller
{
    public function store(Request $request, Article $article)
    {
        $validated = $request->validate([
            'contenu' => ['required', 'string', 'min:3'],
        ]);

        Avis::create([
            'contenu'    => $validated['contenu'],
            'article_id' => $article->id,
            'user_id'    => Auth::id(),
        ]);

        return redirect()
            ->route('articles.show', $article)
            ->with('success', 'Votre avis a bien été ajouté.');
    }
}

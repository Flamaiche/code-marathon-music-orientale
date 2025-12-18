<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Avis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvisController extends Controller
{
    // Formulaire de création d’un avis pour un article
    public function create(Article $article)
    {
        return view('avis.create', compact('article'));
    }

    // Enregistrer un nouvel avis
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

    // Afficher un avis précis
    public function show(Article $article, Avis $avis)
    {
        return view('avis.show', [
            'article' => $article,
            'avis'    => $avis,
        ]);
    }

    // Formulaire d’édition
    public function edit(Article $article, Avis $avis)
    {
        $this->authorize('update', $avis); // si tu as une policy AvisPolicy [web:200]

        return view('avis.edit', [
            'article' => $article,
            'avis'    => $avis,
        ]);
    }

    // Mettre à jour un avis
    public function update(Request $request, Article $article, Avis $avis)
    {
        $this->authorize('update', $avis);

        $validated = $request->validate([
            'contenu' => ['required', 'string', 'min:3'],
        ]);

        $avis->update([
            'contenu' => $validated['contenu'],
        ]);

        return redirect()
            ->route('articles.show', $article)
            ->with('success', 'Votre avis a bien été modifié.');
    }

    // Supprimer un avis
    public function destroy(Article $article, Avis $avis)
    {
        $this->authorize('delete', $avis);

        $avis->delete();

        return redirect()
            ->route('articles.show', $article)
            ->with('success', 'Votre avis a bien été supprimé.');
    }
}

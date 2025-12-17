<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Article::class);

        $query = Article::query()
            ->where('en_ligne', true)
            ->with(['editeur', 'rythme', 'accessibilite', 'conclusion']);

        if ($request->filled('rythme')) {
            $query->where('rythme_id', $request->input('rythme'));
        }

        if ($request->filled('accessibilite')) {
            $query->where('accessibilite_id', $request->input('accessibilite'));
        }

        if ($request->filled('conclusion')) {
            $query->where('conclusion_id', $request->input('conclusion'));
        }

        $articles = $query->get();

        return view('articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Article::class);

        return view('articles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Article::class);

        $validated = $request->validate([
            'titre'          => 'required|string|max:255',
            'resume'         => 'required|string',
            'texte'          => 'required|string',
            'image'          => 'required|string',      // ou 'image' si upload
            'media'          => 'nullable|string',
            'en_ligne'       => 'nullable|boolean',
            'rythme_id'      => 'required|exists:rythmes,id',
            'accessibilite_id' => 'required|exists:accessibilites,id',
            'conclusion_id'  => 'required|exists:conclusions,id',
        ]);

        $article = Article::create([
            'titre'           => $validated['titre'],
            'resume'          => $validated['resume'],
            'texte'           => $validated['texte'],
            'image'           => $validated['image'],
            'media'           => $validated['media'] ?? null,
            'en_ligne'        => (bool) $validated['en_ligne'] ?? false,
            'nb_vues'         => 0,
            'user_id'         => auth()->id(), // auteur = utilisateur connecté
            'rythme_id'       => $validated['rythme_id'],
            'accessibilite_id'=> $validated['accessibilite_id'],
            'conclusion_id'   => $validated['conclusion_id'],
        ]);

        return redirect()
            ->route('articles.show', $article)
            ->with('success', 'Article créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        $article->load([
            'editeur',
            'rythme',
            'accessibilite',
            'conclusion',
            'avis',
            'likes',
        ]);

        if (!$article->en_ligne && auth()->id() !== $article->user_id) {
            abort(404);
        }

        $article->increment('nb_vues');

        $currentReaction = null;

        if (auth()->check()) {
            $currentReaction = $article->likes
                ->firstWhere('id', auth()->id())?->pivot->nature;
        }

        $likesCount = $article->likes()
            ->wherePivot('nature', 1)
            ->count(); // [web:307][web:308]

        $dislikesCount = $article->likes()
            ->wherePivot('nature', -1)
            ->count();

        return view('articles.show', compact('article', 'currentReaction', 'likesCount', 'dislikesCount'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        $this->authorize('update', $article);

        return view('articles.edit', compact('article'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $article)
    {
        $this->authorize('update', $article);

        $validated = $request->validate([
            'titre'             => 'required|string|max:255',
            'resume'            => 'required|string',
            'texte'             => 'required|string',
            'image'             => 'required|string',
            'media'             => 'nullable|string',
            'en_ligne'          => 'nullable|boolean',
            'rythme_id'         => 'required|exists:rythmes,id',
            'accessibilite_id'  => 'required|exists:accessibilites,id',
            'conclusion_id'     => 'required|exists:conclusions,id',
        ]);

        $article->update([
            'titre'             => $validated['titre'],
            'resume'            => $validated['resume'],
            'texte'             => $validated['texte'],
            'image'             => $validated['image'],
            'media'             => $validated['media'] ?? $article->media,
            'en_ligne'          => (bool) ($validated['en_ligne'] ?? false),
            'rythme_id'         => $validated['rythme_id'],
            'accessibilite_id'  => $validated['accessibilite_id'],
            'conclusion_id'     => $validated['conclusion_id'],
        ]);

        return redirect()
            ->route('articles.show', $article)
            ->with('success', 'Article mis à jour.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);

        $article->delete();

        return redirect()
            ->route('articles.index')
            ->with('success', 'Article supprimé.');
    }

    public function activate(Article $article)
    {
        $this->authorize('publish', $article);

        $article->update([
            'en_ligne'  => true
        ]);

        return back()->with('sucess', 'Article activé');
    }

    public function react(Request $request, Article $article)
    {
        $this->authorize('view', $article);

        $data = $request->validate([
            'nature' => ['required', 'in:1,-1'],
        ]);

        $user = $request->user();
        $newNature = (int) $data['nature'];

        $existing = $user->likes()
            ->where('article_id', $article->id)
            ->first();

        if ($existing) {
            $currentNature = (int) $existing->pivot->nature;

            if ($currentNature === $newNature) {
                $user->likes()->detach($article->id);
            } else {
                // On change de like -> on met à jour nature (de 1 à -1 ou inversement)
                $user->likes()->updateExistingPivot($article->id, [
                    'nature' => $newNature,
                ]);
            }
        } else {
            $user->likes()->attach($article->id, [
                'nature' => $newNature,
            ]);
        }

        return back();
    }


}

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
        $query = Article::query()
            // todo : uncomment in the next ticket
//            ->where('en_ligne', true)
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
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        $article = Article::with([
            'editeur',
            'rythme',
            'accessibilite',
            'conclusion',
//            'commentaires',
//            'likes',
        ])
            // todo : uncomment in the next ticket
//            ->where('en_ligne', true)
            ->findOrFail($article);

        $article->increment('nb_vues');

        return view('articles.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $article)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        //
    }
}

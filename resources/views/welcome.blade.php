@extends('layout.app')

@section('contenu')

    <h1>Accueil</h1>

    <h2>Derniers articles</h2>
<div class="recent">
    @forelse($articles as $article)
        <article style="margin-bottom: 2rem;">
            
            <h2>
                <a href="{{ route('articles.show', $article) }}">
                    {{ $article->titre }}
                    
                </a>
            </h2>

            <p>
                Par {{ $article->editeur->name }}
                {{ $article->updated_at->format('d/m/Y') }}
            </p>

            <p><strong>Résumé :</strong> {{ $article->resume }}</p>


            <a href="{{ route('articles.show', $article) }}">Lire l’article <i class='bx bx-right-arrow-alt'></i></a>

        </article>

        
    @empty
        <p>Aucun article disponible pour le moment.</p>
    @endforelse
</div>
@endsection

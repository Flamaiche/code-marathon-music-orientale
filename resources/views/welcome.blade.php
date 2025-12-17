@extends('layout.app')

@section('contenu')

    <h1>Accueil</h1>

    <h2>Derniers articles</h2>

    @forelse($articles as $article)
        <article style="margin-bottom: 2rem;">

            <h2>
                <a href="{{ route('articles.show', $article) }}">
                    {{ $article->titre }}
                </a>
            </h2>

            <p>
                Par {{ $article->editeur->name }}
                • {{ $article->created_at->format('d/m/Y') }}
                • Vues : {{ $article->nb_vues }}
            </p>

            <p><strong>Résumé :</strong> {{ $article->resume }}</p>

            <p>
                <strong>Rythme :</strong> {{ $article->rythme->nom ?? '' }} |
                <strong>Accessibilité :</strong> {{ $article->accessibilite->nom ?? '' }} |
                <strong>Conclusion :</strong> {{ $article->conclusion->nom ?? '' }}
            </p>

            <a href="{{ route('articles.show', $article) }}">Lire l’article</a>

        </article>
    @empty
        <p>Aucun article disponible pour le moment.</p>
    @endforelse

@endsection

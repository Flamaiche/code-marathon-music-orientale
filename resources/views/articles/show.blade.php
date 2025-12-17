@extends("layout.app")

@section('contenu')

    <img src="{{ $article->image }}" alt="">
    <h1>{{ $article->titre }}</h1>
    <h3>{{ $article->editeur->name }}</h3>

    <p>
        {{ $article->texte }}
    </p>

    <span>{{ $article->updated_at }}</span>

    <p>lu {{ $article->nb_vues }}</p>
    <p>{{ $likesCount }} like(s)</p>
    <p>{{ $dislikesCount }} dislike(s)</p>

    @auth
        <p>
            Mon avis sur cet article :
            @if($currentReaction === 1)
                Tu aimes cet article.
            @elseif($currentReaction === -1)
                Tu n’aimes pas cet article.
            @else
                Tu n’as pas encore donné ton avis.
            @endif
        </p>

        <form action="{{ route('articles.react', $article) }}" method="POST" style="display:inline">
            @csrf
            <input type="hidden" name="nature" value="1">
            <button type="submit">
                👍 J’aime
            </button>
        </form>

        <form action="{{ route('articles.react', $article) }}" method="POST" style="display:inline">
            @csrf
            <input type="hidden" name="nature" value="-1">
            <button type="submit">
                👎 Je n’aime pas
            </button>
        </form>
    @endauth

@endsection

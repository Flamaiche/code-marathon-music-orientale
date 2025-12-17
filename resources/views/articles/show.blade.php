@extends("layout.app")

@section('contenu')

    <div class="article_main">
        <div class="info_article">
            <img src="{{ $article->image }}" alt="">

            <h3>{{ $article->editeur->name }}</h3>

            <span>{{ $article->updated_at->format('d/m/Y') }}</span>

            <p>
                lu par {{ $article->nb_vues }} personnes
</p>
<span >
                <br>
                {{ $article->rythme->texte }}
                <br>
                {{ $article->accessibilite->texte }}
</span>
        </div>

        <div id="article_txt">
            <h1>{{ $article->titre }}</h1>

            @if($article->media)
                <audio controls>
                    <source src="{{ asset('storage/' . $article->media) }}" type="audio/mpeg">
                    Votre navigateur ne supporte pas la balise audio.
                </audio>
            @endif

            <p>
                {{ $article->texte }}
            </p>

            <div class="conclusion">
                <p>
                    <br>
                    {{ $article->conclusion->texte }}
                </p>
            </div>
        </div>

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

            <p>{{ $likesCount }} like(s)</p>
            <p>{{ $dislikesCount }} dislike(s)</p>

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

    </div>

@endsection

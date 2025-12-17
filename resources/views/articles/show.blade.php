@extends("layout.app")

@section('contenu')

    <div class="article_main">
        <div class="info_article">
            <img src="{{ $article->image }}" alt="">

            <a class="lien" href="{{ route('users.show', ['user' => $article->id]) }}"><h3>{{ $article->editeur->name }}</h3>
</a>
            <span>{{ $article->updated_at->format('d/m/Y') }}</span>

            <p>
                lu par {{ $article->nb_vues }} personnes
</p>
<span >
                
                <b>
                {{ $article->rythme->texte }}
                
                {{ $article->accessibilite->texte }}
</b>
</span>
  @auth
            <p>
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
                <button class="like" type="submit">
                    <i class='bx bx-like' ></i> {{ $likesCount }}
                </button>
            </form>

            <form action="{{ route('articles.react', $article) }}" method="POST" style="display:inline">
                @csrf
                <input type="hidden" name="nature" value="-1">
                <button class="like" type="submit">
                    <i class='bx bx-dislike' ></i> {{ $dislikesCount }}
                </button>
            </form>

            
        @endauth
        </div>

        <div id="article_txt">
            <h1>{{ $article->titre }}</h1>
        @auth 

@if(Auth::check() && $article->user_id == Auth::id())
            <a class="edit" href="{{route('articles.edit', ['article' => $article->id])}}"><i class='bx bx-edit-alt' ></i> edit </a>
           @endif

        @endauth
            @if($article->media)
                <audio controls>
                    <source src="{{ asset('storage/' . $article->media) }}" type="audio/mpeg">
                    Votre navigateur ne supporte pas la balise audio.
                </audio>
            @endif

            <p>
                {!! $article->texte !!}
            </p>

            <div class="conclusion">
                <p>
                    <br>
                    {{ $article->conclusion->texte }}
                </p>
            </div>
            
        </div>

      

    </div>

@endsection

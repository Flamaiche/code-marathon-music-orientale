@extends("layout.app")

@section('contenu')

    <div class="article_main">
        <div class="info_article">
            <img src="{{ $article->image }}" alt="">

            <h3>{{ $article->editeur->name }}</h3>

            <span>{{ $article->updated_at->format('d/m/Y') }}</span>

            <p>
                lu par {{ $article->nb_vues }} personnes
                <br>
                rythme : {{ $article->rythme->texte }}
                <br>
                accessibilité : {{ $article->accessibilite->texte }}
            </p>
        </div>

        <div id="article_txt">
            <h1>{{ $article->titre }}</h1>

            {{-- Audio lié à l’article (optionnel) --}}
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
                    conclusion : {{ $article->conclusion->texte }}
                </p>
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


    </div>

    @can('update', $article)
        {{-- Bouton modifier --}}
        <a href="{{ route('articles.edit', $article) }}">Modifier</a>

        @can('publish', $article)
            {{-- Bouton activer (si pas encore en ligne) --}}
            @if(! $article->en_ligne)
                <form action="{{ route('articles.activate', $article) }}" method="POST" style="display:inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit">Activer</button>
                </form>
            @endif
        @endcan
    @endcan

    {{-- Liste des avis --}}
    <div class="avis">
        <h2>Avis des lecteurs</h2>

        {{-- Formulaire pour ajouter un avis --}}
        @auth
            <div class="avis_form">
                <h3>Ajouter votre avis</h3>

                @if ($errors->any())
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif

                <form action="{{ route('articles.avis.store', $article) }}" method="POST">
                    @csrf
                    <textarea
                            name="contenu"
                            rows="3"
                            placeholder="Votre avis..."
                    >{{ old('contenu') }}</textarea>

                    <button type="submit">Envoyer</button>
                </form>
            </div>
        @endauth

        @forelse($article->avis as $avis)
            <div class="avis_item">
                <p>
                    <strong>{{ $avis->user->name ?? 'Utilisateur supprimé' }}</strong>
                    <span> – {{ $avis->created_at->format('d/m/Y H:i') }}</span>
                </p>
                <p>{{ $avis->contenu }}</p>

                @can('update', $avis)
                    <a href="{{ route('articles.avis.edit', [$article, $avis]) }}">Modifier mon avis</a>
                @endcan

                @can('delete', $avis)
                    <form action="{{ route('articles.avis.destroy', [$article, $avis]) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Supprimer cet avis ?')">
                            Supprimer
                        </button>
                    </form>
                @endcan
            </div>
        @empty
            <p>Aucun avis pour le moment.</p>
        @endforelse
    </div>

@endsection

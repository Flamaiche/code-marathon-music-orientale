@use(\App\Models\Article)
@extends("layout.app")

@section('contenu')

    @auth
        @can('create', Article::class)
            <p>
                <a href="{{ route('articles.create') }}">Créer un nouvel article</a>
            </p>
        @endcan
    @endauth

    <div class="articles">
        @foreach($articles as $a)
        <div class="article">
         <div id="img">
        <img src="{{$a->image}}" alt="">
        </div>
        <div class="article_desc">
         <h2>{{$a->titre}}</h2>
        <span id="date">{{ $a->updated_at->format('d/m/Y') }}</span>
        <p>{{$a->resume}}</p>
        <span id="auteur">{{$a->editeur->name}}</span>
        <a href="{{route('articles.show', ['article' => $a->id])}}">Lire la suite <i class='bx bx-right-arrow-alt'></i></a>

        <p id="article_details">{{$a->rythme->texte}} </br>{{$a->accessibilite->texte}}</p>

        </div>
        </div>
        
            <div>
                <h2>{{ $a->titre }}</h2>
                <img src="{{ $a->image }}" alt="">
                <p>{{ $a->resume }}</p>
                <span>{{ $a->editeur->name }}</span>
                <a href="{{ route('articles.show', ['article' => $a->id]) }}">Lire la suite</a>
            </div>
            @can('update', $a)
                {{-- Bouton modifier --}}
                <a href="{{ route('articles.edit', $a) }}">Modifier</a>

                @can('publish', $a)
                    {{-- Bouton activer (si pas encore en ligne) --}}
                    @if(!$a->en_ligne)
                        <form action="{{ route('articles.activate', $a) }}" method="POST" style="display:inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit">Activer</button>
                        </form>
                    @endif
                @endcan
            @endcan
        @endforeach
     </div>
@endsection

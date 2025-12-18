@extends("layout.app")

@section('contenu')
    <div class="page_perso">

        <h1>Ma page personnelle</h1>
        <div class="info_perso">
            <p>Nom : {{ $user->name }}</p>
            <p>Email : {{ $user->email }}</p>
        </div>
        <h2>Mes suivis</h2>
        <div class="followed">

            @forelse($followings as $u)
                <div>
                    <a href="{{ route('users.show', $u) }}">
                        <i class='bx bxs-user-circle'></i>{{ $u->name }}
                    </a>
                </div>
            @empty
                <p>Tu ne suis encore personne.</p>
            @endforelse
        </div>
        <div class="article_perso">
            <div class="article_encours">

                <h2>Mes articles en cours de rédaction</h2>
                @forelse($draftArticles as $article)
                    <div>
                        <a href="{{  route('articles.show', ['article' => $article->id])  }}">
                         <i class='bx bx-edit' ></i>   {{ $article->titre }}
                        </a>
                    </div>
                @empty
                    <p>Aucun article en cours de rédaction.</p>
                @endforelse
            </div>
            <div class="post_like">
                <h2>les articles que j’ai aimés</h2>
                @forelse($likedArticles as $article)
                    <div>
                        <a href="{{ route('articles.show', $article) }}">
<i class='bx bx-heart' ></i>
                            {{ $article->titre }}
                        </a>
                    </div>
                @empty
                    <p>Tu n’as pas encore liké d’articles.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

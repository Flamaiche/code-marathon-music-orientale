@extends("layout.app")

@section('contenu')
    <h1>Ma page personnelle</h1>

    <p>Nom : {{ $user->name }}</p>
    <p>Email : {{ $user->email }}</p>

    <h2>Mes suivis</h2>
    @forelse($followings as $u)
        <div>
            <a href="{{ route('users.show', $u) }}">
                {{ $u->name }}
            </a>
        </div>
    @empty
        <p>Tu ne suis encore personne.</p>
    @endforelse

    <h2>Mes articles en cours de rédaction</h2>
    @forelse($draftArticles as $article)
        <div>
            <a href="{{ route('articles.show', $article) }}">
                {{ $article->titre }}
            </a>
        </div>
    @empty
        <p>Aucun article en cours de rédaction.</p>
    @endforelse

    <h2>Articles que j’ai aimés</h2>
    @forelse($likedArticles as $article)
        <div>
            <a href="{{ route('articles.show', $article) }}">
                {{ $article->titre }}
            </a>
        </div>
    @empty
        <p>Tu n’as pas encore liké d’articles.</p>
    @endforelse

@endsection

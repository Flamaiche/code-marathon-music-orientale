@extends("layout.app")

@section('contenu')

    <h1>Profil de {{ $user->name }}</h1>

    <p>Email : {{ $user->email }}</p>

    <p>Nombre d'articles likés : {{ $likedArticles->count() }}</p>

    <p>Followers : {{ $followersCount }}</p>
    <p>Suit : {{ $followingsCount }}</p>

    @auth
        @if(auth()->id() !== $user->id)
            <form action="{{ route('users.follow', $user) }}" method="POST">
                @csrf
                <button type="submit">
                    {{ $isFollowing ? 'Ne plus suivre' : 'Suivre' }}
                </button>
            </form>
        @endif
    @endauth
@endsection

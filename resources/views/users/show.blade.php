@extends("layout.app")

@section('contenu')

<div class="page_profil">
    <h1>Profil de {{ $user->name }}</h1>
<img class="pfp" src="{{ Vite::asset('resources/images/no-profile-picture.png') }}" alt="Avatar">
    
    
<ul>
    <li><i class='bx bx-heart' ></i> Nombre d'articles likés : {{ $likedArticles->count() }}</li>
    <li><i class='bx bxs-user' ></i> Followers : {{ $followersCount }}</li>
<li>
<i class='bx bxs-user-check' ></i> Suit : {{ $followingsCount }}
</li>
    </ul>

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
    </div>
@endsection

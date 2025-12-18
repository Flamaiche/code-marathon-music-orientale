@extends("layout.app")

@section('contenu')
    <div class="container login-placement">
        <div class="login-form">
            <form action="{{route("login")}}" method="post">
                @csrf
                <h1>Connexion</h1>
                <input class="send-input" type="email" name="email" required placeholder="Email" /><br />
                <input class="send-input" type="password" name="password" required placeholder="Password" /><br />
                Se souvenir de moi <input type="checkbox" name="remember"   /><br />
                <div class="flex"><p class="no-account">vous n’avez pas encore de compte ?</p><a href="{{route("register")}}">Inscrivez vous</a></div>
                <input class="send-form" type="submit" /><br />
            </form>
        </div>
    </div>
@endsection
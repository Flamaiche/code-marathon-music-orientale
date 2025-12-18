@extends("layout.app")

@section('contenu')
<div class="container login-placement">
    <div class="login-form">
        <form action="{{route("register")}}" method="post">
            @csrf
            <h1>Inscription</h1>
            <input class="send-input" type="text" name="name" required placeholder="Name" /><br />
            <input class="send-input" type="email" name="email" required placeholder="Email" /><br />
            <input class="send-input" type="password" name="password" required placeholder="Password" /><br />
            <input class="send-input" type="password" name="password_confirmation" required placeholder="Password" /><br />
            <input class="send-form" type="submit" /><br />
        </form>
        <div class="flex2">Déjà un compte ? <a href="{{route("login")}}">Connectez vous</a></div>
    </div>
</div>
@endsection
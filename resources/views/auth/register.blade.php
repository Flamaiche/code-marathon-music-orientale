@extends("layout.app")

@section('contenu')
<div class="container login-placement">
    <div class="login-form">
        <form action="{{route("register")}}" method="post">
            @csrf
            <input class="send-input" type="text" name="name" required placeholder="Name" /><br />
            <input class="send-input" type="email" name="email" required placeholder="Email" /><br />
            <input class="send-input" type="password" name="password" required placeholder="password" /><br />
            <input class="send-input" type="password" name="password_confirmation" required placeholder="password" /><br />
            <input class="send-form" type="submit" /><br />
        </form>
        Déjà un compte ? <a href="{{route("login")}}">Connectez vous</a>
    </div>
</div>
@endsection

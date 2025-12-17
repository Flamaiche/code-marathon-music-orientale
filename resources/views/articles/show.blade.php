@extends("layout.app")

@section('contenu')
    <h1>{{$article->titre}}</h1>
    
    <p>{{$article->editeur->name}}</p>
   @endsection

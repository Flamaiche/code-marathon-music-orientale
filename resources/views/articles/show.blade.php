@extends("layout.app")

@section('contenu')

    <img src="{{$article->image}}" alt="">
    <h1>{{$article->titre}}</h1>
    <h3>{{$article->editeur->name}}</h3>
   
   <p>
    {{$article->texte}}
   </p>
   

   <span>{{$article->updated_at}}</span>

   <p>lu {{$article->nb_vues}}</p>
    @endsection

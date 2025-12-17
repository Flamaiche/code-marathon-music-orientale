@extends("layout.app")

@section('contenu')

<div class="article_main">
<div class="info_article">
    <img src="{{$article->image}}" alt="">
    
    <h3>{{$article->editeur->name}}</h3>
    
   <span>{{$article->updated_at->format('d/m/Y')}}</span>

   <p>lu par {{$article->nb_vues}} persones
</br>
{{$article->rythme->texte}} 
</br>
{{$article->accessibilite->texte}} 
   </p>
   </div>

    <div id="article_txt">
        <h1>{{$article->titre}}</h1>
   <audio controls src="{{$article->media}}"></audio>
        <p>
    {{$article->texte}}
   </p>
<div class="conclusion">
   <p>
</br>
    {{$article->conclusion->texte}}
   </p>
   </div>
   </div>
   
</div>
    @endsection

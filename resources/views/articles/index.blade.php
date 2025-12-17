@extends("layout.app")

@section('contenu')

     <div class="articles">
        
        
        @foreach($articles as $a)
        <div class="article">
        <img src="{{$a->image}}" alt="">
        <div class="article_desc">
         <h2>{{$a->titre}}</h2>
        <span id="date">{{ $a->updated_at->format('d/m/Y') }}</span>
        <p>{{$a->resume}}</p>
        <span id="auteur">{{$a->editeur->name}}</span>
        <a href="{{route('articles.show', ['article' => $a->id])}}">Lire la suite <i class='bx bx-right-arrow-alt'></i></a>
        
        </div>
        </div>
        
        @endforeach
     </div>
@endsection

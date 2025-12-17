<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ma page personnelle</title>
</head>
<body>
<h1>Ma page personnelle</h1>

<p>Nom : {{ $user->name }}</p>
<p>Email : {{ $user->email }}</p>

<h2>Mes suivis</h2>
@forelse($followings as $u)
    <div>{{ $u->name }}</div>
@empty
    <p>Tu ne suis encore personne.</p>
@endforelse

<h2>Mes articles en cours de rédaction</h2>
@forelse($draftArticles as $article)
    <div>{{ $article->titre }}</div>
@empty
    <p>Aucun article en cours de rédaction.</p>
@endforelse

<h2>Articles que j’ai aimés</h2>
@forelse($likedArticles as $article)
    <div>{{ $article->titre }}</div>
@empty
    <p>Tu n’as pas encore liké d’articles.</p>
@endforelse

</body>
</html>

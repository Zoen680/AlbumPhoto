<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ URL::asset('css/album.css') }}">
    <title>Tous les Festivals</title>
</head>
<body>

    <h1>page des albums</h1>
    <ul>
    @foreach($albums as $album)
        <li>
            <strong>{{ $album->titre }}</strong> 
            (<a href="/festivals/{{ $album->id }}">Voir les photos</a>)
        </li>
    @endforeach
</ul>

</body>
</html>
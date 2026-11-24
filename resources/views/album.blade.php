<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ URL::asset('css/album.css') }}">
    <title>Tous les Festivals</title>
</head>
<body>
@include('header')

    <h1>page des albums</h1>
    <div class="albums-container">
    
    @foreach($albums as $album)
    <ul>
    <div class="album-ticket">
         <div class="ticket-content">
                    <h2>Album Photos</h2>
            <strong>{{ $album->titre }}</strong> 
            (<a href="/{{ $album->id }}">Voir les photos</a>)
    </ul>
    </div>
    @endforeach

@include('footer')
</body>
</html>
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

    <h1>Page des Albums</h1>
    <form action="{{ url('/') }}" method="GET" class="album-sort-form">
        <label for="album-sort">Trier par :</label>
        <select id="album-sort" name="sort">
            <option value="">Aucun tri</option>
            <option value="titre" {{ ($filters['sort'] ?? '') === 'titre' ? 'selected' : '' }}>Titre</option>
            <option value="creation" {{ ($filters['sort'] ?? '') === 'creation' ? 'selected' : '' }}>Date de création</option>
        </select>
        @error('sort')
            <span>{{ $message }}</span>
        @enderror

        <label for="album-sort-direction">Ordre :</label>
        <select id="album-sort-direction" name="direction">
            <option value="asc" {{ ($filters['direction'] ?? 'asc') === 'asc' ? 'selected' : '' }}>Croissant</option>
            <option value="desc" {{ ($filters['direction'] ?? 'asc') === 'desc' ? 'selected' : '' }}>Décroissant</option>
        </select>
        @error('direction')
            <span>{{ $message }}</span>
        @enderror

        <button type="submit">Trier</button>
        <a href="{{ url('/') }}">Effacer le tri</a>
    </form>

    <div class="albums-container">
    
    @foreach($albums as $album)
    <div class="album-ticket">
         <div class="ticket-content">
                    <h2>Album Photos</h2>
            <strong>{{ $album->titre }}</strong> 
            (<a href="/{{ $album->id }}">Voir les photos</a>)
        </div>  
    </div>
    @endforeach
    </div>

@include('footer')
</body>
</html>
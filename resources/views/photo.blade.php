<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ URL::asset('css/photo.css') }}">
    <title>Album</title>
</head>
<body>
@include('header')

<a href="/">← Retour aux festivals</a>

<form action="{{ url('/' . $album->id) }}" method="GET" class="photo-filters">
    <div class="photo-filter">
        <label for="photo-title-search">Rechercher par titre :</label>
        <input id="photo-title-search" type="search" name="search" value="{{ $filters['search'] ?? '' }}">
        @error('search')
            <span class="filter-error">{{ $message }}</span>
        @enderror
    </div>
    <div class="photo-filter">
        <label for="photo-tag-filter">Filtrer par étiquette :</label>
        <select id="photo-tag-filter" name="tag">
            <option value="">Toutes les étiquettes</option>
            @foreach($tags as $tag)
                <option value="{{ $tag->id }}" {{ (string) ($filters['tag'] ?? '') === (string) $tag->id ? 'selected' : '' }}>
                    {{ $tag->nom }}
                </option>
            @endforeach
        </select>
        @error('tag')
            <span class="filter-error">{{ $message }}</span>
        @enderror
    </div>
    <div class="photo-filter">
        <label for="photo-sort">Trier par :</label>
        <select id="photo-sort" name="sort">
            <option value="">Aucun tri</option>
            <option value="titre" {{ ($filters['sort'] ?? '') === 'titre' ? 'selected' : '' }}>Titre</option>
            <option value="note" {{ ($filters['sort'] ?? '') === 'note' ? 'selected' : '' }}>Note</option>
        </select>
        @error('sort')
            <span class="filter-error">{{ $message }}</span>
        @enderror
    </div>
    <div class="photo-filter">
        <label for="photo-sort-direction">Ordre :</label>
        <select id="photo-sort-direction" name="direction">
            <option value="asc" {{ ($filters['direction'] ?? 'asc') === 'asc' ? 'selected' : '' }}>Croissant</option>
            <option value="desc" {{ ($filters['direction'] ?? 'asc') === 'desc' ? 'selected' : '' }}>Décroissant</option>
        </select>
        @error('direction')
            <span class="filter-error">{{ $message }}</span>
        @enderror
    </div>
    <button type="submit">Filtrer</button>
    <a href="{{ url('/' . $album->id) }}">Effacer les filtres</a>
</form>

<ul>
    @forelse($photos as $photo)
        <li style="margin-bottom: 20px;">
            <strong>{{ $photo->titre }}</strong> (Note : {{ $photo->note }}/5) <br>
            <button class="photo-button" type="button" aria-label="Agrandir la photo : {{ $photo->titre }}">
                <img src="{{ $photo->url }}" alt="{{ $photo->titre }}" width="300">
            </button>
            @foreach($photo->tags as $tag)
                <span>#{{ $tag->nom }} </span>
            @endforeach
            <form action="{{ url('/photos/' . $photo->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Supprimer la photo</button>
            </form>
        </li>
    @empty
        <li class="no-photos">Aucune photo ne correspond à ces filtres.</li>
    @endforelse
</ul>

<dialog class="photo-lightbox" id="photo-lightbox" aria-label="Photo agrandie">
    <button class="photo-lightbox__close" type="button" aria-label="Fermer l’agrandissement" autofocus>&times;</button>
    <img id="photo-lightbox-image" alt="">
</dialog>

<div class="container">

<h3>Ajouter une photo à cet album</h3>

<form action="/photos" method="POST" enctype="multipart/form-data">
    @csrf
    
    <input type="hidden" name="album_id" value="{{ $album->id }}">

    <div class="form-group">
        <label>Titre :</label>
        <input type="text" name="titre" required>
    </div>

    <div class="form-group">
        <label>Photo (depuis votre ordinateur) :</label>
        <input type="file" name="fichier_photo" accept="image/*" required>
    </div>

    <div class="form-group">
        <label>Note (sur 5) :</label>
        <input type="number" name="note" min="1" max="5" value="5" required>
    </div>

    <div class="form-group">
        <label>Étiquettes :</label>
        <div class="tags">
        @foreach($tags as $tag)
            <label>
                <input type="checkbox" name="tags[]" value="{{ $tag->id }}">
                {{ $tag->nom }}
            </label>
        @endforeach
    </div>
 </div>
    <button type="submit">Ajouter la photo</button>
</form>

</div>

@include('footer')
<script>
    const photoLightbox = document.getElementById('photo-lightbox');
    const photoLightboxImage = document.getElementById('photo-lightbox-image');

    document.querySelectorAll('.photo-button').forEach((button) => {
        button.addEventListener('click', () => {
            const image = button.querySelector('img');
            photoLightboxImage.src = image.src;
            photoLightboxImage.alt = image.alt;
            photoLightbox.showModal();
        });
    });

    photoLightbox.querySelector('.photo-lightbox__close').addEventListener('click', () => {
        photoLightbox.close();
    });

    photoLightbox.addEventListener('click', (event) => {
        if (event.target === photoLightbox) {
            photoLightbox.close();
        }
    });
</script>
</body>
</html>
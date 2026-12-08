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

<ul>
    @foreach($photos as $photo)
        <li style="margin-bottom: 20px;">
            <strong>{{ $photo->titre }}</strong> (Note : {{ $photo->note }}/5) <br>
            <button class="photo-button" type="button" aria-label="Agrandir la photo : {{ $photo->titre }}">
                <img src="{{ $photo->url }}" alt="{{ $photo->titre }}" width="300">
            </button>
            @foreach($photo->tags as $tag)
                <span>#{{ $tag->nom }} </span>
            @endforeach
        </li>
    @endforeach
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
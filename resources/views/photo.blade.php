<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ URL::asset('css/photo.css') }}">
    <title>Album</title>
</head>
<body>


<a href="/">← Retour aux festivals</a>

<ul>
    @foreach($photos as $photo)
        <li style="margin-bottom: 20px;">
            <strong>{{ $photo->titre }}</strong> (Note : {{ $photo->note }}/5) <br>
            <img src="{{ $photo->url }}" alt="{{ $photo->titre }}" width="300">
        </li>
    @endforeach
</ul>

</body>
</html>
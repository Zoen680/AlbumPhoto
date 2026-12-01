<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PhotoController extends Controller
{
    //
    function getPhotobyAlbum($id){
    $photobyalbum = DB::select('select * from photos where album_id = ?', [$id]);
    $album = DB::select('select * from albums where id = ?', [$id])[0];
    $tags = DB::select('select * from tags');

    foreach ($photobyalbum as $photo) {
        $photo->tags = DB::select(
            'select * from tags where id in (select tag_id from possede_tag where photo_id = ?)',
            [$photo->id]
        );
    }

    return view('photo', [
        "photos" => $photobyalbum,
        "album" => $album,
        "tags" => $tags
    ]);
}

    function store(Request $request){
    $request->validate([
        'titre' => 'required',
        'fichier_photo' => 'required|image|max:2048',
        'note' => 'required|integer|min:1|max:5',
        'album_id' => 'required|integer',
    ]);

    $chemin = $request->file('fichier_photo')->store('photos', 'public');

    $photoId = DB::table('photos')->insertGetId([
        'titre' => $request->titre,
        'url' => '/storage/' . $chemin,
        'note' => $request->note,
        'album_id' => $request->album_id,
    ]);

    if ($request->has('tags')) {
        foreach ($request->tags as $tagId) {
            DB::table('possede_tag')->insert([
                'photo_id' => $photoId,
                'tag_id' => $tagId,
            ]);
        }
    }

    return back();
}
}

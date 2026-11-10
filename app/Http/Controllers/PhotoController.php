<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PhotoController extends Controller
{
    //
    function getPhotobyAlbum($id){
        $photobyalbum = DB::select('select * from photos where album_id = ?', [$id]);
        return view('photo', ["photos" => $photobyalbum]);
    }
}

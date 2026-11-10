<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlbumController extends Controller
{
    //
    function getAlbum(){
        $albums = DB::select('select * from albums');
        return view('album', ["albums" => $albums]);
    }

}

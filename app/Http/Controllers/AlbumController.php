<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AlbumController extends Controller
{
    public function getAlbum(Request $request): View
    {
        $filters = $request->validate([
            'sort' => ['nullable', 'string', Rule::in(['titre', 'creation'])],
            'direction' => ['nullable', 'string', Rule::in(['asc', 'desc'])],
        ]);

        $albumQuery = 'select * from albums';
        $bindings = [];

        if ($filters['sort'] ?? null) {
            $direction = $filters['direction'] ?? 'asc';
            $albumQuery .= ' order by '.$filters['sort'].' '.$direction;
        }

        $albums = DB::select($albumQuery, $bindings);

        return view('album', [
            'albums' => $albums,
            'filters' => $filters,
        ]);
    }
}

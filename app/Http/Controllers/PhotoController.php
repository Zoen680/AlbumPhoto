<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PhotoController extends Controller
{
    //
    public function getPhotobyAlbum(Request $request, int $id): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'tag' => ['nullable', 'integer', 'exists:tags,id'],
            'sort' => ['nullable', 'string', Rule::in(['titre', 'note'])],
            'direction' => ['nullable', 'string', Rule::in(['asc', 'desc'])],
        ]);

        $search = trim($filters['search'] ?? '');
        $tagId = $filters['tag'] ?? null;
        $photoQuery = 'select * from photos where album_id = ?';
        $bindings = [$id];

        if ($search !== '') {
            $photoQuery .= ' and titre like ?';
            $bindings[] = '%'.$search.'%';
        }

        if ($tagId !== null) {
            $photoQuery .= ' and id in (select photo_id from possede_tag where tag_id = ?)';
            $bindings[] = $tagId;
        }

        if ($filters['sort'] ?? null) {
            $direction = $filters['direction'] ?? 'asc';
            $photoQuery .= ' order by '.$filters['sort'].' '.$direction;
        }

        $photobyalbum = DB::select($photoQuery, $bindings);
        $album = DB::select('select * from albums where id = ?', [$id])[0];
        $tags = DB::select('select * from tags');

        foreach ($photobyalbum as $photo) {
            $photo->tags = DB::select(
                'select * from tags where id in (select tag_id from possede_tag where photo_id = ?)',
                [$photo->id]
            );
        }

        return view('photo', [
            'photos' => $photobyalbum,
            'album' => $album,
            'tags' => $tags,
            'filters' => $filters,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required',
            'fichier_photo' => 'required|image|max:2048',
            'note' => 'required|integer|min:1|max:5',
            'album_id' => 'required|integer',
        ]);

        $chemin = $request->file('fichier_photo')->store('photos', 'public');

        $photoId = DB::table('photos')->insertGetId([
            'titre' => $request->titre,
            'url' => '/storage/'.$chemin,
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

    public function destroy(int $id): RedirectResponse
    {
        $photo = DB::table('photos')->where('id', $id)->first();

        abort_if($photo === null, 404);

        DB::transaction(function () use ($id): void {
            DB::table('possede_tag')->where('photo_id', $id)->delete();
            DB::table('photos')->where('id', $id)->delete();
        });

        $path = parse_url($photo->url, PHP_URL_PATH);

        if (is_string($path) && str_starts_with($path, '/storage/')) {
            Storage::disk('public')->delete(substr($path, strlen('/storage/')));
        }

        return back();
    }
}

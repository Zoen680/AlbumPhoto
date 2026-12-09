<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PhotoControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_album_photos_are_filtered_by_title_and_tag(): void
    {
        $this->createPhotoTables();
        $this->createPhotosForFiltering();

        $response = $this->get('/1?search=Summer&tag=1');

        $response->assertOk()
            ->assertSee('Summer sunset')
            ->assertDontSee('Summer night')
            ->assertDontSee('Winter morning')
            ->assertSee('<option value="1" selected>', false)
            ->assertSee('value="Summer"', false);
    }

    public function test_invalid_tag_filter_returns_a_validation_error(): void
    {
        $this->createPhotoTables();
        $this->createPhotosForFiltering();

        $response = $this->from('/1')->get('/1?tag=not-an-id');

        $response->assertRedirect('/1')
            ->assertSessionHasErrors('tag');
    }

    private function createPhotoTables(): void
    {
        Schema::create('albums', function (Blueprint $table): void {
            $table->id();
            $table->string('nom');
        });

        Schema::create('photos', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('album_id');
            $table->string('titre');
            $table->string('url');
            $table->unsignedTinyInteger('note');
        });

        Schema::create('tags', function (Blueprint $table): void {
            $table->id();
            $table->string('nom');
        });

        Schema::create('possede_tag', function (Blueprint $table): void {
            $table->unsignedBigInteger('photo_id');
            $table->unsignedBigInteger('tag_id');
        });
    }

    private function createPhotosForFiltering(): void
    {
        DB::table('albums')->insert(['id' => 1, 'nom' => 'Album test']);
        DB::table('tags')->insert([
            ['id' => 1, 'nom' => 'Plage'],
            ['id' => 2, 'nom' => 'Nuit'],
        ]);
        DB::table('photos')->insert([
            ['id' => 1, 'album_id' => 1, 'titre' => 'Summer sunset', 'url' => '/sunset.jpg', 'note' => 5],
            ['id' => 2, 'album_id' => 1, 'titre' => 'Summer night', 'url' => '/night.jpg', 'note' => 4],
            ['id' => 3, 'album_id' => 1, 'titre' => 'Winter morning', 'url' => '/winter.jpg', 'note' => 3],
        ]);
        DB::table('possede_tag')->insert([
            ['photo_id' => 1, 'tag_id' => 1],
            ['photo_id' => 2, 'tag_id' => 2],
            ['photo_id' => 3, 'tag_id' => 1],
        ]);
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('movies')
            ->whereNotNull('genre')
            ->orderBy('id')
            ->chunkById(100, function ($movies) {
                foreach ($movies as $movie) {
                    $genres = array_map('trim', explode(',', $movie->genre));
                    $genres = array_map(
                        fn (string $genre) => $genre === 'Kinh dị' ? 'Chính kịch' : $genre,
                        $genres
                    );

                    DB::table('movies')
                        ->where('id', $movie->id)
                        ->update(['genre' => implode(', ', array_unique($genres))]);
                }
            });
    }

    public function down(): void
    {
        DB::table('movies')
            ->whereNotNull('genre')
            ->orderBy('id')
            ->chunkById(100, function ($movies) {
                foreach ($movies as $movie) {
                    $genres = array_map('trim', explode(',', $movie->genre));
                    $genres = array_map(
                        fn (string $genre) => $genre === 'Chính kịch' ? 'Kinh dị' : $genre,
                        $genres
                    );

                    DB::table('movies')
                        ->where('id', $movie->id)
                        ->update(['genre' => implode(', ', array_unique($genres))]);
                }
            });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * slug => ID video YouTube (phần sau "watch?v=").
     */
    private array $trailers = [
        'avatar'                   => 'nb_fFj_0rq8',
        'avengers-endgame'         => 'TcMBFSGVi1c',
        'forrest-gump'             => 'Mj9IA9tTfio',
        'inception'                => '8hP9D6kZseM',
        'interstellar'             => 'zSWdZVtXT7E',
        'jurassic-park'            => '_jKEqDKpJLw',
        'mai'                      => 'ckf4lDFyL8w',
        'parasite'                 => '5xH0HfJHsaY',
        'spirited-away'            => 'fDUFP7EeXLE',
        'the-dark-knight'          => 'EXeTwQWrcwY',
        'bo-gia'                  => 'jluSu8Rw6YE',
        'the-lion-king'            => '7TavVZMewpY',
        'the-shawshank-redemption' => 'PLl99DlL6b4',
        'titanic'                  => 'I7c1etV7D7g',
        'your-name'                => 'RuyHIkXdYf8',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach ($this->trailers as $slug => $videoId) {
            DB::table('movies')
                ->where('slug', $slug)
                ->update([
                    // Dạng /embed/ để dùng được trong iframe của modal trailer
                    'trailer_url' => 'https://www.youtube.com/embed/' . $videoId,
                ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * Chỉ xóa các link YouTube do migration này đặt. Giá trị cũ (nếu có)
     * không được lưu nên không thể khôi phục.
     */
    public function down(): void
    {
        DB::table('movies')
            ->whereIn('slug', array_keys($this->trailers))
            ->where('trailer_url', 'like', 'https://www.youtube.com/embed/%')
            ->update(['trailer_url' => null]);
    }
};

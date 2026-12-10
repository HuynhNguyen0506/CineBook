<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * slug => ID video YouTube (phần sau "watch?v=").
     */
    private array $trailers = [
        'bo-gia' => 'jluSu8Rw6YE',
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
     * Chỉ xóa link YouTube do migration này đặt. Giá trị cũ (nếu có)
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

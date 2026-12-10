<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Đổi phim id 2 từ The Godfather sang Bố Già của Trấn Thành (2021)
        DB::table('movies')
            ->where('id', 2)
            ->update([
                // 'title' => 'Bố Già', // <-- bỏ comment nếu muốn đổi cả tên phim
                'slug' => 'bo-gia',
                'description' => 'Ba Sang là người cha lao động nghèo ở một con hẻm Sài Gòn, luôn lo cho họ hàng, hàng xóm. Những bất đồng giữa ông và cậu con trai Quắn, một YouTuber trẻ, dần đẩy cả gia đình vào nhiều biến cố.',
                'duration_minutes' => 128,
                'genre' => 'Gia đình, Hài',
                'language' => 'Tiếng Việt',
                'director' => 'Trấn Thành, Vũ Ngọc Đãng',
                'cast_members' => json_encode(
                    ['Trấn Thành', 'Tuấn Trần', 'Ngân Chi', 'Lê Giang'],
                    JSON_UNESCAPED_UNICODE
                ),
                'poster_path' => 'posters/bo-gia.jpg',
                'release_date' => '2021-03-12',
            ]);

        // 2. Bỏ diễn viên lồng tiếng của 3 phim hoạt hình
        DB::table('movies')
            ->whereIn('id', [10, 11, 14])
            ->update(['cast_members' => null]);
    }

    /**
     * Reverse the migrations.
     *
     * Migration này chỉ sửa dữ liệu và không lưu giá trị cũ,
     * nên không thể tự khôi phục. Hãy backup bảng `movies` trước khi chạy.
     */
    public function down(): void
    {
        //
    }
};

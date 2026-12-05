<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// Dữ liệu thử đặt vé. Chạy: php artisan db:seed --class=DemoSeeder (chạy lại nhiều lần không bị trùng)
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        foreach ([
            ['admin@test.com', 'Admin', '0900000000', 'admin'],
            ['a@test.com', 'User A', '0900000001', 'user'],
            ['b@test.com', 'User B', '0900000002', 'user'],
        ] as [$email, $name, $phone, $role]) {
            User::firstOrCreate(['email' => $email], [
                'name' => $name,
                'phone' => $phone,
                'password' => Hash::make('123456'),
                'role' => $role,
                'status' => 'Verified',
                'email_verified_at' => $now,
            ]);
        }

        if (DB::table('cinemas')->where('slug', 'cinebook-quan-1')->exists()) {
            return; // đã có dữ liệu thử
        }

        $cinemaId = DB::table('cinemas')->insertGetId([
            'name' => 'CineBook Quận 1', 'slug' => 'cinebook-quan-1', 'city' => 'TP.HCM',
            'address' => '1 Lê Lợi, Quận 1', 'created_at' => $now, 'updated_at' => $now,
        ]);
        $screenId = DB::table('screens')->insertGetId([
            'cinema_id' => $cinemaId, 'name' => 'Phòng 1', 'regular_seat_price' => 90000,
            'vip_seat_price' => 120000, 'created_at' => $now, 'updated_at' => $now,
        ]);

        $seats = [];
        foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $row) {
            for ($n = 1; $n <= 10; $n++) {
                $seats[] = ['screen_id' => $screenId, 'row_label' => $row, 'seat_number' => $n, 'created_at' => $now, 'updated_at' => $now];
            }
        }
        DB::table('seats')->insert($seats);

        foreach ([['Phim thử: Hành trình', 'phim-thu-hanh-trinh'], ['Phim thử: Gia đình', 'phim-thu-gia-dinh']] as [$title, $slug]) {
            $movieId = DB::table('movies')->insertGetId([
                'title' => $title, 'slug' => $slug, 'description' => 'Phim dùng để thử chức năng đặt vé.',
                'duration_minutes' => 120, 'genre' => 'Hành động', 'language' => 'Tiếng Việt',
                'release_date' => $now->toDateString(), 'status' => 'showing', 'age_rating' => 'P',
                'created_at' => $now, 'updated_at' => $now,
            ]);

            // ngày mai 10h, ngày thường kế tiếp 19h, thứ Bảy kế tiếp 19h: đủ để thử giá cuối tuần và giờ cao điểm
            foreach ([
                $now->copy()->addDay()->setTime(10, 0),
                $now->copy()->nextWeekday()->addDay()->setTime(19, 0),
                $now->copy()->next(Carbon::SATURDAY)->setTime(19, 0),
            ] as $start) {
                DB::table('showtimes')->insert([
                    'movie_id' => $movieId, 'screen_id' => $screenId,
                    'start_at' => $start, 'end_at' => $start->copy()->addMinutes(120),
                    'base_price' => 90000, 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }
    }
}
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

// Dữ liệu thử cho phần đặt vé: 2 tài khoản, 1 phim, 1 rạp, 1 phòng 60 ghế, 2 suất chiếu.
// Chạy: php artisan db:seed --class=DemoBookingSeeder
class DemoBookingSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        foreach (['a@test.com' => ['User A', '0900000001'], 'b@test.com' => ['User B', '0900000002']] as $email => [$name, $phone]) {
            User::firstOrCreate(['email' => $email], [
                'name' => $name,
                'phone' => $phone,
                'password' => Hash::make('123456'),
                'role' => 'user',
            ]);
        }

        $movieId = DB::table('movies')->insertGetId([
            'title' => 'Phim thử', 'slug' => 'phim-thu-'.Str::lower(Str::random(5)),
            'duration_minutes' => 120, 'status' => 'showing', 'created_at' => $now, 'updated_at' => $now,
        ]);
        $cinemaId = DB::table('cinemas')->insertGetId([
            'name' => 'CineBook Quận 1', 'slug' => 'cinebook-q1-'.Str::lower(Str::random(5)),
            'city' => 'TP.HCM', 'address' => '1 Lê Lợi, Quận 1', 'created_at' => $now, 'updated_at' => $now,
        ]);
        $screenId = DB::table('screens')->insertGetId([
            'cinema_id' => $cinemaId, 'name' => 'Phòng 1', 'created_at' => $now, 'updated_at' => $now,
        ]);

        $seats = [];
        foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $i => $row) {
            for ($n = 1; $n <= 10; $n++) {
                $seats[] = [
                    'screen_id' => $screenId, 'row_label' => $row, 'seat_number' => $n,
                    'seat_type' => $i < 3 ? 'Gold' : ($i < 5 ? 'Platinum' : 'Box'),
                    'created_at' => $now, 'updated_at' => $now,
                ];
            }
        }
        DB::table('seats')->insert($seats);

        foreach ([1, 2] as $day) {
            $start = $now->copy()->addDays($day)->setTime(19, 0);
            DB::table('showtimes')->insert([
                'movie_id' => $movieId, 'screen_id' => $screenId,
                'start_at' => $start, 'end_at' => $start->copy()->addMinutes(120),
                'base_price' => 80000, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }
}
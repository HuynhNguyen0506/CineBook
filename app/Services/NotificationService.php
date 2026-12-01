<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class NotificationService
{
    public function send(int $userId, string $title, string $message, string $type = 'booking', array $data = []): void
    {
        DB::table('notifications')->insert([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'data' => $data ? json_encode($data) : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
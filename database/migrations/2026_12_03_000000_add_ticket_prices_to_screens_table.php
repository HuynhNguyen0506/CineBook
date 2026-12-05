<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('screens', function (Blueprint $table) {
            $table->decimal('regular_seat_price', 12, 2)->default(90000)->after('name');
            $table->decimal('vip_seat_price', 12, 2)->default(120000)->after('regular_seat_price');
        });
    }

    public function down(): void
    {
        Schema::table('screens', function (Blueprint $table) {
            $table->dropColumn(['regular_seat_price', 'vip_seat_price']);
        });
    }
};

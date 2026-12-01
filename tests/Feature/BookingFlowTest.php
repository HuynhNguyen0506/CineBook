<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Showtime;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\DemoBookingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $a;
    private User $b;
    private Showtime $show;
    private int $seat;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DemoBookingSeeder::class);
        $this->a = User::where('email', 'a@test.com')->first();
        $this->b = User::where('email', 'b@test.com')->first();
        $this->show = Showtime::first();
        $this->seat = DB::table('seats')->where('row_label', 'A')->where('seat_number', 1)->value('id');
    }

    // middleware 'user' của nhóm đọc session('id'), nên vừa actingAs vừa đặt session
    private function login(User $user): static
    {
        return $this->actingAs($user)->withSession(['id' => $user->id, 'role' => $user->role]);
    }

    public function test_hai_nguoi_khong_the_giu_cung_mot_ghe(): void
    {
        $this->login($this->a)->post(route('booking.hold', $this->show), ['seats' => [$this->seat]])
            ->assertRedirect(route('booking.payment', Booking::first()));
        $this->login($this->b)->post(route('booking.hold', $this->show), ['seats' => [$this->seat]])
            ->assertSessionHasErrors('seats');

        $this->assertSame(1, Booking::count());
        $this->assertSame(80000.0, (float) Booking::first()->total_amount);
    }

    public function test_thanh_toan_thanh_cong_tao_ve_va_nguoi_khac_khong_dung_duoc_don(): void
    {
        $this->login($this->a)->post(route('booking.hold', $this->show), ['seats' => [$this->seat]]);
        $booking = Booking::first();

        $this->login($this->b)->post(route('booking.pay', $booking), ['result' => 'success'])->assertForbidden();
        $this->login($this->a)->post(route('booking.pay', $booking), ['result' => 'success'])
            ->assertRedirect(route('tickets.show', $booking));

        $this->assertSame('confirmed', $booking->fresh()->status);
        $this->assertSame(1, Ticket::count());
        $this->assertDatabaseHas('showtime_seats', ['seat_id' => $this->seat, 'status' => 'booked']);
        $this->login($this->a)->get(route('tickets.show', $booking))->assertOk()->assertSee($booking->booking_code);
    }

    public function test_thanh_toan_that_bai_roi_huy_thi_nha_ghe(): void
    {
        $this->login($this->a)->post(route('booking.hold', $this->show), ['seats' => [$this->seat]]);
        $booking = Booking::first();

        $this->login($this->a)->post(route('booking.pay', $booking), ['result' => 'fail'])->assertSessionHas('error');
        $this->assertSame('pending', $booking->fresh()->status);

        $this->login($this->a)->post(route('booking.cancel', $booking));
        $this->assertSame('cancelled', $booking->fresh()->status);
        $this->login($this->b)->post(route('booking.hold', $this->show), ['seats' => [$this->seat]])
            ->assertSessionHasNoErrors();
    }

    public function test_het_han_giu_ghe_thi_nguoi_khac_lay_duoc_va_don_cu_khong_thanh_toan_duoc(): void
    {
        $this->login($this->a)->post(route('booking.hold', $this->show), ['seats' => [$this->seat]]);
        $old = Booking::first();

        $this->travel(11)->minutes();
        $this->login($this->b)->post(route('booking.hold', $this->show), ['seats' => [$this->seat]])
            ->assertSessionHasNoErrors();

        $this->login($this->a)->post(route('booking.pay', $old), ['result' => 'success'])
            ->assertRedirect(route('booking.seats', $this->show));
        $this->assertSame('expired', $old->fresh()->status);
    }
}
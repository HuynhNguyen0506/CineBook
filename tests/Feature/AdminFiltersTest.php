<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminFiltersTest extends TestCase
{
    public function test_admin_management_lists_render_filter_controls_with_query_parameters(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('admin-quick-links')
            ->assertSee('admin-revenue-card');

        $this->get(route('admin.screens.index', ['q' => 'screen']))
            ->assertOk()
            ->assertSee('screen-search');

        $showtimeFilters = [
            'q' => 'movie',
            'date_from' => '2026-01-01',
            'date_to' => '2026-12-31',
        ];
        if ($status = DB::table('showtimes')->value('status')) {
            $showtimeFilters['status'] = $status;
        }

        $showtimeResponse = $this->get(route('admin.showtimes.index', $showtimeFilters))
            ->assertOk()
            ->assertSee('showtime-status');
        if ($status) {
            $showtimeResponse->assertSee('value="'.$status.'"', false);
        }

        $seatFilters = ['q' => 'A'];
        if ($seatType = DB::table('seats')->value('seat_type')) {
            $seatFilters['seat_type'] = $seatType;
        }

        $seatResponse = $this->get(route('admin.seats.index', $seatFilters))
            ->assertOk()
            ->assertSee('seat-type');
        if ($seatType) {
            $seatResponse->assertSee('value="'.$seatType.'"', false);
        }

        $this->get(route('admin.seats.create'))
            ->assertOk()
            ->assertSee('value="standard"', false)
            ->assertSee('value="couple"', false);

        $bookingFilters = [
            'q' => 'booking',
            'date_from' => '2026-01-01',
            'date_to' => '2026-12-31',
        ];
        if ($status = DB::table('bookings')->value('status')) {
            $bookingFilters['status'] = $status;
        }
        if ($paymentStatus = DB::table('bookings')->value('payment_status')) {
            $bookingFilters['payment_status'] = $paymentStatus;
        }

        $bookingResponse = $this->get(route('admin.bookings.index', $bookingFilters))
            ->assertOk()
            ->assertSee('booking-payment-status');
        if ($status) {
            $bookingResponse->assertSee('value="'.$status.'"', false);
        }
        if ($paymentStatus) {
            $bookingResponse->assertSee('value="'.$paymentStatus.'"', false);
        }

        $reviewFilters = [
            'q' => 'review',
            'rating' => 5,
        ];
        if ($status = DB::table('reviews')->value('status')) {
            $reviewFilters['status'] = $status;
        }

        $reviewResponse = $this->get(route('admin.reviews.index', $reviewFilters))
            ->assertOk()
            ->assertSee('review-rating');
        if ($status) {
            $reviewResponse->assertSee('value="'.$status.'"', false);
        }

        $this->get(route('admin.pricing.index'))
            ->assertOk()
            ->assertSee('value="vip"', false);
    }
}

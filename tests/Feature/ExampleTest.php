<?php

namespace Tests\Feature;

use App\Models\Pricing;
use App\Models\Screen;
use App\Models\Showtime;
use App\Services\PricingService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use DatabaseTransactions;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_catalog_pages_are_reachable_from_the_main_navigation(): void
    {
        $pages = [
            'home' => 'Trang chủ',
            'showtimes.index' => 'Lịch chiếu',
            'movies.index' => 'Phim chiếu',
            'reviews.index' => 'Review',
            'actors.index' => 'Diễn viên',
        ];

        foreach ($pages as $route => $label) {
            $this->get(route($route))
                ->assertOk()
                ->assertSee($label);
        }

        $this->get(route('cinemas.index'))
            ->assertRedirect(route('showtimes.index'));

        $this->get(route('showtimes.index', ['date' => '2026-12-05']))->assertOk();
        $this->get(route('actors.index', ['q' => 'test']))->assertOk();
        $this->get(route('actors.show', ['actor' => 'not-a-database-actor']))->assertNotFound();
    }

    public function test_dynamic_ticket_price_applies_day_and_time_factors_before_seat_surcharge(): void
    {
        Pricing::query()->update(['is_active' => false]);

        Pricing::create([
            'name' => 'BR-03 weekend factor test',
            'day_type' => 'weekend',
            'adjustment_type' => 'percentage',
            'adjustment_value' => 20,
            'priority' => 100,
            'is_active' => true,
        ]);
        Pricing::create([
            'name' => 'BR-03 peak time factor test',
            'day_type' => 'all',
            'start_time' => '18:00',
            'end_time' => '22:00',
            'adjustment_type' => 'percentage',
            'adjustment_value' => 10,
            'priority' => 90,
            'is_active' => true,
        ]);

        $screen = new Screen([
            'regular_seat_price' => 90000,
            'vip_seat_price' => 120000,
        ]);
        $showtime = new Showtime([
            'base_price' => 90000,
            'start_at' => '2026-12-05 20:00:00',
        ]);
        $showtime->setRelation('screen', $screen);

        $pricing = app(PricingService::class);
        $this->assertSame(118800.0, $pricing->price($showtime, false));
        $this->assertSame(148800.0, $pricing->price($showtime, true));

        $showtime->start_at = '2026-12-04 17:00:00';
        $this->assertSame(90000.0, $pricing->price($showtime, false));
        $this->assertSame(120000.0, $pricing->price($showtime, true));
    }
}

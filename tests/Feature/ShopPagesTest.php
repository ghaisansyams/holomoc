<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** One page per test: each must render on its own, without an earlier catalog request having set up the layout. */
class ShopPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_games_page_lists_credited_sample_games(): void
    {
        $this->get('/games')->assertOk()->assertSee('BKcore')->assertSee('not made by Holomoc');
    }

    public function test_equipment_page_renders_in_the_new_design(): void
    {
        $this->get('/equipments')->assertOk()->assertSee('Projectors')->assertDontSee('Laravel');
    }

    public function test_digital_products_page_renders_in_the_new_design(): void
    {
        $this->get('/digital-products')->assertOk()->assertSee('3D models')->assertDontSee('Laravel');
    }
}

<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\Section;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The dashboard lists the newest inquiries and only real to do items; the read flag works. */
class DashboardInquiryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        \App\Models\Setting::create(['email' => 'hi@example.com', 'phone_number' => '62800000000', 'address' => 'Jakarta', 'bank' => 'b', 'account_name' => 'n', 'account_number' => '1', 'description_summary' => 'Summary', 'status' => 1]);
        $this->actingAs(User::create(['name' => 'A', 'email' => 'a@example.com', 'password' => bcrypt('Passw0rd!'), 'role' => 0, 'status' => 1]));
    }

    private function inquiry(string $name = 'Rani', int $mark = 0): Inquiry
    {
        return Inquiry::create(['name' => $name, 'email' => 'r@example.com', 'phone' => '0812', 'message' => 'We need a dome for our museum.', 'mark' => $mark, 'status' => 1]);
    }

    public function test_the_dashboard_shows_the_latest_inquiries_and_the_new_count(): void
    {
        $this->inquiry('Rani');
        $this->inquiry('Budi', 1);

        $this->get('/admin/dashboard')->assertOk()->assertSee('Latest inquiries')->assertSee('Rani')->assertSee('Budi')->assertSee('1 new')->assertDontSee('Edit the website')->assertDontSee('Needs attention');
    }

    public function test_an_empty_dashboard_explains_itself(): void
    {
        $this->get('/admin/dashboard')->assertOk()->assertSee('No inquiries yet')->assertSee('Nothing is waiting');
    }

    public function test_the_inquiry_table_loads_and_a_message_can_be_marked_as_read(): void
    {
        $i = $this->inquiry();
        $this->getJson('/admin/inquiry', ['X-Requested-With' => 'XMLHttpRequest'])->assertOk()->assertSee('Mark as read');
        $this->postJson(route('admin.inquiry.verify', $i->id))->assertOk();
        $this->assertSame(1, (int) $i->fresh()->mark);
    }

    public function test_opening_a_message_marks_it_as_read(): void
    {
        $i = $this->inquiry();
        $this->getJson(route('admin.inquiry.show', $i->id))->assertOk()->assertJsonPath('verification_status', 1);
        $this->assertSame(1, (int) $i->fresh()->mark);
    }

    public function test_a_product_hidden_on_purpose_is_not_a_to_do(): void
    {
        $s = Section::create(['name' => 'Display', 'slug' => 'display', 'order' => 1, 'status' => 1]);
        $c = Category::create(['section_id' => $s->id, 'name' => 'Signage', 'slug' => 'signage', 'order' => 1, 'status' => 1]);
        Product::create(['category_id' => $c->id, 'name' => 'Kiosk', 'slug' => 'kiosk', 'summary' => 'x', 'description' => '<p>x</p>', 'status' => 1, 'publish_status' => 'draft']);

        $this->get('/admin/dashboard')->assertOk()->assertDontSee('hidden drafts')->assertSee('1 product has no picture');
    }
}

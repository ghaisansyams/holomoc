<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Section;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The admin sidebar copies the public menu, and each item can be hidden with one click. */
class AdminMenuTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        \App\Models\Setting::create(['email' => 'hi@example.com', 'phone_number' => '62800000000', 'address' => 'Jakarta', 'bank' => 'b', 'account_name' => 'n', 'account_number' => '1', 'description_summary' => 'Summary', 'status' => 1]);
    }

    private function admin(): User
    {
        return User::create(['name' => 'A', 'email' => 'a@example.com', 'password' => bcrypt('Passw0rd!'), 'role' => 0, 'status' => 1]);
    }

    private function product(): Product
    {
        $s = Section::create(['name' => 'Display', 'slug' => 'display', 'order' => 1, 'status' => 1]);
        $c = Category::create(['section_id' => $s->id, 'name' => 'Signage', 'slug' => 'signage', 'order' => 1, 'status' => 1]);
        return Product::create(['category_id' => $c->id, 'name' => 'Kiosk', 'slug' => 'kiosk', 'summary' => 'A kiosk', 'description' => '<p>Copy.</p>', 'status' => 1, 'publish_status' => 'published']);
    }

    public function test_the_sidebar_mirrors_the_public_menu_with_the_dashboard_first(): void
    {
        $this->product();
        $html = $this->actingAs($this->admin())->get('/admin/dashboard')->assertOk()->getContent();
        $order = ['Dashboard', 'Website', 'Display', 'Signage', 'Kiosk', 'About Us', 'Articles', 'Digital Products', 'Equipment', 'Games', 'Orders and messages', 'Account and setup'];
        $at = -1;
        foreach ($order as $label) {
            $pos = strpos($html, '>' . $label . '<', $at + 1);
            $this->assertNotFalse($pos, "$label is missing or out of order in the sidebar");
            $at = $pos;
        }
    }

    public function test_the_sidebar_has_no_dead_menus_and_no_two_entries_for_one_editor(): void
    {
        $html = $this->actingAs($this->admin())->get('/admin/dashboard')->assertOk()->getContent();
        foreach (['/admin/partnership', '/admin/widget', '/admin/service'] as $dead) {
            $this->assertStringNotContainsString('href="' . url($dead) . '"', $html);
        }
        $html = strstr($html, 'id="main"', true) ?: $html; // the sidebar only, not the dashboard shortcuts
        preg_match_all('#href="' . preg_quote(url('/admin/cms'), '#') . '/([a-z-]+)"#', $html, $m);
        $this->assertSame($m[1], array_values(array_unique($m[1])), 'an editor is linked twice in the sidebar');
    }

    public function test_hiding_the_articles_page_removes_it_from_the_website_menu_and_it_can_come_back(): void
    {
        $this->actingAs($this->admin());
        $this->get('/')->assertSee('href="' . url('/articles') . '"', false);

        $this->postJson('/admin/menu/toggle', ['type' => 'page', 'ref' => 'articles', 'visible' => false])->assertOk();
        $this->get('/')->assertDontSee('href="' . url('/articles') . '"', false);
        $this->get('/admin/cms')->assertOk()->assertSee('Hidden');
        $this->get('/games')->assertOk()->assertSee('Games');

        $this->postJson('/admin/menu/toggle', ['type' => 'page', 'ref' => 'articles', 'visible' => true])->assertOk();
        $this->get('/')->assertSee('href="' . url('/articles') . '"', false);
    }

    public function test_a_page_the_menu_does_not_list_can_be_switched_on(): void
    {
        $this->actingAs($this->admin());
        $menu = fn () => collect(\App\Support\Nav::build())->pluck('href')->all();
        $this->get('/')->assertOk();
        $this->assertNotContains(route('clients'), $menu());
        $this->postJson('/admin/menu/toggle', ['type' => 'page', 'ref' => 'clients', 'visible' => true])->assertOk();
        $this->assertContains(route('clients'), $menu());
    }

    public function test_hiding_a_section_and_a_product(): void
    {
        $p = $this->product();
        $this->actingAs($this->admin());
        $this->postJson('/admin/menu/toggle', ['type' => 'section', 'ref' => 'display', 'visible' => false])->assertOk();
        $this->get('/')->assertDontSee('href="' . url('/display') . '"', false);

        $this->postJson('/admin/menu/toggle', ['type' => 'product', 'ref' => (string) $p->id, 'visible' => false])->assertOk();
        $this->assertSame('draft', $p->fresh()->publish_status);
        $this->postJson('/admin/menu/toggle', ['type' => 'product', 'ref' => (string) $p->id, 'visible' => true])->assertOk();
        $this->assertSame('published', $p->fresh()->publish_status);
    }

    public function test_toggle_rejects_bad_input_and_non_admins(): void
    {
        $this->postJson('/admin/menu/toggle', ['type' => 'page', 'ref' => 'games', 'visible' => false])->assertUnauthorized();
        $user = User::create(['name' => 'U', 'email' => 'u@example.com', 'password' => bcrypt('Passw0rd!'), 'role' => 1, 'status' => 1]);
        $this->actingAs($user)->postJson('/admin/menu/toggle', ['type' => 'page', 'ref' => 'games', 'visible' => false])->assertForbidden();

        $this->actingAs($this->admin());
        $this->postJson('/admin/menu/toggle', ['type' => 'page', 'ref' => 'nope', 'visible' => false])->assertNotFound();
        $this->postJson('/admin/menu/toggle', ['type' => 'section', 'ref' => 'nope', 'visible' => false])->assertNotFound();
        $this->postJson('/admin/menu/toggle', ['type' => 'url', 'ref' => 'x', 'visible' => false])->assertStatus(422);
    }

    public function test_games_page_text_video_and_cards_are_edited_in_the_cms(): void
    {
        $this->actingAs($this->admin());
        $this->get('/admin/cms/games')->assertOk();
        $doc = \App\Support\Cms::editable('games');
        $doc['title'] = 'Play with us';
        $doc['video_url'] = 'https://youtu.be/dQw4w9WgXcQ';
        $doc['cards'][0]['visible'] = false;
        $hidden = $doc['cards'][0]['title'];
        $this->postJson('/admin/cms/games/save', ['data' => $doc])->assertOk();
        $this->postJson('/admin/cms/games/publish')->assertOk();
        auth()->logout();

        $this->get('/games')->assertOk()->assertSee('Play with us')->assertDontSee($hidden)
            ->assertSee('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=0', false);
    }

    public function test_a_pdf_can_be_uploaded_and_used_as_a_button_link(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $this->actingAs($this->admin());
        $pdf = \Illuminate\Http\UploadedFile::fake()->createWithContent('brochure.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF");
        $res = $this->post('/admin/media', ['files' => [$pdf]], ['Accept' => 'application/json'])->assertCreated();
        $this->assertSame('file', $res->json('data.0.type'));
        $src = $res->json('data.0.src');
        $this->assertStringEndsWith('.pdf', $src);
        $this->getJson('/admin/media/list?type=file')->assertOk()->assertJsonPath('total', 1);
        $this->getJson('/admin/media/list?type=image')->assertOk()->assertJsonPath('total', 0);

        $doc = \App\Support\Cms::editable('home');
        $doc['hero']['cta_secondary'] = ['label' => 'Download brochure', 'href' => $src];
        $this->postJson('/admin/cms/home/save', ['data' => $doc])->assertOk();
        $this->postJson('/admin/cms/home/publish')->assertOk();
        auth()->logout();
        $this->get('/')->assertOk()->assertSee('href="' . $src . '"', false);
    }

    public function test_the_eye_toggle_and_the_old_setting_switch_stay_in_step(): void
    {
        $this->actingAs($this->admin());
        $this->get('/games')->assertOk();

        $this->postJson('/admin/menu/toggle', ['type' => 'page', 'ref' => 'games', 'visible' => false])->assertOk();
        $this->assertSame(0, (int) \App\Models\Setting::first()->show_games);
        $this->get('/games')->assertSee('Page Unavailable');

        $this->postJson('/admin/menu/toggle', ['type' => 'page', 'ref' => 'games', 'visible' => true])->assertOk();
        $this->assertSame(1, (int) \App\Models\Setting::first()->show_games);
        $this->get('/games')->assertOk();
    }

    public function test_the_setting_form_no_longer_repeats_the_menu_switches(): void
    {
        $html = $this->actingAs($this->admin())->get('/admin/setting')->assertOk()->getContent();
        $this->assertStringNotContainsString('show_games', $html);
        $this->assertStringNotContainsString('name="brochure"', $html);
    }

    public function test_contact_details_form_saves_only_email_phone_and_address(): void
    {
        $s = \App\Models\Setting::first();
        $html = $this->actingAs($this->admin())->get('/admin/setting')->assertOk()->getContent();
        $this->assertStringNotContainsString('account_number', $html);

        $this->put('/admin/setting/' . $s->id, ['email' => 'new@example.com', 'phone_number' => '62811', 'address' => 'Jl. Baru 1'])
            ->assertRedirect(route('admin.setting.index'));
        $this->assertSame('new@example.com', $s->fresh()->email);
        $this->put('/admin/setting/' . $s->id, ['email' => 'bad', 'phone_number' => '', 'address' => ''])->assertSessionHasErrors(['email', 'phone_number', 'address']);
    }

    public function test_every_page_ends_with_the_closing_banner_and_footer(): void
    {
        $home = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('closer-btns', $home);
        $this->assertStringContainsString(route('inquiry'), $home);
        $this->assertStringContainsString('mailto:hi@example.com', $home);
        $this->assertLessThan(strpos($home, '<footer'), strpos($home, 'closer-cta'));

        $this->get('/portfolio')->assertOk()->assertSee('closer-btns', false);
        $this->get('/inquiry')->assertOk()->assertDontSee('closer-cta', false)->assertSee('class="foot"', false);
    }

    public function test_section_and_category_headers_are_edited_in_the_sidebar(): void
    {
        $p = $this->product();
        Product::create(['category_id' => $p->category_id, 'name' => 'Sign', 'slug' => 'sign', 'summary' => 'A sign', 'description' => '<p>x</p>', 'status' => 1, 'publish_status' => 'published']);
        $cat = $p->category;
        $section = $cat->section;
        $this->actingAs($this->admin());

        $html = $this->get('/admin/dashboard')->getContent();
        $this->assertStringContainsString(route('admin.header.edit', ['section', $section->id]), $html);
        $this->assertStringContainsString(route('admin.header.edit', ['category', $cat->id]), $html);

        $this->get(route('admin.header.edit', ['section', $section->id]))->assertOk()->assertSee('Intro text');
        $this->post(route('admin.header.update', ['section', $section->id]), ['description' => 'Screens for every room.', 'image' => 'media/x.jpg'])->assertRedirect();
        $this->post(route('admin.header.update', ['category', $cat->id]), ['description' => 'Kiosks and signs.'])->assertRedirect();

        $this->get('/display')->assertOk()->assertSee('Screens for every room.');
        $this->get('/display/signage')->assertOk()->assertSee('Kiosks and signs.');
        $this->get(route('admin.header.edit', ['nope', 1]))->assertNotFound();
    }

    public function test_call_out_texts_of_section_category_and_portfolio_pages_come_from_the_cms(): void
    {
        $p = $this->product();
        Product::create(['category_id' => $p->category_id, 'name' => 'Sign', 'slug' => 'sign', 'summary' => 'A sign', 'description' => '<p>x</p>', 'status' => 1, 'publish_status' => 'published']);
        $this->actingAs($this->admin());
        $doc = \App\Support\CmsDefaults::pages();
        $doc['section_cta_title'] = 'Section call out X';
        $doc['section_cta_text'] = 'Talk to us about :name';
        $doc['products_cta_title'] = 'Shelf call out Y';
        $this->postJson('/admin/cms/pages/save', ['data' => $doc])->assertOk();
        $this->postJson('/admin/cms/pages/publish')->assertOk();
        $folio = \App\Support\CmsDefaults::portfolio();
        $folio['cta_title'] = 'Portfolio call out Z';
        $this->postJson('/admin/cms/portfolio/save', ['data' => $folio])->assertOk();
        $this->postJson('/admin/cms/portfolio/publish')->assertOk();

        $this->get('/display')->assertSee('Section call out X')->assertSee('Talk to us about Display');
        $this->get('/display/signage')->assertSee('Shelf call out Y');
        $this->get('/portfolio')->assertSee('Portfolio call out Z');
    }

    public function test_home_what_we_do_uses_the_category_description(): void
    {
        $p = $this->product();
        $p->category->update(['slug' => 'digital-signage', 'description' => 'Written in the admin.']);
        $this->get('/')->assertOk()->assertSee('Written in the admin.');
    }

    public function test_the_homepage_editor_lists_the_three_bundled_hero_photos(): void
    {
        $this->actingAs($this->admin());
        $imgs = \App\Support\Cms::editable('home')['hero']['images'];
        $this->assertCount(3, $imgs);
        $this->assertStringContainsString('/revamp/hero/', $imgs[0]['image']);

        $doc = \App\Support\CmsDefaults::home();
        $doc['hero']['images'] = [['image' => 'media/one.jpg']];
        $this->postJson('/admin/cms/home/save', ['data' => $doc])->assertOk();
        $this->assertSame([['image' => 'media/one.jpg']], \App\Support\Cms::editable('home')['hero']['images']);
    }
}

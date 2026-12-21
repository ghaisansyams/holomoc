<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Section;
use App\Models\Setting;
use App\Support\Cms;
use App\Support\Nav;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/** One click show / hide for the items of the website menu, from the admin sidebar. */
class MenuController extends Controller
{
    private const FLAGS = ['articles' => 'show_articles', 'games' => 'show_games', 'equipments' => 'show_equipments', 'digital-products' => 'show_digital_products'];

    public function toggle(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:section,page,product',
            'ref' => 'required|string|max:120',
            'visible' => 'required|boolean',
        ]);
        $visible = (bool) $data['visible'];

        if ($data['type'] === 'product') {
            $p = Product::where('status', 1)->findOrFail($data['ref']);
            $p->update(['publish_status' => $visible ? 'published' : 'draft', 'published_at' => $visible ? ($p->published_at ?? now()) : $p->published_at]);
        } elseif ($data['type'] === 'section') {
            abort_unless(Section::where('slug', $data['ref'])->where('status', 1)->exists(), 404);
            Cms::setNavVisible('section', $data['ref'], $visible);
        } else {
            abort_unless(isset(Nav::PAGES[$data['ref']]), 404);
            Cms::setNavVisible('page', $data['ref'], $visible);
            // These four pages also have an older switch on the Setting row; keep both in step.
            if ($col = self::FLAGS[$data['ref']] ?? null) {
                if ($setting = Setting::first()) $setting->update([$col => $visible ? 1 : 0]);
            }
        }
        Cache::forget('nav_sections');

        return response()->json(['ok' => true, 'visible' => $visible]);
    }
}

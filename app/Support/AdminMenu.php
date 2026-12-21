<?php

namespace App\Support;

use App\Models\Product;
use App\Models\Section;

/**
 * The admin "Website" menu. It copies the left menu of the public site, so an editor finds a page where visitors find it.
 * Each node says where to edit it and, when it can be hidden, how to switch it on or off.
 */
class AdminMenu
{
    /** Pages that can appear in the public menu. Where each one is edited. */
    private const PAGE_EDIT = [
        'about' => ['cms' => 'about'],
        // The headline of the Articles page lives in "All products and Articles text", so it is not offered twice.
        'articles' => ['list' => 'admin.article.index', 'listLabel' => 'Articles'],
        'digital-products' => ['cms' => 'digital-products', 'list' => 'admin.digital-product.index', 'listLabel' => 'Items'],
        'equipments' => ['cms' => 'equipments', 'list' => 'admin.equipment.index', 'listLabel' => 'Items'],
        'games' => ['cms' => 'games', 'list' => 'admin.game.index', 'listLabel' => 'Games'],
        'clients' => ['cms' => 'clients'],
        'inquiry' => ['cms' => 'contact'],
        'login' => [],
    ];

    private const PAGE_ICON = ['about' => 'users', 'articles' => 'news', 'digital-products' => 'cube', 'equipments' => 'monitor', 'games' => 'gamepad', 'clients' => 'users', 'inquiry' => 'mail', 'login' => 'login'];

    public static function tree(): array
    {
        $sections = Section::with(['categories' => fn ($q) => $q->where('status', 1)->orderBy('order')])->where('status', 1)->orderBy('order')->get();
        $products = Product::where('status', 1)->orderBy('name')->get(['id', 'name', 'category_id', 'publish_status'])->groupBy('category_id');
        $items = Cms::liveNav()['items'] ?? [];
        $own = collect($items)->where('type', 'section')->pluck('ref')->all();

        $nodes = [];
        $pagesListed = [];
        foreach ($items as $item) {
            $visible = (bool) ($item['visible'] ?? true);
            $label = trim($item['label'] ?? '');
            switch ($item['type'] ?? '') {
                case 'home':
                    $nodes[] = self::node($label ?: 'Home', 'home', route('admin.cms.edit', 'home'), 'cms:home');
                    break;
                case 'heading':
                    if ($label !== '') $nodes[] = ['heading' => $label];
                    break;
                case 'section':
                    if ($s = $sections->firstWhere('slug', $item['ref'] ?? '')) $nodes[] = self::section($s, $products, $label, $visible);
                    break;
                case 'sections':
                    foreach ($sections->reject(fn ($s) => in_array($s->slug, $own, true)) as $s) $nodes[] = self::section($s, $products, '', $visible);
                    break;
                case 'page':
                    $ref = $item['ref'] ?? '';
                    if (isset(Nav::PAGES[$ref], self::PAGE_EDIT[$ref])) {
                        $pagesListed[] = $ref;
                        $nodes[] = self::page($ref, $label, $visible && !Nav::flagOff($ref));
                    }
                    break;
            }
        }

        // Pages the menu does not list yet: shown as hidden, so one click puts them in.
        $missing = array_values(array_diff(array_keys(self::PAGE_EDIT), $pagesListed));
        if ($missing) {
            $nodes[] = ['heading' => 'Not in the menu'];
            foreach ($missing as $ref) $nodes[] = self::page($ref, '', false);
        }

        return self::mark($nodes);
    }

    private static function section(Section $s, $products, string $label, bool $visible): array
    {
        $cats = $s->categories;
        $top = $cats->filter(fn ($c) => !$c->parent_id || !$cats->contains('id', $c->parent_id));
        $kids = $top->map(function ($c) use ($cats, $products) {
            $sub = $cats->where('parent_id', $c->id)->map(fn ($g) => self::category($g, [], $products));
            return self::category($c, $sub->values()->all(), $products);
        })->values()->all();

        $n = self::node($label ?: $s->name, Icon::forSection($s->slug), route('admin.header.edit', ['section', $s->id]), 'section:' . $s->slug, $kids);
        $n['toggle'] = ['type' => 'section', 'ref' => $s->slug, 'visible' => $visible];
        return $n;
    }

    private static function category($c, array $subs, $products): array
    {
        $own = ($products[$c->id] ?? collect())->map(function ($p) {
            $n = self::node($p->name, null, route('admin.product.microsite', $p), 'product:' . $p->id);
            $n['toggle'] = ['type' => 'product', 'ref' => (string) $p->id, 'visible' => $p->publish_status === 'published'];
            return $n;
        })->all();

        return self::node($c->name, null, route('admin.header.edit', ['category', $c->id]), 'category:' . $c->id, array_merge($subs, $own));
    }

    private static function page(string $ref, string $label, bool $visible): array
    {
        $spec = self::PAGE_EDIT[$ref];
        $name = $label ?: Nav::PAGES[$ref];
        $kids = [];
        $url = null;
        if (isset($spec['cms'])) {
            $url = route('admin.cms.edit', $spec['cms']);
            $kids[] = self::node('Page text and media', null, $url, 'cms:' . $spec['cms']);
        }
        if (isset($spec['list'])) $kids[] = self::node($spec['listLabel'], null, route($spec['list']), 'list:' . $ref);
        // A page with one place to edit links there directly; with two, the row opens both.
        $n = self::node($name, self::PAGE_ICON[$ref] ?? 'grid', count($kids) === 1 ? $kids[0]['url'] : null, count($kids) === 1 ? $kids[0]['id'] : 'page:' . $ref, count($kids) === 1 ? [] : $kids);
        $n['toggle'] = ['type' => 'page', 'ref' => $ref, 'visible' => $visible];
        return $n;
    }

    private static function node(string $label, ?string $icon, ?string $url, string $id, array $children = []): array
    {
        return ['label' => $label, 'icon' => $icon, 'url' => $url, 'id' => $id, 'children' => $children, 'toggle' => null];
    }

    /** Flag the row being edited and open its branch. */
    private static function mark(array $nodes): array
    {
        $here = rtrim(request()->url(), '/');
        $pid = request()->route('product')?->id ?? null;
        $walk = function (array $list) use (&$walk, $here, $pid): array {
            foreach ($list as &$n) {
                if (isset($n['heading'])) continue;
                $n['children'] = $walk($n['children']);
                $n['active'] = $n['url'] !== null && rtrim($n['url'], '/') === $here
                    || ($pid && $n['id'] === 'product:' . $pid);
                $n['open'] = $n['active'] || collect($n['children'])->contains(fn ($c) => !empty($c['active']) || !empty($c['open']));
            }
            return $list;
        };
        return $walk($nodes);
    }
}

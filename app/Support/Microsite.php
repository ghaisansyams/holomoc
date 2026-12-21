<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Str;

/**
 * Product microsites are an ordered list of typed blocks. Each product owns its list,
 * so two products can tell different stories with different sections.
 * Field specs (k = key, t = type, l = label) are shared with the admin builder.
 */
class Microsite
{
    public static function layouts(): array
    {
        return [
            'hero' => ['stack' => 'Text left, image right', 'overlay' => 'Image behind text', 'split' => 'Text left, image right (wider text)'],
            'story' => ['default' => 'Text then steps', 'split' => 'Image beside text'],
            'features' => ['grid3' => 'Three columns', 'grid2' => 'Two columns', 'list' => 'Numbered list'],
            'usecases' => ['grid2' => 'Two columns', 'grid3' => 'Three columns'],
            'gallery' => ['grid' => 'Grid', 'mosaic' => 'Mosaic', 'carousel' => 'Scrolling strip'],
        ];
    }

    public static function backgrounds(): array
    {
        return ['default' => 'Page background', 'surface' => 'Raised surface', 'accent' => 'Accent tint', 'dark' => 'Always dark', 'image' => 'Image'];
    }

    public static function animations(): array
    {
        return ['rise' => 'Fade up', 'fade' => 'Fade in', 'mask' => 'Image mask reveal', 'none' => 'None'];
    }

    /** Fields every block shares. */
    public static function common(): array
    {
        return [
            ['k' => 'nav_label', 't' => 'text', 'l' => 'Navigation label', 'h' => 'Shown in the side / top section navigation. Leave empty to hide this section from it.'],
            ['k' => 'bg', 't' => 'select', 'l' => 'Background', 'o' => self::backgrounds()],
            ['k' => 'bg_image', 't' => 'media', 'l' => 'Background image', 'h' => 'Used when background is "Image".', 'show' => ['bg', 'image']],
            ['k' => 'accent', 't' => 'color', 'l' => 'Accent colour', 'h' => 'Overrides the product accent for this section only. Empty = inherit.'],
            ['k' => 'animation', 't' => 'select', 'l' => 'Scroll animation', 'o' => self::animations()],
            ['k' => 'title_style', 't' => 'select', 'l' => 'Headline style', 'o' => ['default' => 'Default', 'display' => 'Large display', 'mono' => 'Mono caps']],
        ];
    }

    public static function types(): array
    {
        $title = ['k' => 'title', 't' => 'text', 'l' => 'Headline'];
        $lede = ['k' => 'lede', 't' => 'textarea', 'l' => 'Intro text'];
        return [
            'hero' => ['label' => 'Hero', 'icon' => 'film', 'fields' => [
                ['k' => 'layout', 't' => 'select', 'l' => 'Layout', 'o' => self::layouts()['hero']],
                ['k' => 'title', 't' => 'text', 'l' => 'Headline', 'h' => 'Empty = product name.'],
                ['k' => 'tagline', 't' => 'text', 'l' => 'Hook / tagline'],
                ['k' => 'text', 't' => 'textarea', 'l' => 'Supporting text', 'h' => 'Empty = product summary.'],
                ['k' => 'hook', 't' => 'text', 'l' => 'Second hook (left column)', 'h' => 'A short punchy line under the supporting text.'],
                ['k' => 'points', 't' => 'lines', 'l' => 'Quick points (left column)', 'h' => 'One per line, shown as a checklist.'],
                ['k' => 'cta_label', 't' => 'text', 'l' => 'Button label'],
                ['k' => 'image', 't' => 'media', 'l' => 'Key visual', 'h' => 'Empty = first product image.'],
                ['k' => 'video_url', 't' => 'url', 'pick' => 'video', 'l' => 'Video (YouTube / Vimeo / MP4)', 'h' => 'Optional. Adds a play button on the key visual.'],
                ['k' => 'highlights', 't' => 'list', 'l' => 'Key facts', 'max' => 4, 'tk' => 'value', 'f' => [['k' => 'value', 't' => 'text', 'l' => 'Value'], ['k' => 'label', 't' => 'text', 'l' => 'Label']], 'd' => ['value' => '', 'label' => '']],
                ['k' => 'badges', 't' => 'lines', 'l' => 'Badges', 'h' => 'One per line.'],
            ]],
            'story' => ['label' => 'Concept & workflow', 'icon' => 'compass', 'fields' => [
                ['k' => 'layout', 't' => 'select', 'l' => 'Layout', 'o' => self::layouts()['story']],
                $title, $lede,
                ['k' => 'body', 't' => 'html', 'l' => 'Body text'],
                ['k' => 'image', 't' => 'media', 'l' => 'Image'],
                ['k' => 'video_url', 't' => 'url', 'l' => 'YouTube video link', 'h' => 'Paste the address of the video (watch, youtu.be or Shorts link). It plays under the description. Vimeo and MP4 work too.'],
                ['k' => 'steps', 't' => 'list', 'l' => 'Workflow steps', 'tk' => 'title', 'f' => [['k' => 'title', 't' => 'text', 'l' => 'Step'], ['k' => 'text', 't' => 'textarea', 'l' => 'Description']], 'd' => ['title' => '', 'text' => '']],
            ]],
            'features' => ['label' => 'Features', 'icon' => 'layers', 'fields' => [
                ['k' => 'layout', 't' => 'select', 'l' => 'Layout', 'o' => self::layouts()['features']],
                $title, $lede,
                ['k' => 'items', 't' => 'list', 'l' => 'Features', 'tk' => 'title', 'f' => [['k' => 'icon', 't' => 'icon', 'l' => 'Icon'], ['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'text', 't' => 'textarea', 'l' => 'Description']], 'd' => ['icon' => 'check', 'title' => '', 'text' => '']],
            ]],
            'specs' => ['label' => 'Tech & spec', 'icon' => 'cpu', 'fields' => [
                $title, $lede,
                ['k' => 'groups', 't' => 'list', 'l' => 'Spec groups', 'tk' => 'group', 'f' => [['k' => 'group', 't' => 'text', 'l' => 'Group name'], ['k' => 'rows', 't' => 'list', 'l' => 'Rows', 'tk' => 'label', 'f' => [['k' => 'label', 't' => 'text', 'l' => 'Label'], ['k' => 'value', 't' => 'text', 'l' => 'Value']], 'd' => ['label' => '', 'value' => '']]], 'd' => ['group' => 'Specification', 'rows' => []]],
            ]],
            'setup' => ['label' => 'Product set up', 'icon' => 'sliders', 'fields' => [
                $title, $lede,
                ['k' => 'image', 't' => 'media', 'l' => 'Set up diagram', 'h' => 'Optional. Shown above the numbered parts.'],
                ['k' => 'items', 't' => 'list', 'l' => 'Parts', 'tk' => 'title', 'f' => [['k' => 'icon', 't' => 'icon', 'l' => 'Icon'], ['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'text', 't' => 'textarea', 'l' => 'Description']], 'd' => ['icon' => 'cpu', 'title' => '', 'text' => '']],
            ]],
            'usecases' => ['label' => 'Applications & use cases', 'icon' => 'compass', 'fields' => [
                ['k' => 'layout', 't' => 'select', 'l' => 'Layout', 'o' => self::layouts()['usecases']],
                $title, $lede,
                ['k' => 'items', 't' => 'list', 'l' => 'Use cases', 'tk' => 'title', 'f' => [['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'tag', 't' => 'text', 'l' => 'Tag (venue / audience)'], ['k' => 'text', 't' => 'textarea', 'l' => 'Description'], ['k' => 'extra', 't' => 'textarea', 'l' => 'Extra text', 'h' => 'Optional second paragraph beside the image.'], ['k' => 'image', 't' => 'media', 'l' => 'Image']], 'd' => ['title' => '', 'tag' => '', 'text' => '', 'extra' => '', 'image' => '']],
            ]],
            'options' => ['label' => 'Custom & config', 'icon' => 'sliders', 'fields' => [
                $title, $lede,
                ['k' => 'options', 't' => 'list', 'l' => 'Options', 'tk' => 'title', 'f' => [['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'text', 't' => 'textarea', 'l' => 'Description'], ['k' => 'choices', 't' => 'lines', 'l' => 'Choices', 'h' => 'One per line. Visitors can tick these and they travel with the quote request.']], 'd' => ['title' => '', 'text' => '', 'choices' => []]],
            ]],
            'requirements' => ['label' => 'Project requirements', 'icon' => 'building', 'fields' => [
                $title, $lede,
                ['k' => 'items', 't' => 'list', 'l' => 'Requirement groups', 'tk' => 'title', 'f' => [['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'rows', 't' => 'lines', 'l' => 'Items', 'h' => 'One per line.']], 'd' => ['title' => '', 'rows' => []]],
                ['k' => 'timeline', 't' => 'list', 'l' => 'Typical timeline', 'tk' => 'phase', 'f' => [['k' => 'phase', 't' => 'text', 'l' => 'Phase'], ['k' => 'duration', 't' => 'text', 'l' => 'Duration']], 'd' => ['phase' => '', 'duration' => '']],
            ]],
            'pricing' => ['label' => 'Pricing & engagement', 'icon' => 'tag', 'fields' => [
                $title, $lede,
                ['k' => 'tiers', 't' => 'list', 'l' => 'Packages', 'tk' => 'name', 'f' => [['k' => 'name', 't' => 'text', 'l' => 'Name'], ['k' => 'price', 't' => 'text', 'l' => 'Price text', 'h' => 'e.g. "Rp 25 jt" or "On request".'], ['k' => 'unit', 't' => 'text', 'l' => 'Unit'], ['k' => 'desc', 't' => 'textarea', 'l' => 'Description'], ['k' => 'features', 't' => 'lines', 'l' => 'Includes', 'h' => 'One per line.'], ['k' => 'highlight', 't' => 'toggle', 'l' => 'Highlight this package']], 'd' => ['name' => '', 'price' => 'On request', 'unit' => '', 'desc' => '', 'features' => [], 'highlight' => false]],
                ['k' => 'note', 't' => 'text', 'l' => 'Footnote'],
            ]],
            'faq' => ['label' => 'FAQ', 'icon' => 'news', 'fields' => [
                $title,
                ['k' => 'items', 't' => 'list', 'l' => 'Questions', 'tk' => 'q', 'f' => [['k' => 'q', 't' => 'text', 'l' => 'Question'], ['k' => 'a', 't' => 'textarea', 'l' => 'Answer']], 'd' => ['q' => '', 'a' => '']],
            ]],
            'gallery' => ['label' => 'Gallery', 'icon' => 'film', 'fields' => [
                ['k' => 'layout', 't' => 'select', 'l' => 'Layout', 'o' => self::layouts()['gallery']],
                $title, $lede,
                ['k' => 'extra', 't' => 'textarea', 'l' => 'Extra text (left column)', 'h' => 'Optional. Shown beside the images.'],
                ['k' => 'items', 't' => 'list', 'l' => 'Images', 'tk' => 'caption', 'f' => [['k' => 'image', 't' => 'media', 'l' => 'Image'], ['k' => 'caption', 't' => 'text', 'l' => 'Caption']], 'd' => ['image' => '', 'caption' => '']],
                ['k' => 'video_url', 't' => 'url', 'pick' => 'video', 'l' => 'Video (YouTube / Vimeo / MP4)'],
            ]],
            'text' => ['label' => 'Free text', 'icon' => 'news', 'fields' => [
                $title,
                ['k' => 'body', 't' => 'html', 'l' => 'Body text'],
                ['k' => 'image', 't' => 'media', 'l' => 'Image'],
            ]],
            'related' => ['label' => 'Related solutions', 'icon' => 'grid', 'fields' => [
                $title,
                ['k' => 'mode', 't' => 'select', 'l' => 'Selection', 'o' => ['auto' => 'Automatic (same section)', 'manual' => 'Pick manually']],
                ['k' => 'products', 't' => 'products', 'l' => 'Products', 'show' => ['mode', 'manual']],
            ]],
            'cta' => ['label' => 'Call to action', 'icon' => 'mail', 'fields' => [
                $title,
                ['k' => 'text', 't' => 'textarea', 'l' => 'Text'],
                ['k' => 'button', 't' => 'text', 'l' => 'Button label'],
                ['k' => 'href', 't' => 'url', 'pick' => 'file', 'l' => 'Button link', 'h' => 'Paste a link, or choose a PDF or other file from the media library.', 'h' => 'Empty = inquiry form for this product.'],
            ]],
        ];
    }

    /** Client-side payload for the builder. */
    public static function schema(): array
    {
        return ['common' => self::common(), 'types' => self::types()];
    }

    public static function newBlock(string $type): array
    {
        $b = ['id' => 'b' . Str::lower(Str::random(6)), 'type' => $type, 'enabled' => true, 'nav_label' => self::types()[$type]['label'] ?? '', 'bg' => 'default', 'accent' => '', 'animation' => 'rise', 'title_style' => 'default'];
        foreach (self::types()[$type]['fields'] ?? [] as $f) {
            $b[$f['k']] ??= match ($f['t']) { 'list', 'lines', 'products' => [], 'toggle' => false, default => ($f['o'] ?? null) ? array_key_first($f['o']) : '' };
        }
        return $b;
    }

    /** Blocks + accent for a product in one language (default: the visitor's). */
    public static function forProduct(Product $p, bool $draft = false, ?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $data = $draft ? ($p->microsite_draft ?? $p->microsite) : $p->microsite;
        $blocks = null;
        if (is_array($data)) {
            if ($locale !== 'en') $blocks = $data['locales'][$locale]['blocks'] ?? null;
            $blocks ??= $data['blocks'] ?? null;
        }
        $fresh = fn () => \App\Support\Cms::withLocale($locale, fn () => self::defaults($p));
        // Pages saved from the old sample template still hold its filler text: rebuild them, keeping what was typed in the hero.
        if ($blocks !== null && stripos((string) json_encode($blocks), 'lorem ipsum') !== false) {
            $typed = array_filter(collect($blocks)->firstWhere('type', 'hero') ?? [], fn ($v) => $v !== '' && $v !== []);
            $blocks = array_map(fn ($b) => $b['type'] === 'hero' ? array_merge($b, array_diff_key($typed, ['id' => 0, 'nav_label' => 0])) : $b, $fresh());
        }
        $blocks ??= $fresh();
        return ['blocks' => array_values($blocks), 'accent' => $p->accent];
    }

    /**
     * Default page, in the client's order: hero, product description, application and use case,
     * product set up, feature and advantage, parameters, FAQ, then a closing quote button.
     * The words come from ProductPages and can be changed per product in the builder.
     */
    public static function defaults(Product $p): array
    {
        $c = ProductPages::for($p);
        $img = $p->images->first()?->image;
        $body = $c['about']
            ? implode('', array_map(fn ($t) => '<p>' . e($t) . '</p>', $c['about']))
            : (Cms::clean($p->description) ?: '<p>' . e($c['lead']) . '</p>');

        return [
            array_merge(self::newBlock('hero'), ['nav_label' => __('Hero'), 'layout' => 'stack', 'tagline' => $p->tagline ?? '', 'hook' => $c['hook'], 'points' => $c['points'], 'cta_label' => 'Request a quote', 'image' => $img ?? '']),
            array_merge(self::newBlock('story'), ['nav_label' => __('Product Description'), 'title' => __('Product description'), 'body' => $body, 'video_url' => $c['video'] ?? '', 'steps' => []]),
            array_merge(self::newBlock('usecases'), ['nav_label' => __('Application & Use Case'), 'title' => __('Where it works best'), 'layout' => 'grid2', 'items' => array_map(
                fn ($u) => ['title' => $u[0], 'tag' => $u[1], 'text' => $u[2], 'extra' => '', 'image' => ''], $c['uses']
            )]),
            array_merge(self::newBlock('setup'), ['nav_label' => __('Product Set Up'), 'title' => __('Product set up'), 'image' => '', 'items' => array_map(
                fn ($i) => ['icon' => $i[0], 'title' => $i[1], 'text' => $i[2]], $c['setup']
            )]),
            array_merge(self::newBlock('features'), ['nav_label' => __('Feature & Advantage'), 'title' => __('Feature and advantage'), 'layout' => 'grid2', 'items' => array_map(
                fn ($f) => ['icon' => $f[0], 'title' => $f[1], 'text' => $f[2]], $c['features']
            )]),
            array_merge(self::newBlock('specs'), ['nav_label' => __('Parameters'), 'title' => __('Parameters'), 'groups' => [
                ['group' => __('Parameters'), 'rows' => array_map(fn ($r) => ['label' => $r[0], 'value' => $r[1]], $c['params'])],
            ]]),
            array_merge(self::newBlock('faq'), ['nav_label' => 'FAQ', 'title' => __('Frequently asked questions'), 'items' => array_map(
                fn ($q) => ['q' => $q[0], 'a' => $q[1]], $c['faq']
            )]),
            array_merge(self::newBlock('cta'), ['nav_label' => '', 'title' => __('Bring :name to your venue.', ['name' => $p->name]), 'text' => __('Send us the space and the date and we will come back with next steps.'), 'button' => 'Request a quote']),
        ];
    }
}

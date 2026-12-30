<?php

namespace App\Support\Cms;

use App\Support\Icon;
use App\Support\Microsite;

/** Field specs for the admin editors (home, navigation, brand). Product microsites live in Microsite. */
class Schemas
{
    public const FONTS_DISPLAY = ['DM Sans' => 'DM Sans', 'Space Grotesk' => 'Space Grotesk', 'Sora' => 'Sora', 'Manrope' => 'Manrope', 'Outfit' => 'Outfit', 'Plus Jakarta Sans' => 'Plus Jakarta Sans', 'Instrument Sans' => 'Instrument Sans'];
    public const FONTS_BODY = ['DM Sans' => 'DM Sans', 'Inter' => 'Inter', 'Work Sans' => 'Work Sans', 'IBM Plex Sans' => 'IBM Plex Sans', 'Source Sans 3' => 'Source Sans 3'];

    public static function for(string $key): array
    {
        return match ($key) {
            'home' => self::home(),
            'nav' => [['k' => 'items', 't' => 'list', 'l' => 'Menu items', 'f' => '@nav', 'tk' => 'label', 'd' => ['type' => 'url', 'label' => 'New item', 'icon' => 'arrow-ur', 'ref' => '', 'href' => '/', 'visible' => true, 'children_auto' => true, 'children' => []]]],
            'brand' => self::brand(),
            'contact' => self::contact(),
            'about' => self::about(),
            'portfolio' => self::portfolio(),
            'clients' => self::clients(),
            'pages' => self::pages(),
            'games', 'equipments', 'digital-products' => self::shop(),
            default => [],
        };
    }

    public static function navItem(): array
    {
        return [
            ['k' => 'type', 't' => 'select', 'l' => 'Type', 'o' => ['home' => 'Home', 'heading' => 'Group heading (no link)', 'sections' => 'All catalog sections (automatic)', 'section' => 'One section', 'category' => 'One category', 'product' => 'One product', 'page' => 'Site page', 'url' => 'Custom link']],
            ['k' => 'label', 't' => 'text', 'l' => 'Label', 'h' => 'Empty = use the real name of the section / category / product.'],
            ['k' => 'icon', 't' => 'icon', 'l' => 'Icon', 'hide' => ['type', ['heading', 'category', 'product']]],
            ['k' => 'ref', 't' => 'ref', 'l' => 'Points to', 'show' => ['type', ['section', 'category', 'product', 'page']]],
            ['k' => 'href', 't' => 'url', 'l' => 'Link', 'pick' => 'file', 'h' => 'Paste a link, or choose a PDF or other file from the media library.', 'show' => ['type', ['url']]],
            ['k' => 'children_auto', 't' => 'toggle', 'l' => 'List its categories automatically', 'show' => ['type', ['section']]],
            ['k' => 'visible', 't' => 'toggle', 'l' => 'Visible'],
            ['k' => 'children', 't' => 'list', 'l' => 'Sub-items', 'f' => '@nav', 'tk' => 'label', 'max' => 20, 'd' => ['type' => 'url', 'label' => 'New item', 'icon' => 'arrow-ur', 'ref' => '', 'href' => '/', 'visible' => true, 'children_auto' => true, 'children' => []]],
        ];
    }

    public static function home(): array
    {
        $head = [['k' => 'eyebrow', 't' => 'text', 'l' => 'Eyebrow'], ['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'text', 't' => 'textarea', 'l' => 'Text']];
        $icon = ['k' => 'icon', 't' => 'icon', 'l' => 'Icon'];
        $types = [
            'pillars' => ['label' => 'Entry cards', 'icon' => 'grid', 'fields' => [['k' => 'items', 't' => 'list', 'l' => 'Cards', 'tk' => 'title', 'max' => 8, 'f' => [$icon, ['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'text', 't' => 'textarea', 'l' => 'Text'], ['k' => 'href', 't' => 'url', 'l' => 'Link', 'pick' => 'file', 'h' => 'Paste a link, or choose a PDF or other file from the media library.']], 'd' => ['icon' => 'grid', 'title' => '', 'text' => '', 'href' => '/']]]],
            'stats' => ['label' => 'Key numbers', 'icon' => 'chart', 'fields' => [['k' => 'eyebrow', 't' => 'text', 'l' => 'Eyebrow'], ['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'text', 't' => 'textarea', 'l' => 'Text'], ['k' => 'items', 't' => 'list', 'l' => 'Numbers', 'tk' => 'label', 'max' => 6, 'f' => [['k' => 'value', 't' => 'text', 'l' => 'Value'], ['k' => 'suffix', 't' => 'text', 'l' => 'Suffix'], ['k' => 'label', 't' => 'text', 'l' => 'Label']], 'd' => ['value' => '', 'suffix' => '', 'label' => '']]]],
            'impact' => ['label' => 'Industry cards (each opens a pop up)', 'icon' => 'grid', 'fields' => array_merge($head, [['k' => 'items', 't' => 'list', 'l' => 'Cards', 'tk' => 'title', 'max' => 6, 'f' => [$icon, ['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'text', 't' => 'textarea', 'l' => 'Short line on the card'], ['k' => 'image', 't' => 'media', 'l' => 'Pop up image'], ['k' => 'detail', 't' => 'textarea', 'l' => 'Pop up description']], 'd' => ['icon' => 'grid', 'title' => '', 'text' => '', 'image' => '', 'detail' => '']]])],
            'featured' => ['label' => 'Featured solutions', 'icon' => 'grid', 'fields' => array_merge($head, [['k' => 'products', 't' => 'products', 'l' => 'Products', 'h' => 'Leave empty to show products marked "Featured", then the newest.']])],
            'portfolio' => ['label' => 'Portfolio (first three projects)', 'icon' => 'film', 'fields' => [['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'text', 't' => 'textarea', 'l' => 'Text']]],
            'whatwedo' => ['label' => 'What we do (one card per catalog sub menu)', 'icon' => 'grid', 'fields' => array_merge($head, [['k' => 'button', 't' => 'text', 'l' => 'Link label']])],
            'categories' => ['label' => 'Explore categories', 'icon' => 'grid', 'fields' => $head],
            'finder' => ['label' => 'Solution finder', 'icon' => 'compass', 'fields' => $head],
            'services' => ['label' => 'What we do', 'icon' => 'layers', 'fields' => array_merge($head, [['k' => 'items', 't' => 'list', 'l' => 'Services', 'tk' => 'title', 'max' => 12, 'f' => [$icon, ['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'text', 't' => 'textarea', 'l' => 'Text']], 'd' => ['icon' => 'layers', 'title' => '', 'text' => '']]])],
            'integration' => ['label' => 'How we bring technologies together', 'icon' => 'layers', 'fields' => array_merge($head, [
                ['k' => 'top', 't' => 'list', 'l' => 'Top row', 'tk' => 'title', 'max' => 4, 'f' => [$icon, ['k' => 'title', 't' => 'text', 'l' => 'Title']], 'd' => ['icon' => 'layers', 'title' => '']],
                ['k' => 'result', 't' => 'text', 'l' => 'Result (the equals line)'],
                ['k' => 'bottom', 't' => 'list', 'l' => 'Bottom row', 'tk' => 'title', 'max' => 4, 'f' => [$icon, ['k' => 'title', 't' => 'text', 'l' => 'Title']], 'd' => ['icon' => 'layers', 'title' => '']],
            ])],
            'projects' => ['label' => 'Featured projects / other works', 'icon' => 'film', 'fields' => array_merge($head, [['k' => 'products', 't' => 'products', 'l' => 'Products or projects', 'h' => 'Leave empty to show items from the "Other Works" section.']])],
            'clients' => ['label' => 'Clients (the logos are edited under Our Clients)', 'icon' => 'users', 'fields' => $head],
            'process' => ['label' => 'How we work', 'icon' => 'compass', 'fields' => array_merge($head, [['k' => 'items', 't' => 'list', 'l' => 'Steps (scrolls sideways)', 'tk' => 'title', 'max' => 10, 'f' => [['k' => 'image', 't' => 'media', 'l' => 'Photo'], ['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'text', 't' => 'textarea', 'l' => 'Text']], 'd' => ['image' => '', 'title' => '', 'text' => '']]])],
            'articles' => ['label' => 'Articles', 'icon' => 'news', 'fields' => $head],
            'contact' => ['label' => 'Contact / inquiry', 'icon' => 'mail', 'fields' => array_merge($head, [['k' => 'button', 't' => 'text', 'l' => 'Button label']])],
        ];
        return [
            ['k' => 'hero', 't' => 'group', 'l' => 'Hero', 'f' => [
                ['k' => 'eyebrow', 't' => 'text', 'l' => 'Eyebrow'],
                ['k' => 'title', 't' => 'text', 'l' => 'Headline', 'accent' => true],
                ['k' => 'lede', 't' => 'textarea', 'l' => 'Description'],
                ['k' => 'images', 't' => 'list', 'l' => 'Hero images (one is picked at random on every visit)', 'tk' => 'image', 'max' => 8, 'f' => [['k' => 'image', 't' => 'media', 'l' => 'Image']], 'd' => ['image' => ''], 'h' => 'Empty = the three Holomoc photos that ship with the site.'],
                ['k' => 'video_url', 't' => 'url', 'pick' => 'video', 'l' => 'Hero video (MP4 / WebM URL)', 'h' => 'Optional. Plays muted behind the headline.'],
                ['k' => 'cta_primary', 't' => 'group', 'l' => 'Primary button', 'f' => [['k' => 'label', 't' => 'text', 'l' => 'Label'], ['k' => 'href', 't' => 'url', 'l' => 'Link', 'pick' => 'file', 'h' => 'Paste a link, or choose a PDF or other file from the media library.']]],
                ['k' => 'cta_secondary', 't' => 'group', 'l' => 'Secondary button', 'f' => [['k' => 'label', 't' => 'text', 'l' => 'Label'], ['k' => 'href', 't' => 'url', 'l' => 'Link', 'pick' => 'file', 'h' => 'Paste a link, or choose a PDF or other file from the media library.']]],
                ['k' => 'chips', 't' => 'lines', 'l' => 'Small tags under the buttons', 'h' => 'One per line.'],
            ]],
            ['k' => 'blocks', 't' => 'blocks', 'l' => 'Homepage sections', 'on' => 'visible', 'fixed' => true, 'types' => $types, 'common' => []],
        ];
    }

    public static function about(): array
    {
        $txt = fn (string $k, string $l) => ['k' => $k, 't' => 'text', 'l' => $l];
        $area = fn (string $k, string $l) => ['k' => $k, 't' => 'textarea', 'l' => $l];
        $img = fn (string $k, string $l) => ['k' => $k, 't' => 'media', 'l' => $l];

        return [
            $txt('eyebrow', 'Eyebrow'), $txt('title', 'Headline'), $area('lede', 'Intro text'), $img('image', 'Header photo'),
            ['k' => 'facts', 't' => 'list', 'l' => 'Key facts', 'tk' => 'text', 'max' => 4, 'f' => [$txt('title', 'Value'), $txt('text', 'Label')], 'd' => ['title' => '', 'text' => '']],
            $txt('what_title', 'What we are: title'), $area('statement', 'Statement'),
            ['k' => 'story', 't' => 'textarea', 'l' => 'About the company', 'h' => 'Leave an empty line between paragraphs.'],
            $txt('since_from', 'Since (year)'), $txt('since_to', 'Until'),
            $txt('founder', 'Founder name'),
            ['k' => 'categories', 't' => 'list', 'l' => 'Areas of work', 'tk' => 'title', 'max' => 8, 'f' => [['k' => 'icon', 't' => 'icon', 'l' => 'Icon'], $txt('title', 'Title'), $area('text', 'Text')], 'd' => ['icon' => 'grid', 'title' => '', 'text' => '']],
            $txt('journey_title', 'Journey title'),
            ['k' => 'journey', 't' => 'list', 'l' => 'Journey (scrolls sideways)', 'tk' => 'year', 'max' => 12, 'f' => [$txt('year', 'Year'), $img('image', 'Photo'), $txt('title', 'Title'), $area('text', 'Text')], 'd' => ['year' => '', 'image' => '', 'title' => '', 'text' => '']],
            $txt('vm_title', 'Vision and mission label'), $txt('vm_heading', 'Vision and mission heading'), $area('vision', 'Vision'),
            $area('mission', 'Mission'),
            $txt('team_title', 'Team title'), $txt('team_intro', 'Line above the team'),
            ['k' => 'team', 't' => 'list', 'l' => 'Team members', 'tk' => 'name', 'max' => 30, 'f' => [$img('image', 'Photo'), $txt('name', 'Name'), $txt('quote', 'Motto')], 'd' => ['image' => '', 'name' => '', 'quote' => '']],
            $txt('future_title', 'Future initiatives title'),
            ['k' => 'future', 't' => 'list', 'l' => 'Future initiatives (carousel)', 'tk' => 'title', 'max' => 12, 'f' => [$img('image', 'Photo'), $txt('title', 'Title'), $area('text', 'Subtitle')], 'd' => ['image' => '', 'title' => '', 'text' => '']],
        ];
    }

    public static function portfolio(): array
    {
        $txt = fn (string $k, string $l) => ['k' => $k, 't' => 'text', 'l' => $l];

        return [
            $txt('title', 'Page title'),
            ['k' => 'lede', 't' => 'textarea', 'l' => 'Intro text'],
            $txt('cta_title', 'Page closing call out: title'), ['k' => 'cta_text', 't' => 'textarea', 'l' => 'Page closing call out: text'],
            $txt('end_title', 'Homepage "see the rest" card: title'), ['k' => 'end_text', 't' => 'textarea', 'l' => 'Homepage "see the rest" card: text'], $txt('end_button', 'Homepage "see the rest" card: button'),
            ['k' => 'items', 't' => 'list', 'l' => 'Projects (the first three show on the homepage)', 'tk' => 'title', 'max' => 40, 'f' => [
                ['k' => 'image', 't' => 'media', 'l' => 'Photo'], $txt('tag', 'Type of work'), $txt('title', 'Title'), $txt('client', 'Client'),
                ['k' => 'text', 't' => 'textarea', 'l' => 'Description'], ['k' => 'illustration', 't' => 'toggle', 'l' => 'The picture is an illustration, not a photo of this project'],
            ], 'd' => ['image' => '', 'tag' => '', 'title' => '', 'client' => '', 'text' => '', 'illustration' => false]],
        ];
    }

    public static function clients(): array
    {
        $txt = fn (string $k, string $l) => ['k' => $k, 't' => 'text', 'l' => $l];

        return [
            $txt('eyebrow', 'Eyebrow'),
            $txt('title', 'Headline'),
            ['k' => 'lede', 't' => 'textarea', 'l' => 'Intro text'],
            ['k' => 'stats', 't' => 'list', 'l' => 'Key numbers', 'tk' => 'label', 'max' => 6, 'f' => [$txt('value', 'Value'), $txt('suffix', 'Suffix'), $txt('label', 'Label')], 'd' => ['value' => '', 'suffix' => '', 'label' => '']],
            ['k' => 'items', 't' => 'list', 'l' => 'Client logos (also shown on the homepage)', 'tk' => 'name', 'max' => 80, 'f' => [['k' => 'image', 't' => 'media', 'l' => 'Logo', 'h' => 'PNG with a transparent background, square works best.'], $txt('name', 'Name')], 'd' => ['image' => '', 'name' => '']],
            $txt('cta_title', 'Closing call out: title'),
            ['k' => 'cta_text', 't' => 'textarea', 'l' => 'Closing call out: text'],
        ];
    }

    public static function shop(): array
    {
        $txt = fn (string $k, string $l) => ['k' => $k, 't' => 'text', 'l' => $l];

        return [
            $txt('eyebrow', 'Small label above the headline'),
            $txt('title', 'Headline'),
            ['k' => 'lede', 't' => 'textarea', 'l' => 'Intro text'],
            ['k' => 'image', 't' => 'media', 'l' => 'Picture under the intro', 'h' => 'Optional.'],
            ['k' => 'video_url', 't' => 'url', 'l' => 'YouTube video link', 'h' => 'Optional. Paste a YouTube link and it is embedded under the intro.'],
            ['k' => 'cards', 't' => 'list', 'l' => 'Cards (switch one off to hide it)', 'tk' => 'title', 'max' => 24, 'f' => [
                ['k' => 'icon', 't' => 'icon', 'l' => 'Icon'], $txt('title', 'Title'), ['k' => 'text', 't' => 'textarea', 'l' => 'Text'],
                ['k' => 'image', 't' => 'media', 'l' => 'Picture', 'h' => 'Optional. Replaces the icon.'], ['k' => 'visible', 't' => 'toggle', 'l' => 'Shown on the website'],
            ], 'd' => ['icon' => 'grid', 'title' => '', 'text' => '', 'image' => '', 'visible' => true]],
        ];
    }

    public static function pages(): array
    {
        $txt = fn (string $k, string $l) => ['k' => $k, 't' => 'text', 'l' => $l];

        return [
            $txt('products_eyebrow', 'All products page: eyebrow'), $txt('products_title', 'All products page: headline'),
            ['k' => 'products_lede', 't' => 'textarea', 'l' => 'All products page: intro text'],
            $txt('products_cta_title', 'All products and category pages: call out title'), ['k' => 'products_cta_text', 't' => 'textarea', 'l' => 'All products and category pages: call out text'],
            $txt('section_cta_title', 'Section pages: call out title'), ['k' => 'section_cta_text', 't' => 'textarea', 'l' => 'Section pages: call out text', 'h' => 'Write :name where the section name should appear.'],
            $txt('articles_eyebrow', 'Articles page: eyebrow'), $txt('articles_title', 'Articles page: headline'),
            ['k' => 'articles_lede', 't' => 'textarea', 'l' => 'Articles page: intro text'],
        ];
    }

    public static function contact(): array
    {
        return [
            ['k' => 'title', 't' => 'text', 'l' => 'Headline'],
            ['k' => 'lede', 't' => 'textarea', 'l' => 'Intro text'],
            ['k' => 'steps', 't' => 'list', 'l' => 'What happens next', 'tk' => 'title', 'max' => 6, 'f' => [['k' => 'title', 't' => 'text', 'l' => 'Title'], ['k' => 'text', 't' => 'textarea', 'l' => 'Text']], 'd' => ['title' => '', 'text' => '']],
            ['k' => 'success', 't' => 'textarea', 'l' => 'Message after the form is sent'],
        ];
    }

    public static function brand(): array
    {
        return [
            ['k' => 'logo_dark', 't' => 'media', 'l' => 'Logo (for dark theme)', 'h' => 'Light-coloured logo. Empty = built-in Holomoc logo.'],
            ['k' => 'logo_light', 't' => 'media', 'l' => 'Logo (for light theme)', 'h' => 'Dark-coloured logo. Empty = built-in Holomoc logo.'],
            ['k' => 'favicon', 't' => 'media', 'l' => 'Favicon', 'h' => 'Square PNG, at least 64 x 64.'],
            ['k' => 'accent', 't' => 'color', 'l' => 'Brand accent colour', 'h' => 'Buttons, links, highlights. Products and sections can override it.'],
            ['k' => 'font_display', 't' => 'select', 'l' => 'Headline font', 'o' => self::FONTS_DISPLAY],
            ['k' => 'font_body', 't' => 'select', 'l' => 'Body font', 'o' => self::FONTS_BODY],
            ['k' => 'footer', 't' => 'group', 'l' => 'Closing banner and footer', 'f' => [
                ['k' => 'image', 't' => 'media', 'l' => 'Banner photo', 'h' => 'Sits behind the banner and the footer at the bottom of every page. Empty = the Holomoc mezzanine photo.'],
                ['k' => 'cta_eyebrow', 't' => 'text', 'l' => 'Banner small label'],
                ['k' => 'cta_title', 't' => 'text', 'l' => 'Banner title', 'accent' => true, 'h' => 'Pages that have their own call out text (products, categories, portfolio) show that instead.'],
                ['k' => 'cta_text', 't' => 'textarea', 'l' => 'Banner text'],
                ['k' => 'quote_button', 't' => 'text', 'l' => 'Quote button label'],
                ['k' => 'email_button', 't' => 'text', 'l' => 'Email button label'],
                ['k' => 'blurb', 't' => 'textarea', 'l' => 'Footer text'],
                ['k' => 'note', 't' => 'text', 'l' => 'Small print'],
            ]],
            ['k' => 'socials', 't' => 'list', 'l' => 'Social media links', 'tk' => 'name', 'max' => 10, 'f' => [['k' => 'name', 't' => 'text', 'l' => 'Name (e.g. Instagram)'], ['k' => 'url', 't' => 'url', 'l' => 'URL']], 'd' => ['name' => '', 'url' => 'https://']],
            ['k' => 'seo', 't' => 'group', 'l' => 'SEO defaults', 'f' => [['k' => 'title_suffix', 't' => 'text', 'l' => 'Title suffix', 'h' => 'Added after every page title.'], ['k' => 'description', 't' => 'textarea', 'l' => 'Default meta description'], ['k' => 'og_image', 't' => 'media', 'l' => 'Default share image']]],
        ];
    }

    /** Select options for navigation "Points to" fields. */
    public static function navRefs(): array
    {
        $secs = \App\Models\Section::with('categories')->orderBy('order')->get();
        $refs = ['section' => [], 'category' => [], 'product' => [], 'page' => \App\Support\Nav::PAGES];
        foreach ($secs as $s) {
            $refs['section'][$s->slug] = $s->name;
            foreach ($s->categories as $c) $refs['category'][$s->slug . '/' . $c->slug] = $s->name . ' / ' . $c->name;
        }
        foreach (\App\Models\Product::with('category.section')->where('status', 1)->orderBy('name')->get() as $p) {
            if ($p->category?->section) $refs['product'][$p->category->section->slug . '/' . $p->category->slug . '/' . $p->slug] = $p->name;
        }
        return $refs;
    }
}

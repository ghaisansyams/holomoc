<?php

namespace App\Support;

/**
 * What the site shows before anyone edits it in the CMS, in the current language (English by default).
 * Strings go through __() so lang/id.json supplies the Indonesian version. Anything here can be overridden from /admin.
 */
class CmsDefaults
{
    public static function for(string $key): array
    {
        return match ($key) {
            'home' => self::home(),
            'nav' => self::nav(),
            'brand' => self::brand(),
            'contact' => self::contact(),
            'about' => self::about(),
            'portfolio' => self::portfolio(),
            'clients' => self::clients(),
            'pages' => self::pages(),
            'games', 'equipments', 'digital-products' => self::shop($key),
            default => [],
        };
    }

    public static function home(): array
    {
        $c = config('holomoc');
        $tx = fn (array $rows, array $keys) => array_map(function ($r) use ($keys) {
            foreach ($keys as $k) {
                if (isset($r[$k])) $r[$k] = __($r[$k]);
            }
            return $r;
        }, $rows);

        return [
            'hero' => [
                'eyebrow' => '',
                'title' => __('Immersive {AI} Integrator'),
                'lede' => __('Integrating AI into everyday experiences to solve real-world challenges and create smarter, more autonomous, and efficient solutions.'),
                'images' => [],
                'video_url' => '',
                'cta_primary' => ['label' => __('Explore the catalog'), 'href' => '#catalog'],
                'cta_secondary' => ['label' => __('Download brochure'), 'href' => '/brochure/HOLOMOC_BROCHURE.pdf'],
                'chips' => [],
            ],
            'blocks' => [
                ['type' => 'pillars', 'visible' => false, 'eyebrow' => '', 'title' => '', 'text' => '', 'items' => array_map(fn ($p) => ['title' => __($p['title']), 'text' => __($p['text']), 'icon' => $p['icon'], 'href' => '/' . $p['href']], $c['pillars'])],
                ['type' => 'whatwedo', 'visible' => true, 'eyebrow' => __('What we do'), 'title' => __('From idea to installation. And everything behind it.'), 'text' => '', 'button' => __('Our services')],
                ['type' => 'finder', 'visible' => true, 'eyebrow' => __('What We Offer'), 'title' => __('Tell us the goal. We will shortlist the fit.'), 'text' => ''],
                ['type' => 'integration', 'visible' => true, 'eyebrow' => __('Our approach'), 'title' => __('How we bring technologies together.'), 'text' => '',
                    'top' => [['icon' => 'chat', 'title' => __('AI')], ['icon' => 'cube', 'title' => __('Creative Technology')], ['icon' => 'film', 'title' => __('Multimedia')]],
                    'result' => __('Integration'),
                    'bottom' => [['icon' => 'layers', 'title' => __('Software')], ['icon' => 'cpu', 'title' => __('Hardware')], ['icon' => 'sliders', 'title' => __('Engineering')]]],
                ['type' => 'portfolio', 'visible' => true, 'title' => __('What we have delivered'), 'text' => __('Selected works, from planetarium domes to airport wayfinding.')],
                ['type' => 'stats', 'visible' => true, 'eyebrow' => __('Industry we worked'), 'title' => __('Where we create impact'), 'text' => '', 'items' => $tx($c['stats'], ['label', 'suffix'])],
                ['type' => 'impact', 'visible' => true, 'eyebrow' => '', 'title' => '', 'text' => '', 'items' => [
                    ['icon' => 'building', 'title' => __('Government'), 'text' => __('Public venues, institutions and infrastructure.'), 'image' => '/revamp/portfolio/planetarium-dome.jpg',
                     'detail' => __('Immersive media for public venues and infrastructure. We built a projection dome and its content for Planetarium Jakarta, and flight information and wayfinding screens for Angkasa Pura II.')],
                    ['icon' => 'tag', 'title' => __('UMKM'), 'text' => __('Small and medium businesses, from a booth to a shop.'), 'image' => '/revamp/portfolio/brand-activation.jpg',
                     'detail' => __('Immersive media that fits a booth, a shop or a small event: 3D product models and configurators, interactive kiosks and custom made activation games that give visitors a reason to stop and play.')],
                    ['icon' => 'users', 'title' => __('Corporate'), 'text' => __('Brands, launches, showrooms and customer experience.'), 'image' => '/revamp/portfolio/car-projection.jpg',
                     'detail' => __('Launch events, showrooms and customer experience rooms for brands such as Mercedes Benz, KIA, IBM and Nestle, from projection mapping on cars and stages to AI agents that answer customers.')],
                ]],
                ['type' => 'services', 'visible' => false, 'eyebrow' => __('What we do'), 'title' => __('One integrator for the whole experience.'), 'text' => \Illuminate\Support\Str::limit(__($c['about']), 235), 'items' => $tx($c['services'], ['title', 'text'])],
                ['type' => 'projects', 'visible' => false, 'eyebrow' => __('Featured projects'), 'title' => __('Other works from the studio.'), 'text' => '', 'products' => []],
                ['type' => 'clients', 'visible' => true, 'eyebrow' => __('Our clients'), 'title' => __('Trusted by brands and institutions.'), 'text' => ''],
                ['type' => 'process', 'visible' => true, 'eyebrow' => __('How we work'), 'title' => __('From concept to implementation.'), 'text' => '', 'items' => $tx($c['process'], ['title', 'text'])],
                ['type' => 'articles', 'visible' => false, 'eyebrow' => __('Articles'), 'title' => __('Notes from the studio.'), 'text' => ''],
                ['type' => 'contact', 'visible' => true, 'eyebrow' => __('Get in touch'), 'title' => __('Have a venue or a brief in mind?'), 'text' => __('Tell us about the space, the audience and the date. We will come back with a concept and a rough budget.'), 'button' => __('Request a quote')],
            ],
        ];
    }

    public static function nav(): array
    {
        return ['items' => [
            ['type' => 'home', 'label' => __('Home'), 'icon' => 'home', 'visible' => true, 'children' => []],
            ['type' => 'heading', 'label' => __('Catalog'), 'visible' => true, 'children' => []],
            ...array_map(fn ($s) => ['type' => 'section', 'ref' => $s, 'label' => '', 'icon' => Icon::forSection($s), 'visible' => !in_array($s, ['interactive-media', 'other-works'], true), 'children_auto' => true, 'children' => []],
                ['ai-solutions', 'projection-mapping', 'display-content', 'interactive-media', 'other-works']),
            // sections added later appear here by themselves
            ['type' => 'sections', 'label' => '', 'visible' => true, 'children' => []],
            ['type' => 'heading', 'label' => __('Company'), 'visible' => true, 'children' => []],
            ['type' => 'page', 'ref' => 'about', 'label' => __('About Us'), 'icon' => 'users', 'visible' => true, 'children' => []],
            ['type' => 'page', 'ref' => 'articles', 'label' => __('Articles'), 'icon' => 'news', 'visible' => true, 'children' => []],
            ['type' => 'page', 'ref' => 'digital-products', 'label' => __('Digital Products'), 'icon' => 'cube', 'visible' => true, 'children' => []],
            ['type' => 'page', 'ref' => 'equipments', 'label' => __('Equipment'), 'icon' => 'monitor', 'visible' => true, 'children' => []],
            ['type' => 'page', 'ref' => 'games', 'label' => __('Games'), 'icon' => 'gamepad', 'visible' => true, 'children' => []],
            ['type' => 'page', 'ref' => 'login', 'label' => __('Login'), 'icon' => 'login', 'visible' => true, 'children' => []],
        ]];
    }

    /**
     * About Us page: About Us, What we are, Our Journey, Vision & Mission, Our Team, Our Future Initiatives.
     * Company text comes from the brochure. Journey years 2011 to 2023, vision, mission, team and future initiatives are samples.
     */
    public static function about(): array
    {
        $year = (int) config('holomoc.founded');
        $cat = fn (string $icon, string $title, string $text) => ['icon' => $icon, 'title' => __($title), 'text' => __($text)];
        $stop = fn (int $y, string $title, string $text) => ['year' => (string) $y, 'image' => "/revamp/journey/{$y}.jpg", 'title' => $title, 'text' => $text];

        return [
            'eyebrow' => __('About Us'),
            'title' => __('Technology Integrator since :year.', ['year' => $year]),
            'lede' => __('We turn physical spaces into immersive living environments, from the first concept to the working system.'),
            'image' => '/revamp/hero/hero-showroom.jpg',
            'facts' => [
                ['title' => (string) $year, 'text' => __('Founded')],
                ['title' => 'Jakarta', 'text' => __('Our studio')],
                ['title' => '6', 'text' => __('Areas of work')],
            ],
            'what_title' => __('What we are'),
            'statement' => __('Holomoc is an immersive technology integrator. We design immersive media experiences that turn physical spaces into living environments.'),
            'story' => __('Our work blends technology, creativity and human interaction: projection mapping, interactive systems, holographic displays and spatial media that capture attention and communicate meaning.')
                . "\n\n" . __('From concept and creative development to system design, implementation and revitalization, we deliver end to end solutions tailored to brands, institutions and public spaces.'),
            'since_from' => (string) $year,
            'since_to' => __('Until now'),
            'founder' => 'Chandra Kirana',
            'categories' => [
                $cat('gamepad', 'Event & Activation', 'Interactive, game based experiences that drive engagement, participation and brand recall.'),
                $cat('touch', 'Interactive Display', 'Digital display solutions for clear communication, intuitive guidance and engaging spaces.'),
                $cat('projector', 'Projection', 'Immersive large scale projections that captivate audiences and enhance storytelling.'),
                $cat('cube', '3D & Hologram', '3D and holographic experiences that bring digital content to life in physical space.'),
                $cat('headset', 'Virtual Reality Solutions', 'Immersive digital experiences with interaction in virtual and augmented environments.'),
                $cat('chat', 'AI Solutions', 'Conversational AI systems that enhance interaction, personalization and automation.'),
            ],
            'journey_title' => __('Our Journey'),
            'journey' => [
                $stop($year, __('Holomoc begins'), __('Holomoc is founded by Chandra Kirana as a creative technology company.')),
                $stop($year + 4, __('Next chapter'), __('Milestones for this period will be added soon.')),
                $stop($year + 8, __('Next chapter'), __('Milestones for this period will be added soon.')),
                $stop($year + 12, __('Next chapter'), __('Milestones for this period will be added soon.')),
                $stop($year + 16, __('Next chapter'), __('Milestones for this period will be added soon.')),
                $stop($year + 20, __('A new vision and Hololabs'), __('Next year: a new vision for Holomoc, together with Hololabs.')),
            ],
            'vm_title' => __('Vision & Mission'),
            'vm_heading' => __('Where we are headed.'),
            'vision' => __('To be the technology integrator people think of first when a space needs to come alive.'),
            'mission' => __('Listen to the space and the audience. Design experiences that are useful and memorable. Build them to last.'),
            'team_title' => __('Our Team'),
            'team_intro' => __('We are proud of the people behind Holomoc.'),
            'team' => array_map(fn ($n) => ['image' => '', 'name' => $n, 'quote' => __('Write a short motto here.')], ['Chandra Kirana', 'Azem', 'Aldefa Athallah', 'Nizam Malvino', 'Nadya', 'Pak Boy']),
            'future_title' => __('Our Future Initiatives'),
            'future' => [
                ['image' => '/revamp/future/1.jpg', 'title' => __('AI agents for daily work'), 'text' => __('Assistants that take over repetitive service, marketing, finance and administration tasks.')],
                ['image' => '/revamp/future/2.jpg', 'title' => __('Immersive rooms'), 'text' => __('Projection and sound that let visitors walk inside a story.')],
                ['image' => '/revamp/future/3.jpg', 'title' => __('Interactive play'), 'text' => __('Games driven by movement, for events, schools and public spaces.')],
                ['image' => '/revamp/future/4.jpg', 'title' => __('Smart spaces'), 'text' => __('Lights, screens and devices connected and controlled together.')],
                ['image' => '/revamp/future/5.jpg', 'title' => __('3D and holographic display'), 'text' => __('Products and ideas shown in depth without needing the physical object.')],
                ['image' => '/revamp/future/6.jpg', 'title' => __('Sports simulation'), 'text' => __('Golf, racing and padel experiences that fit indoors.')],
            ],
        ];
    }

    /**
     * Portfolio: the "Our Best Works" list of the Holomoc brochure. The first three are shown on the homepage.
     * Only the planetarium photo is of the project itself; the other pictures are brochure illustrations and say so.
     */
    /** Our Clients page: headline, numbers, the logo wall (also shown on the homepage) and the closing call out. */
    public static function clients(): array
    {
        $c = config('holomoc');

        return [
            'eyebrow' => __('Our clients'),
            'title' => __('Brands and institutions we build for.'),
            'lede' => __('From national museums to banks and automotive brands, Holomoc has delivered immersive installations, displays and interactive experiences since :year.', ['year' => $c['founded']]),
            'stats' => array_map(fn ($r) => ['value' => $r['value'], 'suffix' => __($r['suffix']), 'label' => __($r['label'])], $c['stats']),
            'items' => array_map(fn ($l) => ['image' => '/revamp/clients/' . $l[0] . '.png', 'name' => $l[1]], $c['clients']),
            'cta_title' => __('Join the list.'),
            'cta_text' => __('Tell us what you want people to feel when they walk in. We will take it from there.'),
        ];
    }

    /** Headlines of the All products and Articles pages, plus the call out under All products. */
    /** Games, Equipment and Digital Products pages: heading, optional picture and video, and one card per kind of item. */
    public static function shop(string $key): array
    {
        $card = fn (string $icon, string $title, string $text) => ['icon' => $icon, 'title' => __($title), 'text' => __($text), 'image' => '', 'visible' => true];
        $pages = [
            'games' => [__('Games'), __('Game content for interactive projection.'),
                __('A range of game formats to fill interactive floors, walls and tables, ready made or designed around your brand.'), [
                    $card('projector', 'Floor games', 'Players step, jump and kick on projected scenes that react under their feet.'),
                    $card('touch', 'Wall games', 'Touch or throw at a projected wall to hit targets and score points.'),
                    $card('monitor', 'Table games', 'Projected tabletop play that reacts to hands and objects.'),
                    $card('film', 'Drawing and colouring games', 'Visitors draw or colour, then watch their work come alive on the projection.'),
                    $card('wifi', 'Motion and sport games', 'Body movement controls the game, for active play and friendly competition.'),
                    $card('gamepad', 'Custom activation games', 'Game play, visuals and rewards designed for your brand and event.'),
                ]],
            'equipments' => [__('Equipment'), __('Hardware we supply.'),
                __('Projectors, sensors, screens and the other devices that make an installation work.'), [
                    $card('projector', 'Projectors', 'For walls, floors, domes and objects, chosen for the throw distance and the light in the room.'),
                    $card('wifi', 'Sensors and cameras', 'Motion, touch and depth sensing for interactive surfaces and games.'),
                    $card('monitor', 'Screens and TVs', 'Display panels, touch screens and LED surfaces for content and information.'),
                    $card('cpu', 'Computers and media servers', 'The machines that run the content, the games and the control software.'),
                    $card('touch', 'Kiosks and stands', 'Touch kiosks, podiums and display stands for self service.'),
                    $card('sliders', 'Control and accessories', 'Audio, cabling, mounting and control equipment to complete the set.'),
                ]],
            'digital-products' => [__('Digital Products'), __('3D assets and digital content.'),
                __('Ready and custom made 3D material for visualisation, games and immersive installations.'), [
                    $card('cube', '3D models', 'Objects, characters and environments for real time use or rendering.'),
                    $card('film', 'Animation and motion graphics', 'Moving content for screens, projection and presentations.'),
                    $card('sliders', '3D configurators', 'Interactive viewers that let people change colour, material and parts.'),
                ]],
        ];
        [$eyebrow, $title, $lede, $cards] = $pages[$key];

        return ['eyebrow' => $eyebrow, 'title' => $title, 'lede' => $lede, 'image' => '', 'video_url' => '', 'cards' => $cards];
    }

    public static function pages(): array
    {
        return [
            'products_eyebrow' => __('Catalog'),
            'products_title' => __('All products'),
            'products_lede' => __('Every solution from every category, in one place. Filter by section or search by name.'),
            'products_cta_title' => __('Need something that is not on the shelf?'),
            'products_cta_text' => __('Every installation here started as a custom brief. Share yours and we will scope it.'),
            'section_cta_title' => __('Not sure which one fits?'),
            'section_cta_text' => __('Describe the venue and the goal. We will recommend a combination from :name and beyond.'),
            'articles_eyebrow' => __('Articles'),
            'articles_title' => __('Notes from the studio.'),
            'articles_lede' => __('Stories, explainers and behind the scenes looks at immersive media, AI and interactive experiences.'),
        ];
    }

    public static function portfolio(): array
    {
        $work = fn (string $tag, string $title, string $client, string $text, string $image, bool $illustration = true) => [
            'tag' => __($tag), 'title' => __($title), 'client' => $client, 'text' => __($text),
            'image' => '/revamp/portfolio/' . $image, 'illustration' => $illustration,
        ];

        return [
            'title' => __('Portfolio'),
            'lede' => __('Selected works from Holomoc, from planetarium domes to airport wayfinding.'),
            'cta_title' => __('Have a venue or a brief in mind?'),
            'cta_text' => __('Tell us about the space, the audience and the date. We will come back with a concept and a rough budget.'),
            'end_title' => __('Want to see the rest?'),
            'end_text' => __('Every project Holomoc has to show, in one place.'),
            'end_button' => __('View all projects'),
            'items' => [
                $work('Projection Mapping', 'Planetarium Dome Projection & Content', 'Planetarium Jakarta', 'Dome projection and the content shown on it, for Planetarium Jakarta.', 'planetarium-dome.jpg', false),
                $work('Wayfinding', 'Airport FIDS & Wayfinding', 'Angkasa Pura II', 'Flight information displays and wayfinding at Soekarno Hatta International Airport.', 'wayfinding.jpg'),
                $work('Interactive', 'Customer Experience Interactive Room', 'Nestle', 'An interactive room built around the customer experience.', 'interactive-room.jpg'),
                $work('Projection Mapping', 'Virtual DJ Gear & Car Projection Mapping', 'Mercedes Benz', 'Virtual DJ gear and projection mapping on a car.', 'car-projection.jpg'),
                $work('Projection Mapping', 'All New Kia Picanto Car Projection Mapping', 'KIA', 'Projection mapping on the all new Kia Picanto.', 'car-wall.jpg'),
                $work('Stage Mapping', 'Stage Mapping at IBM Launch Event', 'IBM', 'Mapped visuals on stage for an IBM launch event.', 'stage-mapping.jpg'),
                $work('Brand Activation', 'Animation & Projection Mapping for Brand Activation', 'Aqua', 'Animation and projection mapping for a brand activation.', 'brand-activation.jpg'),
                $work('Exhibition', 'Interactive Exhibition Installation', 'Tropenmuseum Netherlands', 'An interactive installation for a museum exhibition.', 'exhibition.jpg'),
                $work('Simulator', 'Driving Simulator at GIIAS', 'Daihatsu & Honda', 'A driving simulator experience for visitors of the GIIAS motor show.', 'driving-simulator.jpg'),
            ],
        ];
    }

    public static function contact(): array
    {
        return [
            'title' => __('Let’s plan your next experience.'),
            'lede' => __('Share the space, the audience and the date. We will get back to you with next steps.'),
            'steps' => [
                ['title' => __('We read your brief'), 'text' => __('Tell us what you have in mind.')],
                ['title' => __('We get in touch'), 'text' => __('To align on goals, venue and timeline.')],
                ['title' => __('Concept and quote'), 'text' => __('Scope and a budget range for your project.')],
            ],
            'success' => __('Thank you. Your details were saved and we will get back to you. Want a faster answer? Continue on WhatsApp.'),
        ];
    }

    public static function brand(): array
    {
        return [
            'logo_dark' => '', 'logo_light' => '', 'favicon' => '',
            'accent' => '#2563eb',
            'font_display' => 'DM Sans', 'font_body' => 'DM Sans',
            'footer' => [
                'blurb' => __(':tagline. Immersive media, interactive experiences and digital visualization since :year.', ['tagline' => __(config('holomoc.tagline')), 'year' => config('holomoc.founded')]),
                'note' => '',
                'image' => '',
                'cta_eyebrow' => __('Get in touch'),
                'cta_title' => __('Tell us about {your space}'),
                'cta_text' => __('Share the venue, the audience and the date. We reply with a concept and a rough budget.'),
                'quote_button' => __('Request a quote'),
                'email_button' => __('Email us'),
            ],
            'socials' => [
                ['name' => 'Instagram', 'url' => 'https://www.instagram.com/holomoc/'],
                ['name' => 'YouTube', 'url' => 'https://www.youtube.com/@holomoc'],
                ['name' => 'TikTok', 'url' => 'https://www.tiktok.com/@hmc.id'],
                ['name' => 'LinkedIn', 'url' => 'https://www.linkedin.com/company/holomoc-indonesia/'],
            ],
            'seo' => ['title_suffix' => 'Holomoc', 'description' => __(config('holomoc.lede')), 'og_image' => ''],
        ];
    }
}

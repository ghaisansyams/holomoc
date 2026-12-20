<?php

namespace App\Support;

use Illuminate\Support\Collection;

/** Page copy for the Games, Equipment and Digital Products lists. */
class Shop
{
    public static function games(Collection $items): array
    {
        return [
            'items' => $items, 'icon' => 'gamepad', 'title' => __('Games'), 'eyebrow' => __('Games'),
            'heading' => __('Game content for interactive projection.'),
            'lede' => __('A range of game formats to fill interactive floors, walls and tables, ready made or designed around your brand.'),
            'kinds' => [
                ['projector', 'Floor games', 'Players step, jump and kick on projected scenes that react under their feet.'],
                ['touch', 'Wall games', 'Touch or throw at a projected wall to hit targets and score points.'],
                ['monitor', 'Table games', 'Projected tabletop play that reacts to hands and objects.'],
                ['film', 'Drawing and colouring games', 'Visitors draw or colour, then watch their work come alive on the projection.'],
                ['wifi', 'Motion and sport games', 'Body movement controls the game, for active play and friendly competition.'],
                ['gamepad', 'Custom activation games', 'Game play, visuals and rewards designed for your brand and event.'],
            ],
        ];
    }

    public static function equipment(Collection $items): array
    {
        return [
            'items' => $items, 'icon' => 'monitor', 'title' => __('Equipment'), 'eyebrow' => __('Equipment'),
            'heading' => __('Hardware we supply.'),
            'lede' => __('Projectors, sensors, screens and the other devices that make an installation work.'),
            'kinds' => [
                ['projector', 'Projectors', 'For walls, floors, domes and objects, chosen for the throw distance and the light in the room.'],
                ['wifi', 'Sensors and cameras', 'Motion, touch and depth sensing for interactive surfaces and games.'],
                ['monitor', 'Screens and TVs', 'Display panels, touch screens and LED surfaces for content and information.'],
                ['cpu', 'Computers and media servers', 'The machines that run the content, the games and the control software.'],
                ['touch', 'Kiosks and stands', 'Touch kiosks, podiums and display stands for self service.'],
                ['sliders', 'Control and accessories', 'Audio, cabling, mounting and control equipment to complete the set.'],
            ],
        ];
    }

    public static function digital(Collection $items): array
    {
        return [
            'items' => $items, 'icon' => 'cube', 'title' => __('Digital Products'), 'eyebrow' => __('Digital Products'),
            'heading' => __('3D assets and digital content.'),
            'lede' => __('Ready and custom made 3D material for visualisation, games and immersive installations.'),
            'kinds' => [
                ['cube', '3D models', 'Objects, characters and environments for real time use or rendering.'],
                ['film', 'Animation and motion graphics', 'Moving content for screens, projection and presentations.'],
                ['sliders', '3D configurators', 'Interactive viewers that let people change colour, material and parts.'],
            ],
        ];
    }
}

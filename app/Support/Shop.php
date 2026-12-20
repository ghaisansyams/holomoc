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
            'heading' => __('Games for events and spaces.'),
            'lede' => __('Interactive games for activations, family areas and public spaces, on screens, walls and floors.'),
            // Stand ins with open licences. Remove once Holomoc's own games are entered in the admin.
            'demos' => [
                ['name' => 'HexGL', 'image' => 'hexgl.jpg', 'text' => 'Race a futuristic ship around a 3D track. Best on a computer.', 'author' => 'BKcore', 'license' => 'MIT', 'source' => 'https://github.com/BKcore/HexGL', 'url' => 'https://hexgl.bkcore.com/play/'],
                ['name' => 'Astray', 'image' => 'astray.jpg', 'text' => 'Roll a ball through a 3D maze with the arrow keys.', 'author' => 'Rye Terrell', 'license' => 'Unlicense', 'source' => 'https://github.com/wwwtyro/Astray', 'url' => 'https://wwwtyro.github.io/Astray/'],
                ['name' => 'Tower Game', 'image' => 'tower.jpg', 'text' => 'Stack the floors as high as you can.', 'author' => 'iamkun', 'license' => 'MIT', 'source' => 'https://github.com/iamkun/tower_game', 'url' => 'https://iamkun.github.io/tower_game/'],
            ],
            'kinds' => [],
        ];
    }

    public static function equipment(Collection $items): array
    {
        return [
            'items' => $items, 'icon' => 'monitor', 'title' => __('Equipment'), 'eyebrow' => __('Equipment'),
            'heading' => __('Hardware we supply.'),
            'lede' => __('Projectors, sensors, screens and the other devices that make an installation work.'),
            'demos' => [],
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
            'demos' => [],
            'kinds' => [
                ['cube', '3D models', 'Objects, characters and environments for real time use or rendering.'],
                ['film', 'Animation and motion graphics', 'Moving content for screens, projection and presentations.'],
                ['sliders', '3D configurators', 'Interactive viewers that let people change colour, material and parts.'],
            ],
        ];
    }
}

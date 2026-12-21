<?php

namespace App\Support;

use Illuminate\Support\Collection;

/** Data for the Games, Equipment and Digital Products pages. Every text comes from the CMS document of that page. */
class Shop
{
    private const ICONS = ['games' => 'gamepad', 'equipments' => 'monitor', 'digital-products' => 'cube'];

    public static function games(Collection $items): array
    {
        return self::page('games', $items);
    }

    public static function equipment(Collection $items): array
    {
        return self::page('equipments', $items);
    }

    public static function digital(Collection $items): array
    {
        return self::page('digital-products', $items);
    }

    private static function page(string $key, Collection $items): array
    {
        $d = Cms::doc($key);

        return [
            'items' => $items, 'icon' => self::ICONS[$key], 'title' => $d['eyebrow'], 'eyebrow' => $d['eyebrow'],
            'heading' => $d['title'], 'lede' => $d['lede'],
            'image' => !empty($d['image']) ? Cms::img($d['image']) : null,
            'video' => Cms::video($d['video_url'] ?? ''),
            'cards' => array_values(array_filter($d['cards'] ?? [], fn ($c) => ($c['visible'] ?? true) && trim($c['title'] ?? '') !== '')),
        ];
    }
}

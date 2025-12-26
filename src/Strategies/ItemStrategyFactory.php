<?php

namespace GildedRose\Strategies;

use GildedRose\Item;
use GildedRose\Strategies\AgedBrieItem;
use GildedRose\Strategies\BackStagePassesItem;
use GildedRose\Strategies\ConjuredItem;
use GildedRose\Strategies\DefaultItem;
use GildedRose\Strategies\SulfurasItem;

class ItemStrategyFactory
{
    public static function create(Item $item)
    {
        return match (true) {
            str_contains($item->name, 'Aged Brie') =>
            new AgedBrieItem($item),

            str_contains($item->name, 'Sulfuras') =>
            new SulfurasItem($item),

            str_contains($item->name, 'Backstage passes') =>
            new BackStagePassesItem($item),

            str_contains($item->name, 'Conjured') =>
            new ConjuredItem($item),

            default =>
            new DefaultItem($item),
        };
    }
}

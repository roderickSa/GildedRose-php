<?php

namespace GildedRose\Strategies;

use GildedRose\Interfaces\GildedRoseUpdateStrategy;
use GildedRose\Item;

class SulfurasItem implements GildedRoseUpdateStrategy
{
    public function __construct(private Item $item) {}

    public function updateQuality(): void {}
}

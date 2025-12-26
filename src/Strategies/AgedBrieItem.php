<?php

namespace GildedRose\Strategies;

use GildedRose\Interfaces\GildedRoseUpdateStrategy;
use GildedRose\Item;

class AgedBrieItem implements GildedRoseUpdateStrategy
{
    public function __construct(private Item $item) {}

    public function updateQuality(): void
    {
        $this->item->sellIn--;

        if ($this->item->quality < 50) {
            $this->item->quality++;
        }
    }
}

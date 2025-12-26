<?php

namespace GildedRose\Strategies;

use GildedRose\Interfaces\GildedRoseUpdateStrategy;
use GildedRose\Item;

class ConjuredItem implements GildedRoseUpdateStrategy
{
    public function __construct(private Item $item) {}

    public function updateQuality(): void
    {
        $this->item->sellIn--;

        if ($this->item->quality <= 1) {
            $this->item->quality = 0;
            return;
        }

        $this->item->quality -= 2;

        if ($this->item->sellIn < 0) {
            if ($this->item->quality > 1) {
                $this->item->quality - 2;
            }
        }
    }
}

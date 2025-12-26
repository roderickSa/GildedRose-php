<?php

namespace GildedRose\Strategies;

use GildedRose\Interfaces\GildedRoseUpdateStrategy;
use GildedRose\Item;

class DefaultItem implements GildedRoseUpdateStrategy
{
    public function __construct(private Item $item) {}

    public function updateQuality(): void
    {
        $this->item->sellIn--;

        if ($this->item->quality > 0) {
            $this->item->quality--;
        }

        if ($this->item->sellIn < 0) {
            if ($this->item->quality > 0) {
                $this->item->quality--;
            }
        }
    }
}

<?php

namespace GildedRose\Strategies;

use GildedRose\Interfaces\GildedRoseUpdateStrategy;
use GildedRose\Item;

class BackStagePassesItem implements GildedRoseUpdateStrategy
{
    public function __construct(private Item $item) {}

    public function updateQuality(): void
    {
        $this->item->sellIn--;

        if ($this->item->quality < 50) {
            $this->item->quality++;

            if ($this->item->sellIn < 11 && $this->item->quality < 49) {
                $this->item->quality++;
            }

            if ($this->item->sellIn < 6 && $this->item->quality < 49) {
                $this->item->quality++;
            }
        }

        if ($this->item->sellIn < 0) {
            $this->item->quality = 0;
        }
    }
}

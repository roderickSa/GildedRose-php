<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\Strategies\ItemStrategyFactory;

class GildedRose
{
    private array $strategyItems = [];

    public function __construct(
        private array $items
    ) {
        foreach ($this->items as $item) {
            $this->strategyItems[] = ItemStrategyFactory::create($item);
        }
    }

    public function updateQuality(): void
    {
        foreach ($this->strategyItems as $item) {
            $item->updateQuality();
        }
    }
}

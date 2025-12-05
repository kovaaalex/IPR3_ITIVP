<?php

namespace App;

class Cart
{
    private array $items = [];
    public function addItem(int $productId, int $quantity): void
    {
        if ($productId <= 0) {
            throw new \InvalidArgumentException("ID товара должен быть положительным числом");
        }

        if ($quantity <= 0) {
            throw new \InvalidArgumentException("Количество должно быть положительным числом");
        }

        if (isset($this->items[$productId])) {
            $this->items[$productId] += $quantity;
        } else {
            $this->items[$productId] = $quantity;
        }
    }

    public function removeItem(int $productId): void
    {
        if ($productId <= 0) {
            throw new \InvalidArgumentException("ID товара должен быть положительным числом");
        }

        if (!isset($this->items[$productId])) {
            throw new \InvalidArgumentException("Товар с ID $productId не найден в корзине");
        }

        unset($this->items[$productId]);
    }

    public function getTotalPrice(array $priceCatalog): float
    {
        if (empty($this->items)) {
            return 0.0;
        }

        $total = 0.0;

        foreach ($this->items as $productId => $quantity) {
            if (!isset($priceCatalog[$productId])) {
                throw new \InvalidArgumentException("Цена для товара с ID $productId не найдена");
            }

            $price = $priceCatalog[$productId];
            
            if (!is_numeric($price) || $price < 0) {
                throw new \InvalidArgumentException("Некорректная цена для товара с ID $productId");
            }

            $total += $price * $quantity;
        }

        return $total;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function clear(): void
    {
        $this->items = [];
    }

    public function isEmpty(): bool
    {
        return empty($this->items);
    }
}
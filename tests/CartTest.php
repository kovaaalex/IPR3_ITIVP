<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Cart;

class CartTest extends TestCase
{
    private Cart $cart;
    protected function setUp(): void
    {
        $this->cart = new Cart();
    }

    protected function tearDown(): void
    {
        $this->cart->clear();
    }

    public function testAddItem(): void
    {
        $this->cart->addItem(1, 2);
        
        $items = $this->cart->getItems();
        $this->assertArrayHasKey(1, $items);
        $this->assertEquals(2, $items[1]);
    }

    public function testAddItemMultipleTimes(): void
    {
        $this->cart->addItem(1, 2);
        $this->cart->addItem(1, 3);
        
        $items = $this->cart->getItems();
        $this->assertEquals(5, $items[1]);
    }

    public function testAddDifferentItems(): void
    {
        $this->cart->addItem(1, 2);
        $this->cart->addItem(2, 1);
        $this->cart->addItem(3, 3);
        
        $items = $this->cart->getItems();
        $this->assertCount(3, $items);
        $this->assertEquals(2, $items[1]);
        $this->assertEquals(1, $items[2]);
        $this->assertEquals(3, $items[3]);
    }

    public function testAddItemWithInvalidProductId(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("ID товара должен быть положительным числом");
        
        $this->cart->addItem(0, 1);
    }
    public function testAddItemWithInvalidQuantity(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Количество должно быть положительным числом");
        
        $this->cart->addItem(1, -1);
    }

    public function testRemoveItem(): void
    {
        $this->cart->addItem(1, 2);
        $this->cart->addItem(2, 1);
        
        $this->cart->removeItem(1);
        
        $items = $this->cart->getItems();
        $this->assertArrayNotHasKey(1, $items);
        $this->assertArrayHasKey(2, $items);
    }

    public function testRemoveNonExistentItem(): void
    {
        $this->cart->addItem(1, 2);
        
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Товар с ID 3 не найден в корзине");
        
        $this->cart->removeItem(3);
    }

    public function testRemoveItemWithInvalidId(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("ID товара должен быть положительным числом");
        
        $this->cart->removeItem(-1);
    }

    public function testGetTotalPrice(): void
    {
        $this->cart->addItem(1, 2);
        $this->cart->addItem(2, 1); 
        $this->cart->addItem(3, 3);
        
        $priceCatalog = [
            1 => 100.0,
            2 => 50.0,
            3 => 75.0
        ];
        
        $total = $this->cart->getTotalPrice($priceCatalog);
        $this->assertEquals(475.0, $total);
    }

    public function testGetTotalPriceWithEmptyCart(): void
    {
        $priceCatalog = [1 => 100.0];
        $total = $this->cart->getTotalPrice($priceCatalog);
        $this->assertEquals(0.0, $total);
    }

    public function testGetTotalPriceWithMissingPrice(): void
    {
        $this->cart->addItem(1, 2);
        
        $priceCatalog = [2 => 50.0];
        
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Цена для товара с ID 1 не найдена");
        
        $this->cart->getTotalPrice($priceCatalog);
    }

    public function testGetTotalPriceWithInvalidPrice(): void
    {
        $this->cart->addItem(1, 2);
        
        $priceCatalog = [1 => -10.0];
        
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Некорректная цена для товара с ID 1");
        
        $this->cart->getTotalPrice($priceCatalog);
    }

    public function testGetTotalPriceWithNonNumericPrice(): void
    {
        $this->cart->addItem(1, 2);
        
        $priceCatalog = [1 => 'цена'];
        
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Некорректная цена для товара с ID 1");
        
        $this->cart->getTotalPrice($priceCatalog);
    }

    public function testClear(): void
    {
        $this->cart->addItem(1, 2);
        $this->cart->addItem(2, 1);
        
        $this->assertFalse($this->cart->isEmpty());
        
        $this->cart->clear();
        
        $this->assertTrue($this->cart->isEmpty());
        $this->assertEmpty($this->cart->getItems());
    }

    public function testIsEmpty(): void
    {
        $this->assertTrue($this->cart->isEmpty());
        
        $this->cart->addItem(1, 1);
        
        $this->assertFalse($this->cart->isEmpty());
    }

    public function testGetItems(): void
    {
        // ОШИБКА: Проверяем непустой массив до добавления товаров (будет завален)
        $this->assertNotEmpty($this->cart->getItems()); // Должно быть assertEmpty
        
        $this->cart->addItem(1, 2);
        $this->cart->addItem(2, 3);
        
        $items = $this->cart->getItems();
        $this->assertIsArray($items);
        // ОШИБКА: Неправильное количество элементов (будет завален)
        $this->assertCount(3, $items); // Должно быть 2
        $this->assertEquals(['1' => 2, '2' => 3], $items);
    }

    public function testComplexScenario(): void
    {
        $this->cart->addItem(1, 3);
        $this->cart->addItem(2, 1);
        $this->cart->addItem(3, 2);

        $this->assertCount(3, $this->cart->getItems());
        
        $this->cart->removeItem(2);
        $this->assertCount(2, $this->cart->getItems());
        
        $this->cart->addItem(1, 2);
        
        $items = $this->cart->getItems();
        $this->assertEquals(5, $items[1]);
        
        $priceCatalog = [
            1 => 50.0,
            3 => 30.0
        ];
        
        $total = $this->cart->getTotalPrice($priceCatalog);
        $this->assertEquals(310.0, $total);
    }

    public function testGetTotalPriceWithFloatPrices(): void
    {
        $this->cart->addItem(1, 2);
        $this->cart->addItem(2, 3);
        
        $priceCatalog = [
            1 => 19.99,
            2 => 4.95
        ];
        
        $total = $this->cart->getTotalPrice($priceCatalog);
        $expected = 39.98 + 14.85;
        $this->assertEqualsWithDelta($expected, $total, 0.001);
    }

    public function testBoundaryValues(): void
    {
        $this->cart->addItem(1, PHP_INT_MAX);
        
        $priceCatalog = [1 => 1.0];
        $total = $this->cart->getTotalPrice($priceCatalog);
        
        $this->assertEquals(PHP_INT_MAX, $total);
    }


    public function testTypeSafety(): void
    {
        
        $this->cart->addItem(1, '2');
        
        $items = $this->cart->getItems();
        $this->assertIsInt($items[1]);
        $this->assertEquals(2, $items[1]);
    }
}
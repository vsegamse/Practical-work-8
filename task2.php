<?php
declare(strict_types=1);

class Cart
{
    private array $items = [];

    public function __construct(array $initialItems = [])
    {
        foreach ($initialItems as $name => $price) {
            $this->addItem((string)$name, (float)$price);
        }
    }

    public function addItem(string $name, float $price): void
    {
        if ($price < 0) {
            throw new InvalidArgumentException("Цена товара '{$name}' не может быть отрицательной ({$price} руб.).");
        }
        $this->items[$name] = $price;
    }

    public function removeItem(string $name): void
    {
        if (isset($this->items[$name])) {
            unset($this->items[$name]);
        }
    }

    public function getTotal(): float
    {
        return array_sum($this->items);
    }

    public function __destruct()
    {
        $count = count($this->items);
        $total = $this->getTotal();
        echo "<p style='background:#e7f3fe; padding:10px; border-left:4px solid #2196F3;'>
              Корзина закрыта. Товаров: <b>{$count}</b>, сумма: <b>{$total} руб.</b>
              </p>";
    }
}

echo "<h2>Задание 2. Класс «Корзина товаров»</h2>";

$cart = new Cart([
    "Клавиатура" => 4500,
    "Мышь" => 1500
]);

$cart->addItem("Коврик для мыши", 800);
$cart->addItem("Наушники", 6200);
$cart->removeItem("Мышь");

echo "<p>Текущая сумма корзины (до закрытия скрипта): <b>" . $cart->getTotal() . " руб.</b></p>";

// Проверка бонусного задания (*) на отрицательную цену
try {
    $cart->addItem("Бракованный товар", -500);
} catch (InvalidArgumentException $e) {
    echo "<p style='color:#b00020;'>Перехвачено исключение: " . $e->getMessage() . "</p>";
}

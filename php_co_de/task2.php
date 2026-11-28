<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/html; charset=utf-8');
}

// Вывод строки: в браузере — с <br>, в консоли — с обычным переводом строки
function out(string $s = ''): void
{
    echo htmlspecialchars($s), PHP_SAPI === 'cli' ? PHP_EOL : "<br>
";
}

// Задание 2. Класс «Корзина товаров»

class Cart
{
    /** @var array<string, float> название => цена */
    private array $items;

    public function __construct(array $items = [])
    {
        $this->items = [];
        foreach ($items as $name => $price) {
            $this->addItem((string) $name, (float) $price);
        }
    }

    public function addItem(string $name, float $price): void
    {
        // * Проверка: цена не может быть отрицательной
        if ($price < 0) {
            throw new InvalidArgumentException("Цена товара «{$name}» не может быть отрицательной: {$price}");
        }
        $this->items[$name] = $price;
    }

    public function removeItem(string $name): bool
    {
        if (!array_key_exists($name, $this->items)) {
            return false;
        }
        unset($this->items[$name]);
        return true;
    }

    public function getTotal(): float
    {
        return array_sum($this->items);
    }

    public function __destruct()
    {
        out(sprintf(
            'Корзина закрыта. Товаров: %d, сумма: %s руб.',
            count($this->items),
            number_format($this->getTotal(), 2, '.', ' ')
        ));
    }
}

$cart = new Cart(['Хлеб' => 50, 'Молоко' => 80]);
out('Сумма после создания: ' . number_format($cart->getTotal(), 2, '.', ' ') . ' руб.');

$cart->addItem('Сыр', 350);
out('Добавили сыр:         ' . number_format($cart->getTotal(), 2, '.', ' ') . ' руб.');

out('Удалили хлеб: ' . var_export($cart->removeItem('Хлеб'), true));
out('Удалили то, чего нет: ' . var_export($cart->removeItem('Икра'), true));
out('Итоговая сумма:       ' . number_format($cart->getTotal(), 2, '.', ' ') . ' руб.');

// * Отрицательная цена
try {
    $cart->addItem('Брак', -100);
} catch (InvalidArgumentException $e) {
    out('Ошибка: ' . $e->getMessage());
}

out('--- Скрипт заканчивается ---');
// деструктор $cart сработает автоматически

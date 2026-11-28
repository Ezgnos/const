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

// Задание 3. Наследование: «Сотрудник» и «Менеджер»

class Employee
{
    public function __construct(
        protected string $name,
        protected float $salary,
    ) {}

    public function getInfo(): string
    {
        return "Сотрудник: {$this->name}, оклад: " . number_format($this->salary, 2, '.', ' ') . ' руб.';
    }
}

class Manager extends Employee
{
    public function __construct(
        string $name,
        float $salary,
        private string $department,
    ) {
        parent::__construct($name, $salary); // обязательный вызов конструктора родителя
    }

    public function getInfo(): string
    {
        return parent::getInfo() . ", отдел: {$this->department}";
    }

    public function __destruct()
    {
        out("Менеджер {$this->name} освобождён от должности");
    }
}

// Полиморфизм: объекты разных классов в одном массиве
$staff = [
    new Employee('Пётр Иванов', 50000),
    new Manager('Анна Смирнова', 90000, 'Продажи'),
    new Manager('Олег Кузнецов', 95000, 'Разработка'),
];

foreach ($staff as $person) {
    out($person->getInfo()); // для каждого вызывается «свой» getInfo()
}
unset($person); // иначе переменная цикла держит ссылку на последний объект

out('');
out('--- Убираем менеджера Смирнову из массива ---');
unset($staff[1]);

out('--- Скрипт заканчивается ---');
// деструктор оставшегося менеджера сработает при завершении скрипта

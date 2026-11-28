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

// Дополнительно (к вопросу 5): порядок вызова деструкторов

class Noisy
{
    public function __construct(private string $name)
    {
        out("Создан {$this->name}");
    }

    public function __destruct()
    {
        out("Уничтожен {$this->name}");
    }
}

function scope(): void
{
    $local = new Noisy('local');   // локальный объект
    out('Выходим из функции');
}                                   // здесь $local уничтожается

$a = new Noisy('A');
$b = new Noisy('B');

scope();

out('Конец скрипта — смотрим порядок уничтожения A и B');

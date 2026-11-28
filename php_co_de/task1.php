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

// Задание 1. Класс «Пользователь»

class User
{
    private string $login;
    private string $passwordHash;
    private string $email;

    public function __construct(string $login, string $password, string $email)
    {
        $this->login = $login;
        // Пароль не хранится в открытом виде — только хеш
        $this->passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $this->email = $email;
    }

    public function showInfo(): void
    {
        out('Логин: ' . $this->login);
        out('Пароль: ****');
        out('Email: ' . $this->email);
    }

    public function __destruct()
    {
        out("Пользователь {$this->login} удалён из системы");
    }
}

$user1 = new User('ivan_petrov', 'secret123', 'ivan@example.com');
$user2 = new User('anna_smirnova', 'qwerty456', 'anna@example.com');

$user1->showInfo();
out('');
$user2->showInfo();

out('');
out('--- unset($user1): деструктор срабатывает сразу ---');
unset($user1);

out('--- Скрипт заканчивается: деструктор $user2 сработает сам ---');

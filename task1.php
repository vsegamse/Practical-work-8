<?php
declare(strict_types=1);

class User
{
    public function __construct(
        private string $login,
        private string $password,
        private string $email
    ) {}

    public function showInfo(): void
    {
        $maskedPassword = str_repeat('*', strlen($this->password));
        echo "<div style='border:1px solid #ddd; padding:10px; margin-bottom:10px; border-radius:6px;'>";
        echo "Логин: <b>{$this->login}</b><br>";
        echo "Пароль: {$maskedPassword}<br>";
        echo "Email: {$this->email}";
        echo "</div>";
    }

    public function __destruct()
    {
        echo "<p style='color:#b00020;'>Пользователь <b>{$this->login}</b> удалён из системы</p>";
    }
}

echo "<h2>Задание 1. Класс «Пользователь»</h2>";

$user1 = new User("ivan_petrov", "secret123", "ivan@example.com");
$user2 = new User("vyacheslav_dev", "qwerty99", "slava@example.com");

$user1->showInfo();
$user2->showInfo();

echo "<p><i>Вызываем unset(\$user1) вручную:</i></p>";
unset($user1);

echo "<p><i>Скрипт завершает работу (сейчас автоматически сработает деструктор для \$user2):</i></p>";

<?php
declare(strict_types=1);

class Employee
{
    public function __construct(
        protected string $name,
        protected float $salary
    ) {}

    public function getInfo(): string
    {
        return "Сотрудник: <b>{$this->name}</b>, оклад: {$this->salary} руб.";
    }
}

class Manager extends Employee
{
    public function __construct(
        string $name,
        float $salary,
        private string $department
    ) {
        parent::__construct($name, $salary);
    }

    public function getInfo(): string
    {
        return parent::getInfo() . ", отдел: <b>{$this->department}</b> (Менеджер)";
    }

    public function __destruct()
    {
        echo "<p style='color:#b00020;'>Менеджер <b>{$this->name}</b> освобождён от должности</p>";
    }
}

echo "<h2>Задание 3. Наследование: «Сотрудник» и «Менеджер»</h2>";

$staff = [
    new Employee("Алексей Смирнов", 65000),
    new Manager("Елена Соколова", 110000, "Разработка"),
    new Employee("Дмитрий Волков", 70000),
    new Manager("Ольга Морозова", 95000, "Маркетинг")
];

echo "<ul>";
foreach ($staff as $person) {
    echo "<li>" . $person->getInfo() . "</li>";
}
echo "</ul>";

echo "<p><i>Конец скрипта (уничтожение объектов из массива):</i></p>";

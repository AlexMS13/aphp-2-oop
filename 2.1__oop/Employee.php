<?php declare(strict_types=1);

abstract class Employee {
    protected string $name;
    protected string $surname;
    protected float $salary;

    private static int $count = 0;
    private static float $totalSalary = 0;

    public function __construct(string $name, string $surname, float $salary)
    {
        $this->name = $name;
        $this->surname = $surname;
        $this->salary = $salary;

        self::$count++;
        self::$totalSalary += $salary;
    }

    abstract public function getPosition(): string;
    abstract public function getWorkDescription(): string;

    public function getFullName(): string {
        return "{$this->surname} {$this->name}";
    }

    public function getSalary(): float {
        return $this->salary;
    }

    public static function getCount(): int {
        return self::$count;
    }

    public static function getTotalSalary(): float {
        return self::$totalSalary;
    }
}

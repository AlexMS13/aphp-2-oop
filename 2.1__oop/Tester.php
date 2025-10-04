<?php declare(strict_types=1);

class Tester extends Employee implements ApplicationCreatorInterface {
    protected string $testingType;
    protected int $bugsFound;

    public function __construct(string $name, string $surname, float $salary, string $testingType, int $bugsFound)
    {
        parent::__construct($name, $surname, $salary);
        $this->testingType = $testingType;
        $this->bugsFound = $bugsFound;
    }

    public function getPosition(): string {
        return 'тестировщик';
    }

    public function getWorkDescription(): string {
        return 'занимается ' . $this->testingType . ', обнаружил ' . $this->bugsFound . ' багов';
    }

    public function developApplication(): string {
        return "пишет тесты и сценарии";
    }

    public function getTestingType(): string {
        return $this->testingType;
    }

    public function getBugsFound(): int {
        return $this->bugsFound;
    }

    public function testSoftware(): string {
        return "тестирует приложение";
    }
}

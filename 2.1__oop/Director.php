<?php declare(strict_types=1);

class Director extends Employee implements LeadInterface, WebinarSpeakerInterface {
    protected int $managementLevel;
    protected string $department;

    public function __construct(string $firstName, string $lastName, float $salary, int $managementLevel, string $department)
    {
        parent::__construct($firstName, $lastName, $salary);
        $this->managementLevel = $managementLevel;
        $this->department = $department;
    }

    public function getPosition(): string {
        return 'директор';
    }

    public function getWorkDescription(): string {
        return 'руководит отделом ' . $this->department . ', уровень управления: ' . $this->managementLevel;
    }

    public function manageTeam(): string {
        return 'организует работу и контролирует подчинённых';
    }

    public function conductWebinar(): string {
        return 'по стратегии и управлению';
    }

    public function getManagementLevel(): int {
        return $this->managementLevel;
    }

    public function getDepartment(): string {
        return $this->department;
    }
}

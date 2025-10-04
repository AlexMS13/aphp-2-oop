<?php declare(strict_types=1);

class Manager extends Employee implements LeadInterface, WebinarSpeakerInterface {
    protected int $projectsCount;
    protected string $specialization;

    public function __construct(string $name, string $surname, float $salary, int $projectsCount, string $specialization)
    {
        parent::__construct($name, $surname, $salary);
        $this->projectsCount = $projectsCount;
        $this->specialization = $specialization;
    }

    public function getPosition(): string {
        return 'менеджер';
    }

    public function getWorkDescription(): string {
        return 'ведёт ' . $this->projectsCount . ' проекта в области ' . $this->specialization;
    }

    public function manageTeam(): string {
        return 'координирует работу команды и взаимодействует с клиентами';
    }

    public function conductWebinar(): string {
        return 'по управлению проектами';
    }

    public function getProjectsCount(): int {
        return $this->projectsCount;
    }

    public function getSpecialization(): string {
        return $this->specialization;
    }
}

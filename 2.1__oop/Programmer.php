<?php declare(strict_types=1);

class Programmer extends Employee implements ApplicationCreatorInterface, WebinarSpeakerInterface {
    protected string $primaryLanguage;
    protected int $experienceYears;
    protected string $currentProject;

    public function __construct(string $name, string $surname, float $salary, string $primaryLanguage, int $experienceYears, string $currentProject)
    {
        parent::__construct($name, $surname, $salary);
        $this->primaryLanguage = $primaryLanguage;
        $this->experienceYears = $experienceYears;
        $this->currentProject = $currentProject;
    }

    public function getPosition(): string {
        return 'программист';
    }

    public function getWorkDescription(): string {
        return 'разрабатывает на языке ' . $this->primaryLanguage . ', опыт: ' . $this->experienceYears . ' лет, проект: ' . $this->currentProject;
    }

    public function developApplication(): string {
        return 'пишет код';
    }

    public function conductWebinar(): string {
        return 'на технические и психологические темы';
    }

    public function getPrimaryLanguage(): string {
        return $this->primaryLanguage;
    }

    public function getExperienceYears(): int {
        return $this->experienceYears;
    }

    public function getCurrentProject(): string {
        return $this->currentProject;
    }
}

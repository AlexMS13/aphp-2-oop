<?php declare(strict_types=1);

class SimpleEmployee extends Employee {
    protected string $roleDescription;
    protected string $workplace;

    public function __construct(string $name, string $surname, float $salary, string $roleDescription, string $workplace)
    {
        parent::__construct($name, $surname, $salary);
        $this->roleDescription = $roleDescription;
        $this->workplace = $workplace;
    }

    public function getPosition(): string {
        return 'сотрудник';
    }

    public function getWorkDescription(): string {
        return 'выполняет задачи: ' . $this->roleDescription . ', место работы: ' . $this->workplace;
    }

    public function attendMeeting(): string {
        return 'участвует в совещаниях';
    }

    public function doTask(): string {
        return 'выполняет назначенные задачи';
    }

    public function takeBreak(): string {
        return 'делает перерыв';
    }
}

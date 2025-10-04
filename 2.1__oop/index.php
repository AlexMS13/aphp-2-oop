<?php declare(strict_types=1);

require_once('autoload.php');

$employees = [
    new Director('Иван', 'Петров', 100, 5, '"Разработка"'),
    new Manager('Мария', 'Сидорова', 70, 3, 'ИТ'),
    new Programmer('Иван', 'Иванов', 20, 'PHP', 6, '"Веб-приложение"'),
    new Programmer('Ольга', 'Смирнова', 25, 'JavaScript', 5, '"Мобильное приложение"'),
    new Tester('Евгений', 'Кузнецов', 18, 'функциональным тестированием', 150),
    new SimpleEmployee('Анна', 'Белова', 15, 'административная поддержка', 'офис 3'),
];

foreach ($employees as $employee) {
    echo '<b>' . $employee->getFullName() . ':</b> ';
    echo 'позиция: ' . $employee->getPosition() . ', ';
    echo 'зарплата: ' . $employee->getSalary() . ' попугаев, ';
    echo $employee->getWorkDescription();
    if ($employee instanceof LeadInterface) {
        echo ', ' . $employee->manageTeam();
    }
    if ($employee instanceof ApplicationCreatorInterface) {
        echo ', может заниматься разработкой приложения: ' . $employee->developApplication();
    }
    if ($employee instanceof WebinarSpeakerInterface) {
        echo ', может проводить вебинары: ' . $employee->conductWebinar();
    }
    echo '.<br />'. PHP_EOL;
}

echo '<br />';
echo '<b>Общее количество сотрудников:</b> ' . Employee::getCount() . '.<br />'. PHP_EOL;
echo '<b>Общая сумма зарплат:</b> ' . Employee::getTotalSalary() . ' попугаев.<br />'. PHP_EOL;

#!/usr/bin/env php
<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Ottivo\{
        Calculator\VacationCalculator,
        Repository\EmployeeRepository,
};

if ($argc !== 2) {
    fwrite(STDERR, "Usage: php vacation.php <year>\n");
    exit(1);
}

$year = filter_var($argv[1], FILTER_VALIDATE_INT);

// Basic sanity check for year
if ($year === false || $year < 1900 || $year > 2100) {
    fwrite(STDERR, "Error: Year must be a valid integer between 1900 and 2100.\n");
    exit(1);
}

$repository = new EmployeeRepository();
$calculator = new VacationCalculator();
$employees = $repository->getAll();

echo "Vacation days for year $year:\n\n";
echo sprintf("%-20s %s\n", "Name", "Vacation Days");
echo str_repeat("-", 40) . "\n";

foreach ($employees as $employee) {
    $days = $calculator->calculate($employee, $year);
    echo sprintf("%-20s %d days \n", $employee->getName(), $days);
}
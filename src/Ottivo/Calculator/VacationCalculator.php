<?php

declare(strict_types=1);

namespace Ottivo\Calculator;

use DateTimeImmutable;
use Ottivo\Model\Employee;

class VacationCalculator
{
    private const int DEFAULT_VACATION_DAYS = 26;
    private const int MIN_AGE_FOR_EXTRA_VACATION = 30;
    private const int YEARS_PER_EXTRA_DAY = 5;
    private const int MONTHS_IN_YEAR = 12;

    public function calculate(Employee $employee, int $year): int
    {
        if (!$employee->wasEmployedInYear($year)) {
            return 0;
        }

        $baseVacationDays = $this->getBaseVacationDays($employee);
        $ageBonusDays = $this->calculateAgeBonusDays($employee, $year);
        $yearlyEntitlementDays = $baseVacationDays + $ageBonusDays;

        if ($employee->getContractStartYear() === $year) {
            return $this->calculateProRataVacationDays($employee, $yearlyEntitlementDays);
        }

        return $yearlyEntitlementDays;
    }

    private function getBaseVacationDays(Employee $employee): int
    {
        if ($employee->hasSpecialContract()) {
            return $employee->getSpecialContractVacationDays();
        }

        return self::DEFAULT_VACATION_DAYS;
    }

    private function calculateAgeBonusDays(Employee $employee, int $year): int
    {
        $targetYearStart = new DateTimeImmutable("$year-01-01");

        $age = $employee->getAge($targetYearStart);
        if ($age < self::MIN_AGE_FOR_EXTRA_VACATION) {
            return 0;
        }

        $bonusDays = 0;
        $yearsEmployed = $employee->getYearsOfEmployment($targetYearStart);

        if ($yearsEmployed > 0) {
            $bonusDays = intdiv($yearsEmployed, self::YEARS_PER_EXTRA_DAY);
        }

        return $bonusDays;
    }

    private function calculateProRataVacationDays(Employee $employee, int $yearlyEntitlementDays): int
    {
        $fullMonths = self::MONTHS_IN_YEAR - $employee->getContractStartMonth();

        if ($employee->getContractStartDay() === 1) {
            $fullMonths++;
        }

        return (int) (($yearlyEntitlementDays * $fullMonths) / self::MONTHS_IN_YEAR);
    }
}

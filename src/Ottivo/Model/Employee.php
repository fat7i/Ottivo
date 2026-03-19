<?php

declare(strict_types=1);

namespace Ottivo\Model;

use DateTimeImmutable;

class Employee
{
    public function __construct(
        private readonly string $name,
        private readonly DateTimeImmutable $dateOfBirth,
        private readonly DateTimeImmutable $contractStartDate,
        private readonly ?int $specialContractVacationDays = null
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDateOfBirth(): DateTimeImmutable
    {
        return $this->dateOfBirth;
    }

    public function getContractStartDate(): DateTimeImmutable
    {
        return $this->contractStartDate;
    }

    public function getContractStartYear(): int
    {
        return (int) $this->contractStartDate->format('Y');
    }

    public function getContractStartMonth(): int
    {
        return (int) $this->contractStartDate->format('n');
    }

    public function getContractStartDay(): int
    {
        return (int) $this->contractStartDate->format('j');
    }

    public function getSpecialContractVacationDays(): ?int
    {
        return $this->specialContractVacationDays;
    }

    public function hasSpecialContract(): bool
    {
        return $this->specialContractVacationDays !== null;
    }

    public function wasEmployedInYear(int $year): bool
    {
        return (int) $this->contractStartDate->format('Y') <= $year;
    }

    public function getAge(DateTimeImmutable $targetYearStart): int
    {
        return $this->getDateOfBirth()->diff($targetYearStart)->y;
    }

    public function getYearsOfEmployment(DateTimeImmutable $targetYearStart): int
    {
        return $this->getContractStartDate()->diff($targetYearStart)->y;
    }
}

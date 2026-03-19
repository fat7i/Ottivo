<?php

declare(strict_types=1);

namespace Ottivo\Tests;

use Ottivo\{
    Calculator\VacationCalculator,
    Model\Employee,
};
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use DateTimeImmutable;

class VacationCalculatorTest extends TestCase
{
    private VacationCalculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new VacationCalculator();
    }

    #[Test]
    public function itCalculatesBasicAllowanceForYoungEmployees(): void
    {
        $employee = new Employee(
            'John Doe',
            new DateTimeImmutable('2000-01-01'), // Age 20 in 2020
            new DateTimeImmutable('2019-01-01')
        );

        // Age < 30 (20). Base 26.
        $this->assertEquals(26, $this->calculator->calculate($employee, 2020));
    }

    #[Test]
    public function itAddsBonusDaysBasedOnAgeAndService(): void
    {
        $employee = new Employee(
            'Old John',
            new DateTimeImmutable('1970-01-01'), // Age 50 in 2020
            new DateTimeImmutable('2010-01-01')  // 10 years service
        );

        // Base 26. Bonus floor(10/5) = 2. Total 28.
        $this->assertEquals(28, $this->calculator->calculate($employee, 2020));
    }

    #[Test]
    public function itDoesNotGiveBonusIfUnder30YearsOld(): void
    {
        $employee = new Employee(
            'Young Vet',
            new DateTimeImmutable('1995-01-01'), // Age 25 in 2020
            new DateTimeImmutable('2010-01-01')  // 10 years service
        );

        // Age < 30. No bonus despite service.
        $this->assertEquals(26, $this->calculator->calculate($employee, 2020));
    }

    #[Test]
    public function itRespectsSpecialContracts(): void
    {
        $employee = new Employee(
            'Special John',
            new DateTimeImmutable('2000-01-01'),
            new DateTimeImmutable('2019-01-01'),
            28 // Minimum days
        );

        $this->assertEquals(28, $this->calculator->calculate($employee, 2020));
    }

    #[Test]
    public function itProRatesVacationForStartersOnJan1st(): void
    {
        $employee = new Employee(
            'New Hire',
            new DateTimeImmutable('2000-01-01'),
            new DateTimeImmutable('2020-01-01') // Starts Jan 1st
        );

        // Full year. 26 days.
        $this->assertEquals(26, $this->calculator->calculate($employee, 2020));
    }

    #[Test]
    public function itProRatesVacationForMidYearStarters(): void
    {
        $employee = new Employee(
            'July Hire',
            new DateTimeImmutable('2000-01-01'),
            new DateTimeImmutable('2020-07-01') // Starts July 1st
        );

        // Months: July, Aug, Sep, Oct, Nov, Dec = 6 months.
        // 26 * 6/12 = 13.
        $this->assertEquals(13, $this->calculator->calculate($employee, 2020));
    }

    #[Test]
    public function itProRatesVacationExcludingPartialMonths(): void
    {
        $employee = new Employee(
            'July 15 Hire',
            new DateTimeImmutable('2000-01-01'),
            new DateTimeImmutable('2020-07-15') // Starts July 15th
        );

        // July doesn't count. Aug-Dec = 5 months.
        // 26 * 5/12 = 10.833 -> 10.
        $this->assertEquals(10, $this->calculator->calculate($employee, 2020));
    }

    #[Test]
    public function itReturnsZeroForFutureStartDates(): void
    {
        $employee = new Employee(
            'Future',
            new DateTimeImmutable('2000-01-01'),
            new DateTimeImmutable('2021-01-01')
        );

        $this->assertEquals(0, $this->calculator->calculate($employee, 2020));
    }
}

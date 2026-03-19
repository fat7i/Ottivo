<?php

declare(strict_types=1);

namespace Ottivo\Repository;

use DateTimeImmutable;
use Ottivo\Model\Employee;

class EmployeeRepository
{
    /**
     * @return Employee[]
     */
    public function getAll(): array
    {
        return [
            new Employee(
                'Hans Müller',
                new DateTimeImmutable('1970-12-30'),
                new DateTimeImmutable('2001-01-01')
            ),
            new Employee(
                'Angelika Fringe',
                new DateTimeImmutable('1976-06-09'),
                new DateTimeImmutable('2001-01-15')
            ),
            new Employee(
                'Peter Klever',
                new DateTimeImmutable('1991-07-12'),
                new DateTimeImmutable('2016-05-15'),
                27 // Special Contract: 27 minimum vacation days
            ),
            new Employee(
                'Marina Helter',
                new DateTimeImmutable('1970-01-26'),
                new DateTimeImmutable('2018-01-15')
            ),
            new Employee(
                'Sepp Meier',
                new DateTimeImmutable('1980-05-23'),
                new DateTimeImmutable('2017-12-01')
            ),
        ];
    }
}

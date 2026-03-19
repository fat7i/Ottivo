# Ottivo Vacation Calculator

A PHP command-line application to calculate employee vacation days based on specific business rules.

## Requirements

- PHP 8.4 or higher
- Composer

## Setup

1. Install dependencies:
   ```bash
   composer install
   ```

## Usage

Run the `vacation.php` script with the year as the argument:

```bash
php vacation.php 2024
```

### Example Output

```text
Vacation days for year 2024:

Name                 Vacation Days
----------------------------------------
Hans Müller         30 days 
Angelika Fringe      30 days 
Peter Klever         28 days 
Marina Helter        27 days 
Sepp Meier           27 days
```

## Testing

Run the automated test suite using PHPUnit:

```bash
./vendor/bin/phpunit tests
```

## Business Rules & Assumptions

1. **Base Vacation**: All employees have a minimum of 26 vacation days, unless a special contract specifies otherwise.
2. **Age Bonus**: Employees aged 30 or older (as of Jan 1st of the target year) receive 1 additional vacation day for every 5 full years of employment.
3. **Pro-rata Calculation**:
   - Applies only if the contract starts during the requested year.
   - Months where employment starts on the 1st count as full months.
   - Months where employment starts after the 1st do not count.
   - Formula: `(Yearly Entitlement * Full Months) / 12`.
4. **Implementation Details**:
   - Age and Years of Service are calculated relative to January 1st of the requested year.
   - Output days are integers.

## Project Structure

- `src/Ottivo/Calculator`: Contains the vacation calculation logic (`VacationCalculator`).
- `src/Ottivo/Model`: Contains the domain models (`Employee`).
- `src/Ottivo/Repository`: Contains data access logic (`EmployeeRepository`).
- `tests/`: Unit tests.
- `vacation.php`: CLI entry point.
- `vendor/`: Composer dependencies.

## Key Changes in Refactoring

- **Namespaces**: All classes are now under the `Ottivo\` namespace following PSR-4.
- **Strict Types**: All PHP files declare strict types.
- **PHP 8.4**: Project updated to utilize PHP 8.4 features.

# bd-phone-formatter

A small PHP class that validates Bangladeshi mobile numbers and turns the many
ways people type them into one format. It has no dependencies.

## Why

A signup form collects the same number as `01712345678`, `+880 1712-345678` or
`8801712345678`. Stored as typed, one person looks like three, and an SMS
gateway may refuse two of them. This class gives you one format to store.

## Requirements

PHP 8.1 or newer.

## Usage

```php
require 'BdPhone.php';

BdPhone::normalize('+880 1712-345678');  // '01712345678'
BdPhone::isValid('12345');               // false
BdPhone::toInternational('01712345678'); // '+8801712345678'
BdPhone::originalOperator('01712345678'); // 'Grameenphone'
```

| Method | Returns |
| --- | --- |
| `normalize(string $input)` | The 11-digit national number, or `null` if invalid |
| `isValid(string $input)` | `true` or `false` |
| `toInternational(string $input)` | The number in E.164 format, or `null` if invalid |
| `originalOperator(string $input)` | The operator that first issued the number, or `null` if invalid |

People in Bangladesh can switch operator and keep their number, so
`originalOperator()` does not prove which operator serves a number today.

## Tests

```bash
php tests.php
```

The command exits with code 1 if any check fails.

## Files

- `BdPhone.php`: the class
- `tests.php`: the checks, with no test framework needed
- `README.md`: this page

## Contributing

1. Create a branch from `main`, for example `feat/short-description`.
2. Write commits in the [Conventional Commits](https://www.conventionalcommits.org/) format.
3. Open a pull request and fill in the template. `main` accepts changes only
   through pull requests.

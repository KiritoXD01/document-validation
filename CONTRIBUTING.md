# Contributing

Thank you for considering a contribution to this library. Public docs, comments, and the API stay in English.

## Setup

This project requires PHP 8.4 or newer and Composer.

```bash
git clone https://github.com/KiritoXD01/document-validation.git
cd document-validation
composer install
```

## Tests

```bash
composer test
```

`composer test` runs PHPUnit. Tests live in `tests/`. Add or update tests for any change that affects validation behavior. Malformed documents must return `false`; validators must not throw for bad input.

## Coding expectations

- Use `declare(strict_types=1);` at the top of each PHP file.
- Put library code under `KiritoXD01\DocumentValidation` in `src/`. Tests go in `tests/` under `KiritoXD01\DocumentValidation\Tests`.
- Keep classes `final` unless there is a reason not to. Type parameters, return values, and properties.
- Validators implement `DocumentValidator` and live in `src/Validator/`.
- Follow the existing style: backed enums, `match` where the code already uses it, and PSR-4 autoloading.

## Adding a country

New countries follow the existing `Country` enum pattern:

1. Add a case to `src/Country.php` with the ISO 3166-1 alpha-2 code.
2. Complete the `match` arms in `nativeName()` and `validator()`.
3. Create a validator in `src/Validator/` that implements `DocumentValidator`.
4. Cover the new country with tests.

Do not add a country through a second public entry point or by bypassing `Country`.

## Proposing a change

1. Open an issue first if the change is large or you want to discuss the approach.
2. Create a branch from `master`.
3. Keep the change focused. Update the README when the public API or supported countries change.
4. Run `composer test` and make sure it passes.
5. Open a pull request against `master` that describes what changed and why.

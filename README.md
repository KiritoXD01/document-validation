# Document Validation

PHP library for validating national identity documents. The only country supported today is the Dominican Republic. The official document is the **cédula** (identity and electoral card). Hyphens are optional: a document may be written as `XXX-XXXXXXX-X` or as 11 digits.

The Dominican check-digit algorithm is based on [this gist](https://gist.github.com/raylinanthony/1e1628b652f38cb8ae517f9da39531a2) by [Raylin Anthony](https://github.com/raylinanthony).

Documentation: [https://kiritoxd01.github.io/document-validation/](https://kiritoxd01.github.io/document-validation/)

## Requirements

- PHP 8.4 or newer
- Composer

## Installation

```bash
composer require kiritoxd01/document-validation
```

## Public API

| Symbol | Description |
| --- | --- |
| `Country` | Backed enum of supported countries. Current case: `Country::DominicanRepublic` (`DO`). |
| `Country::isoCode()` | ISO 3166-1 alpha-2 code. |
| `Country::nativeName()` | Official country name. For the Dominican Republic this is `República Dominicana`. |
| `Country::validator()` | Returns the `DocumentValidator` for that country. |
| `Country::isValidDocument(string $document)` | Validates a document for that country. |
| `DocumentValidation::forCountry(Country $country)` | Returns the validator for a country. |
| `DocumentValidation::validate(Country $country, string $document)` | Validates a document for a country. |
| `DocumentValidator::country()` | Country handled by the validator. |
| `DocumentValidator::isValid(string $document)` | Returns `true` when the document is valid. |

Invalid input returns `false`. Validators do not throw for malformed documents.

## Dominican Republic example

```php
use KiritoXD01\DocumentValidation\Country;
use KiritoXD01\DocumentValidation\DocumentValidation;

$nationalId = '011-0021069-7';

Country::DominicanRepublic->isValidDocument($nationalId);
// true

DocumentValidation::validate(Country::DominicanRepublic, $nationalId);
// true

DocumentValidation::forCountry(Country::DominicanRepublic)->isValid('01100210697');
// true

Country::DominicanRepublic->nativeName();
// República Dominicana

Country::DominicanRepublic->isoCode();
// DO
```

Hyphens are optional. If hyphens are present, they are removed from the string and the remaining digits are validated. A value with no hyphens, such as 11 digits, is accepted. The canonical hyphenated form `XXX-XXXXXXX-X` is accepted.

A Dominican cédula is valid when, after hyphens are removed:

- it has exactly 11 digits
- every character is a digit
- it does not start with `000`
- the last digit matches the check digit

Hyphens may appear in positions other than `XXX-XXXXXXX-X`. Spaces and other separators are rejected.

## Adding a country

1. Add a case to `src/Country.php` with the ISO 3166-1 alpha-2 code.
2. Complete the `match` arms in `nativeName()` and `validator()`.
3. Create a validator in `src/Validator/` that implements `DocumentValidator`.
4. Cover the new country with tests.

No other country is included yet.

## Tests

```bash
composer install
composer test
```

`composer test` runs PHPUnit. Tests live in `tests/` and cover the Dominican Republic national ID, including edge cases.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md).

## License

This library is released under the [MIT License](LICENSE).

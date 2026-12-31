# Document Validation

PHP library for validating national identity documents. Supported countries are the Dominican Republic and El Salvador.

- **Dominican Republic:** the official document is the **cédula** (identity and electoral card). Hyphens are optional: a document may be written as `XXX-XXXXXXX-X` or as 11 digits.
- **El Salvador:** the official document is the **DUI** (Documento Único de Identidad). The public form is 8 digits, an optional hyphen, and 1 check digit (`XXXXXXXX-X` or 9 digits).

The Dominican check-digit algorithm is based on [this gist](https://gist.github.com/raylinanthony/1e1628b652f38cb8ae517f9da39531a2) by [Raylin Anthony](https://github.com/raylinanthony).

The El Salvador DUI check-digit rule is the widely used community modulo-10 algorithm documented in [this gist](https://gist.github.com/gmelendezcr/3609421) by [gmelendezcr](https://github.com/gmelendezcr), which corrects the earlier [jrmoran gist](https://gist.github.com/jrmoran/1321329) so that a check digit of 0 is accepted. The same weights appear in the [idsv-js](https://github.com/avalon-tech/idsv-js) source. RNPN does not publish the formula as an official specification.

Documentation: [https://kiritoxd01.github.io/document-validation/](https://kiritoxd01.github.io/document-validation/)

Country documentation:

- [All supported countries](https://kiritoxd01.github.io/document-validation/countries/) ([source](docs/countries/index.html))
- [Dominican Republic cédula](https://kiritoxd01.github.io/document-validation/countries/dominican-republic.html) ([source](docs/countries/dominican-republic.html))
- [El Salvador DUI](https://kiritoxd01.github.io/document-validation/countries/el-salvador.html) ([source](docs/countries/el-salvador.html))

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
| `Country` | Backed enum of supported countries. Current cases: `Country::DominicanRepublic` (`DO`) and `Country::ElSalvador` (`SV`). |
| `Country::isoCode()` | ISO 3166-1 alpha-2 code. |
| `Country::nativeName()` | Official country name. For the Dominican Republic this is `República Dominicana`. For El Salvador this is `El Salvador`. |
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

## El Salvador example

```php
use KiritoXD01\DocumentValidation\Country;
use KiritoXD01\DocumentValidation\DocumentValidation;

$dui = '00016297-5';

Country::ElSalvador->isValidDocument($dui);
// true

DocumentValidation::validate(Country::ElSalvador, $dui);
// true

DocumentValidation::forCountry(Country::ElSalvador)->isValid('000162975');
// true

Country::ElSalvador->nativeName();
// El Salvador

Country::ElSalvador->isoCode();
// SV
```

A DUI is accepted as `XXXXXXXX-X` or as 9 digits. The single hyphen in the standard position is optional. When it is present, it is removed before validation. Other hyphen positions, extra hyphens, spaces, and other separators are rejected.

An El Salvador DUI is valid when:

- it is 9 digits, or 8 digits, a hyphen, and 1 digit
- the last digit matches the check digit of the first 8 digits

The 8 body digits are weighted `9, 8, 7, 6, 5, 4, 3, 2` from left to right. The check digit is `(10 - (sum % 10)) % 10`.

## Adding a country

1. Add a case to `src/Country.php` with the ISO 3166-1 alpha-2 code.
2. Complete the `match` arms in `nativeName()` and `validator()`.
3. Create a validator in `src/Validator/` that implements `DocumentValidator`.
4. Cover the new country with tests.

## Tests

```bash
composer install
composer test
```

`composer test` runs PHPUnit. Tests live in `tests/` and cover the Dominican Republic national ID and the El Salvador DUI, including edge cases.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md).

## License

This library is released under the [MIT License](LICENSE).

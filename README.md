# Validación de documentos de identidad en PHP

Librería PHP para validar documentos de identidad. Hoy soporta la cédula de identidad y electoral de **República Dominicana**, en formato `XXX-XXXXXXX-X` o como 11 dígitos.

El algoritmo de la cédula dominicana se basa en [este gist](https://gist.github.com/raylinanthony/1e1628b652f38cb8ae517f9da39531a2) creado por [Raylin Anthony](https://github.com/raylinanthony).

## Requisitos

- PHP 8.4 o superior
- Composer

## Instalación

```bash
composer require kiritoxd01/document-validation
```

## Uso

La API principal usa el enum `Country`. Para validar un documento:

```php
use KiritoXD01\DocumentValidation\Country;
use KiritoXD01\DocumentValidation\DocumentValidation;

$cedula = '011-0021069-7';

Country::DominicanRepublic->isValidDocument($cedula);
// true

DocumentValidation::for(Country::DominicanRepublic)->isValid($cedula);
// true

Country::DominicanRepublic->nativeName();
// República Dominicana

Country::DominicanRepublic->isoCode();
// DO
```

También se acepta la cédula sin guiones (`01100210697`). Los números que no tienen 11 dígitos, que no son numéricos, cuyo dígito verificador no coincide o que empiezan por `000` se consideran inválidos.

`DocumentValidation::validaCedula()` sigue disponible por compatibilidad. La API recomendada es la que usa `Country`.

## Agregar otro país

1. Añade un case en `src/Country.php` con el código ISO 3166-1 alpha-2.
2. Completa `nativeName()` y `validator()`.
3. Crea un validador que implemente `DocumentValidator`.
4. Cubre el nuevo país con tests.

## Tests

```bash
composer install
composer test
```

El script `composer test` ejecuta PHPUnit. Los tests viven en `tests/` y cubren la cédula dominicana, incluidos casos límite.

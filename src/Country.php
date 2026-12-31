<?php

declare(strict_types=1);

namespace KiritoXD01\DocumentValidation;

use KiritoXD01\DocumentValidation\Validator\DominicanRepublicNationalIdValidator;

/**
 * Countries supported by the library.
 *
 * To add a country:
 * 1. Add a case whose value is the ISO 3166-1 alpha-2 code.
 * 2. Complete nativeName() and validator().
 * 3. Create the matching validator.
 */
enum Country: string
{
    case DominicanRepublic = 'DO';

    public function isoCode(): string
    {
        return $this->value;
    }

    public function nativeName(): string
    {
        return match ($this) {
            self::DominicanRepublic => 'República Dominicana',
        };
    }

    public function validator(): DocumentValidator
    {
        return match ($this) {
            self::DominicanRepublic => new DominicanRepublicNationalIdValidator(),
        };
    }

    public function isValidDocument(string $document): bool
    {
        return $this->validator()->isValid($document);
    }
}

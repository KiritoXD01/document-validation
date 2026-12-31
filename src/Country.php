<?php

declare(strict_types=1);

namespace KiritoXD01\DocumentValidation;

use KiritoXD01\DocumentValidation\Validator\DominicanRepublicCedulaValidator;

/**
 * Países soportados por la librería.
 *
 * Para agregar un país:
 * 1. Añadir un case con el código ISO 3166-1 alpha-2.
 * 2. Completar nativeName() y validator().
 * 3. Crear el validador correspondiente.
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
            self::DominicanRepublic => new DominicanRepublicCedulaValidator(),
        };
    }

    public function isValidDocument(string $document): bool
    {
        return $this->validator()->isValid($document);
    }
}

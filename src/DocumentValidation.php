<?php

declare(strict_types=1);

namespace KiritoXD01\DocumentValidation;

final class DocumentValidation
{
    public static function forCountry(Country $country): DocumentValidator
    {
        return $country->validator();
    }

    public static function validate(Country $country, string $document): bool
    {
        return self::forCountry($country)->isValid($document);
    }
}

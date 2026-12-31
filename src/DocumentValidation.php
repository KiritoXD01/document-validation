<?php

declare(strict_types=1);

namespace KiritoXD01\DocumentValidation;

final class DocumentValidation
{
    public static function for(Country $country): DocumentValidator
    {
        return $country->validator();
    }

    /**
     * Valida una cédula de República Dominicana.
     *
     * Se conserva por compatibilidad. La API recomendada es
     * DocumentValidation::for(Country::DominicanRepublic)->isValid().
     *
     * @param string $ced cédula en formato xxx-xxxxxxx-x o 11 dígitos
     */
    public static function validaCedula(string $ced): bool
    {
        return self::for(Country::DominicanRepublic)->isValid($ced);
    }
}

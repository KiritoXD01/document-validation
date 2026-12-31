<?php

declare(strict_types=1);

namespace KiritoXD01\DocumentValidation\Validator;

use KiritoXD01\DocumentValidation\Country;
use KiritoXD01\DocumentValidation\DocumentValidator;

/**
 * Validates the El Salvador Documento Único de Identidad (DUI).
 *
 * A DUI has 8 correlative digits followed by 1 check digit. The public
 * form is XXXXXXXX-X. The hyphen is optional: XXXXXXXX-X and XXXXXXXXX
 * are both accepted. When the single hyphen is present in that standard
 * position, it is removed before validation. Hyphens in any other
 * position, extra hyphens, spaces, and other separators are rejected.
 *
 * The check digit uses the widely used modulo-10 rule: the 8 body digits
 * are weighted 9, 8, 7, 6, 5, 4, 3, 2 from left to right, and the check
 * digit is (10 - (sum % 10)) % 10. RNPN does not publish this formula as
 * an official specification. Invalid documents return false.
 */
final class ElSalvadorDuiValidator implements DocumentValidator
{
    private const BODY_LENGTH = 8;

    public function country(): Country
    {
        return Country::ElSalvador;
    }

    public function isValid(string $document): bool
    {
        $digits = $this->digits($document);

        if ($digits === null) {
            return false;
        }

        $body = substr($digits, 0, self::BODY_LENGTH);
        $checkDigit = (int) substr($digits, -1);

        return $this->computeCheckDigit($body) === $checkDigit;
    }

    /**
     * Returns the 9 digits of a DUI, or null when the input is malformed.
     */
    private function digits(string $document): ?string
    {
        if (preg_match('/^\d{9}$/', $document) === 1) {
            return $document;
        }

        if (preg_match('/^\d{8}-\d$/', $document) === 1) {
            return str_replace('-', '', $document);
        }

        return null;
    }

    private function computeCheckDigit(string $body): int
    {
        $sum = 0;

        foreach (str_split($body) as $index => $digit) {
            $sum += ((int) $digit) * (9 - $index);
        }

        return (10 - ($sum % 10)) % 10;
    }
}

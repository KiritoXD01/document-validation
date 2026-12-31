<?php

declare(strict_types=1);

namespace KiritoXD01\DocumentValidation\Validator;

use KiritoXD01\DocumentValidation\Country;
use KiritoXD01\DocumentValidation\DocumentValidator;

/**
 * Validates the Dominican Republic national identity card (cédula).
 *
 * Hyphens are optional. When hyphens are present, they are removed from
 * the document and the remaining digits are validated. A value with no
 * hyphens, such as 11 digits, is accepted, and so is the canonical form
 * XXX-XXXXXXX-X. After hyphens are removed, the value must be 11 digits.
 * The last digit is the check digit of the adapted Luhn algorithm
 * (weights 1 and 2). Numbers that start with 000 are rejected. Spaces and
 * other separators are rejected. Invalid documents return false.
 */
final class DominicanRepublicNationalIdValidator implements DocumentValidator
{
    private const LENGTH = 11;
    private const REJECTED_PREFIX = '000';

    public function country(): Country
    {
        return Country::DominicanRepublic;
    }

    public function isValid(string $document): bool
    {
        $digits = $this->withoutHyphens($document);

        if (strlen($digits) !== self::LENGTH) {
            return false;
        }

        if (!array_all(str_split($digits), static fn (string $digit): bool => ctype_digit($digit))) {
            return false;
        }

        if (str_starts_with($digits, self::REJECTED_PREFIX)) {
            return false;
        }

        $body = substr($digits, 0, -1);
        $checkDigit = (int) substr($digits, -1);

        return $this->computeCheckDigit($body) === $checkDigit;
    }

    private function withoutHyphens(string $document): string
    {
        return str_replace('-', '', $document);
    }

    private function computeCheckDigit(string $body): int
    {
        $sum = 0;

        foreach (str_split($body) as $index => $digit) {
            $weight = ($index % 2 === 0) ? 1 : 2;
            $product = ((int) $digit) * $weight;
            $sum += $product > 9 ? intdiv($product, 10) + ($product % 10) : $product;
        }

        return (10 - ($sum % 10)) % 10;
    }
}

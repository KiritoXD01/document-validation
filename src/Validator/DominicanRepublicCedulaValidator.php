<?php

declare(strict_types=1);

namespace KiritoXD01\DocumentValidation\Validator;

use KiritoXD01\DocumentValidation\Country;
use KiritoXD01\DocumentValidation\DocumentValidator;

/**
 * Valida la cédula de identidad y electoral de República Dominicana.
 *
 * Acepta el número con o sin guiones. Tras quitar los guiones deben quedar
 * 11 dígitos. El último dígito es el verificador del algoritmo de Luhn
 * adaptado (pesos 1 y 2). Los números que empiezan por 000 se rechazan.
 */
final class DominicanRepublicCedulaValidator implements DocumentValidator
{
    private const LENGTH = 11;
    private const REJECTED_PREFIX = '000';

    public function country(): Country
    {
        return Country::DominicanRepublic;
    }

    public function isValid(string $document): bool
    {
        $digits = str_replace('-', '', $document);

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

<?php

declare(strict_types=1);

namespace KiritoXD01\DocumentValidation\Tests;

use KiritoXD01\DocumentValidation\Validator\DominicanRepublicCedulaValidator;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(DominicanRepublicCedulaValidator::class)]
final class DominicanRepublicCedulaValidatorTest extends TestCase
{
    private DominicanRepublicCedulaValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new DominicanRepublicCedulaValidator();
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function validCedulas(): iterable
    {
        yield 'formatted gist-style number with corrected check digit' => ['011-0021069-7'];
        yield 'unformatted 11 digits' => ['01100210697'];
        yield 'prefix 001' => ['001-0000000-9'];
        yield 'prefix 001 without dashes' => ['00100000009'];
        yield 'check digit 8' => ['402-1234567-8'];
        yield 'check digit 5' => ['223-0001111-5'];
        yield 'check digit 9' => ['031-0123456-9'];
        yield 'check digit 0' => ['999-9999999-0'];
        yield 'check digit 7' => ['100-0000001-7'];
        yield 'alternating digits' => ['101-0101010-5'];
        yield 'dashes in unofficial positions still strip to 11 digits' => ['0-1100210697'];
        yield 'double dashes that still strip to 11 digits' => ['011--0021069-7'];
        yield 'trailing dash' => ['01100210697-'];
        yield 'leading dashes' => ['--01100210697'];
        yield 'dash only before the check digit' => ['0110021069-7'];
        yield 'single dash after the municipality' => ['011-00210697'];
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidCedulas(): iterable
    {
        yield 'empty string' => [''];
        yield 'too short' => ['123'];
        yield '10 digits' => ['0110021069'];
        yield '12 digits' => ['011002106977'];
        yield 'wrong check digit formatted' => ['011-0021069-8'];
        yield 'wrong check digit unformatted' => ['01100210698'];
        yield 'gist example with original check digit 8' => ['011-0021069-8'];
        yield 'prefix 000 with matching remainder' => ['000-0000000-0'];
        yield 'prefix 000 unformatted' => ['00000000000'];
        yield 'prefix 000 even if the rest looks numeric' => ['000-1234567-0'];
        yield 'spaces instead of dashes' => ['011 0021069 8'];
        yield 'leading space' => [' 01100210697'];
        yield 'trailing space' => ['01100210697 '];
        yield 'dots as separators' => ['011.0021069.7'];
        yield 'plus sign' => ['+01100210697'];
        yield 'trailing newline' => ["01100210697\n"];
        yield 'fullwidth digit' => ["0110021069７"];
        yield 'letters only' => ['abcdefghijk'];
        yield 'letter in the body' => ['a1100210697'];
        yield 'letter as check digit' => ['0110021069a'];
        yield 'uppercase letter as check digit' => ['0110021069A'];
        yield 'dot as check digit' => ['0110021069.'];
        yield 'all ones' => ['11111111111'];
        yield 'only dashes' => ['-----------'];
        yield 'single dash' => ['-'];
        yield 'ten digits plus dash' => ['0110021069-'];
        yield 'prefix 001 with wrong check digit' => ['001-0000000-0'];
        yield 'prefix 402 with wrong check digit' => ['402-0000000-0'];
    }

    #[DataProvider('validCedulas')]
    public function testAcceptsValidCedulas(string $cedula): void
    {
        $this->assertTrue($this->validator->isValid($cedula));
    }

    #[DataProvider('invalidCedulas')]
    public function testRejectsInvalidCedulas(string $cedula): void
    {
        $this->assertFalse($this->validator->isValid($cedula));
    }

    public function testRejectsEveryWrongCheckDigitForAKnownBody(): void
    {
        $body = '0110021069';

        for ($digit = 0; $digit <= 9; $digit++) {
            $cedula = $body . $digit;
            $expected = $digit === 7;

            $this->assertSame(
                $expected,
                $this->validator->isValid($cedula),
                sprintf('Unexpected result for %s', $cedula),
            );
        }
    }

    public function testRejectsPrefix000EvenWhenTheCheckDigitWouldMatch(): void
    {
        for ($serial = 0; $serial < 25; $serial++) {
            $body = sprintf('000%07d', $serial);
            $cedula = $body . $this->checkDigit($body);

            $this->assertFalse(
                $this->validator->isValid($cedula),
                sprintf('Prefix 000 should be rejected for %s', $cedula),
            );
        }
    }

    public function testAcceptsGeneratedNumbersWhoseCheckDigitMatches(): void
    {
        $bodies = [
            '0010000000',
            '0011234567',
            '0123456789',
            '0310000001',
            '2249999999',
            '4020000001',
            '9000000000',
        ];

        foreach ($bodies as $body) {
            $cedula = $body . $this->checkDigit($body);

            $this->assertTrue(
                $this->validator->isValid($cedula),
                sprintf('Expected %s to be valid', $cedula),
            );
            $this->assertTrue(
                $this->validator->isValid($this->format($cedula)),
                sprintf('Expected formatted %s to be valid', $cedula),
            );
        }
    }

    private function checkDigit(string $body): string
    {
        $sum = 0;

        foreach (str_split($body) as $index => $digit) {
            $product = ((int) $digit) * (($index % 2 === 0) ? 1 : 2);
            $sum += $product > 9 ? intdiv($product, 10) + ($product % 10) : $product;
        }

        return (string) ((10 - ($sum % 10)) % 10);
    }

    private function format(string $cedula): string
    {
        return substr($cedula, 0, 3) . '-' . substr($cedula, 3, 7) . '-' . substr($cedula, 10, 1);
    }
}

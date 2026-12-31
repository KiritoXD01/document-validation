<?php

declare(strict_types=1);

namespace KiritoXD01\DocumentValidation\Tests;

use KiritoXD01\DocumentValidation\Validator\ElSalvadorDuiValidator;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(ElSalvadorDuiValidator::class)]
final class ElSalvadorDuiValidatorTest extends TestCase
{
    private ElSalvadorDuiValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new ElSalvadorDuiValidator();
    }

    /**
     * Published examples that match the verified modulo-10 rule:
     * 00016297-5 (community gist), 002883129 (Salvadoran open-data standard),
     * 12345678-4 and 01234567-8 (widely cited calculator samples).
     * 00000005-0 is constructed so the weighted sum is a multiple of 10
     * and the check digit is 0.
     *
     * @return iterable<string, array{string}>
     */
    public static function validDuis(): iterable
    {
        yield 'hyphenated gist example' => ['00016297-5'];
        yield 'unhyphenated gist example' => ['000162975'];
        yield 'hyphenated open-data example' => ['00288312-9'];
        yield 'unhyphenated open-data example' => ['002883129'];
        yield 'hyphenated calculator sample 12345678-4' => ['12345678-4'];
        yield 'unhyphenated calculator sample 123456784' => ['123456784'];
        yield 'hyphenated calculator sample 01234567-8' => ['01234567-8'];
        yield 'unhyphenated calculator sample 012345678' => ['012345678'];
        yield 'constructed check digit 0 hyphenated' => ['00000005-0'];
        yield 'constructed check digit 0 unhyphenated' => ['000000050'];
        yield 'constructed all zeros hyphenated' => ['00000000-0'];
        yield 'constructed all zeros unhyphenated' => ['000000000'];
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidDuis(): iterable
    {
        yield 'empty string' => [''];
        yield 'too short' => ['12345678'];
        yield '8 digits with hyphen and no check digit' => ['12345678-'];
        yield '10 digits' => ['0001629750'];
        yield 'wrong check digit hyphenated' => ['00016297-6'];
        yield 'wrong check digit unhyphenated' => ['000162976'];
        yield 'open-data example with wrong check digit' => ['00288312-8'];
        yield 'gist invalid sample' => ['12345678-1'];
        yield 'hyphen in the wrong position' => ['0001-62975'];
        yield 'hyphen after the first digit' => ['0-00162975'];
        yield 'double hyphen' => ['00016297--5'];
        yield 'leading hyphen' => ['-000162975'];
        yield 'trailing hyphen' => ['000162975-'];
        yield 'spaces instead of a hyphen' => ['00016297 5'];
        yield 'leading space' => [' 000162975'];
        yield 'trailing space' => ['000162975 '];
        yield 'dots as separators' => ['00016297.5'];
        yield 'plus sign' => ['+000162975'];
        yield 'trailing newline' => ["000162975\n"];
        yield 'fullwidth digit' => ["00016297５"];
        yield 'letters only' => ['abcdefghi'];
        yield 'letter in the body' => ['a00162975'];
        yield 'letter as check digit' => ['00016297a'];
        yield 'uppercase letter as check digit' => ['00016297A'];
        yield 'only a hyphen' => ['-'];
        yield 'nine hyphens' => ['---------'];
        yield 'hyphenated 9 digits plus extra digit' => ['00016297-50'];
    }

    #[DataProvider('validDuis')]
    public function testAcceptsValidDuis(string $dui): void
    {
        $this->assertTrue($this->validator->isValid($dui));
    }

    #[DataProvider('invalidDuis')]
    public function testRejectsInvalidDuis(string $dui): void
    {
        $this->assertFalse($this->validator->isValid($dui));
    }

    public function testRejectsEveryWrongCheckDigitForAKnownBody(): void
    {
        $body = '00016297';

        for ($digit = 0; $digit <= 9; $digit++) {
            $hyphenated = $body . '-' . $digit;
            $unhyphenated = $body . $digit;
            $expected = $digit === 5;

            $this->assertSame(
                $expected,
                $this->validator->isValid($hyphenated),
                sprintf('Unexpected result for %s', $hyphenated),
            );
            $this->assertSame(
                $expected,
                $this->validator->isValid($unhyphenated),
                sprintf('Unexpected result for %s', $unhyphenated),
            );
        }
    }

    public function testAcceptsGeneratedNumbersWhoseCheckDigitMatches(): void
    {
        $bodies = [
            '00000000',
            '00000001',
            '00000005',
            '00016297',
            '00288312',
            '01234567',
            '12345678',
            '99999999',
        ];

        foreach ($bodies as $body) {
            $dui = $body . $this->checkDigit($body);

            $this->assertTrue(
                $this->validator->isValid($dui),
                sprintf('Expected %s to be valid', $dui),
            );
            $this->assertTrue(
                $this->validator->isValid($this->format($dui)),
                sprintf('Expected formatted %s to be valid', $dui),
            );
        }
    }

    private function checkDigit(string $body): string
    {
        $sum = 0;

        foreach (str_split($body) as $index => $digit) {
            $sum += ((int) $digit) * (9 - $index);
        }

        return (string) ((10 - ($sum % 10)) % 10);
    }

    private function format(string $dui): string
    {
        return substr($dui, 0, 8) . '-' . substr($dui, 8, 1);
    }
}

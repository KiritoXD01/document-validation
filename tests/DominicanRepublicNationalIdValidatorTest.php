<?php

declare(strict_types=1);

namespace KiritoXD01\DocumentValidation\Tests;

use KiritoXD01\DocumentValidation\Validator\DominicanRepublicNationalIdValidator;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

#[CoversClass(DominicanRepublicNationalIdValidator::class)]
final class DominicanRepublicNationalIdValidatorTest extends TestCase
{
    private DominicanRepublicNationalIdValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new DominicanRepublicNationalIdValidator();
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function validNationalIds(): iterable
    {
        yield 'formatted gist-style number with corrected check digit' => ['011-0021069-7'];
        yield 'unformatted 11 digits' => ['01100210697'];
        yield 'prefix 001' => ['001-0000000-9'];
        yield 'prefix 001 without hyphens' => ['00100000009'];
        yield 'check digit 8' => ['402-1234567-8'];
        yield 'check digit 5' => ['223-0001111-5'];
        yield 'check digit 9' => ['031-0123456-9'];
        yield 'check digit 0' => ['999-9999999-0'];
        yield 'check digit 7' => ['100-0000001-7'];
        yield 'alternating digits' => ['101-0101010-5'];
        yield 'hyphens in unofficial positions still strip to 11 digits' => ['0-1100210697'];
        yield 'double hyphens that still strip to 11 digits' => ['011--0021069-7'];
        yield 'trailing hyphen' => ['01100210697-'];
        yield 'leading hyphens' => ['--01100210697'];
        yield 'hyphen only before the check digit' => ['0110021069-7'];
        yield 'single hyphen after the municipality code' => ['011-00210697'];
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidNationalIds(): iterable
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
        yield 'spaces instead of hyphens' => ['011 0021069 7'];
        yield 'hyphens mixed with spaces' => ['011-0021069-7 '];
        yield 'leading space' => [' 01100210697'];
        yield 'trailing space' => ['01100210697 '];
        yield 'dots as separators' => ['011.0021069.7'];
        yield 'en dashes instead of hyphens' => ["011\u{2013}0021069\u{2013}7"];
        yield 'unicode hyphens instead of ASCII hyphens' => ["011\u{2010}0021069\u{2010}7"];
        yield 'plus sign' => ['+01100210697'];
        yield 'trailing newline' => ["01100210697\n"];
        yield 'fullwidth digit' => ["0110021069７"];
        yield 'letters only' => ['abcdefghijk'];
        yield 'letter in the body' => ['a1100210697'];
        yield 'letter as check digit' => ['0110021069a'];
        yield 'uppercase letter as check digit' => ['0110021069A'];
        yield 'dot as check digit' => ['0110021069.'];
        yield 'all ones' => ['11111111111'];
        yield 'only hyphens' => ['-----------'];
        yield 'single hyphen' => ['-'];
        yield 'ten digits plus hyphen' => ['0110021069-'];
        yield 'prefix 001 with wrong check digit' => ['001-0000000-0'];
        yield 'prefix 402 with wrong check digit' => ['402-0000000-0'];
    }

    #[DataProvider('validNationalIds')]
    public function testAcceptsValidNationalIds(string $nationalId): void
    {
        $this->assertTrue($this->validator->isValid($nationalId));
    }

    #[DataProvider('invalidNationalIds')]
    public function testRejectsInvalidNationalIds(string $nationalId): void
    {
        $this->assertFalse($this->validator->isValid($nationalId));
    }

    public function testRejectsEveryWrongCheckDigitForAKnownBody(): void
    {
        $body = '0110021069';

        for ($digit = 0; $digit <= 9; $digit++) {
            $nationalId = $body . $digit;
            $expected = $digit === 7;

            $this->assertSame(
                $expected,
                $this->validator->isValid($nationalId),
                sprintf('Unexpected result for %s', $nationalId),
            );
        }
    }

    public function testRejectsPrefix000EvenWhenTheCheckDigitWouldMatch(): void
    {
        for ($serial = 0; $serial < 25; $serial++) {
            $body = sprintf('000%07d', $serial);
            $nationalId = $body . $this->checkDigit($body);

            $this->assertFalse(
                $this->validator->isValid($nationalId),
                sprintf('Prefix 000 should be rejected for %s', $nationalId),
            );
        }
    }

    public function testHyphensAreOptionalAndAreRemovedBeforeDigitValidation(): void
    {
        $this->assertTrue($this->validator->isValid('01100210697'));
        $this->assertTrue($this->validator->isValid('011-0021069-7'));
        $this->assertFalse($this->validator->isValid('011-0021069-8'));
        $this->assertFalse($this->validator->isValid('01100210698'));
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
            $nationalId = $body . $this->checkDigit($body);

            $this->assertTrue(
                $this->validator->isValid($nationalId),
                sprintf('Expected %s to be valid', $nationalId),
            );
            $this->assertTrue(
                $this->validator->isValid($this->format($nationalId)),
                sprintf('Expected formatted %s to be valid', $nationalId),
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

    private function format(string $nationalId): string
    {
        return substr($nationalId, 0, 3) . '-' . substr($nationalId, 3, 7) . '-' . substr($nationalId, 10, 1);
    }
}

<?php

declare(strict_types=1);

namespace KiritoXD01\DocumentValidation\Tests;

use KiritoXD01\DocumentValidation\Country;
use KiritoXD01\DocumentValidation\DocumentValidation;
use KiritoXD01\DocumentValidation\Validator\DominicanRepublicNationalIdValidator;
use KiritoXD01\DocumentValidation\Validator\ElSalvadorDuiValidator;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(DocumentValidation::class)]
final class DocumentValidationTest extends TestCase
{
    public function testForCountryReturnsTheValidatorOfTheGivenCountry(): void
    {
        $validator = DocumentValidation::forCountry(Country::DominicanRepublic);

        $this->assertInstanceOf(DominicanRepublicNationalIdValidator::class, $validator);
        $this->assertSame(Country::DominicanRepublic, $validator->country());
        $this->assertTrue($validator->isValid('01100210697'));
    }

    public function testValidateUsesTheCountryValidator(): void
    {
        $this->assertTrue(DocumentValidation::validate(Country::DominicanRepublic, '011-0021069-7'));
        $this->assertTrue(DocumentValidation::validate(Country::DominicanRepublic, '01100210697'));
        $this->assertFalse(DocumentValidation::validate(Country::DominicanRepublic, '011-0021069-8'));
    }

    public function testForCountryReturnsTheElSalvadorValidator(): void
    {
        $validator = DocumentValidation::forCountry(Country::ElSalvador);

        $this->assertInstanceOf(ElSalvadorDuiValidator::class, $validator);
        $this->assertSame(Country::ElSalvador, $validator->country());
        $this->assertTrue($validator->isValid('000162975'));
    }

    public function testValidateUsesTheElSalvadorValidator(): void
    {
        $this->assertTrue(DocumentValidation::validate(Country::ElSalvador, '00016297-5'));
        $this->assertTrue(DocumentValidation::validate(Country::ElSalvador, '000162975'));
        $this->assertFalse(DocumentValidation::validate(Country::ElSalvador, '00016297-6'));
    }
}

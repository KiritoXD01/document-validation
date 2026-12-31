<?php

declare(strict_types=1);

namespace KiritoXD01\DocumentValidation\Tests;

use KiritoXD01\DocumentValidation\Country;
use KiritoXD01\DocumentValidation\Validator\DominicanRepublicNationalIdValidator;
use KiritoXD01\DocumentValidation\Validator\ElSalvadorDuiValidator;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Country::class)]
final class CountryTest extends TestCase
{
    public function testSupportedCountries(): void
    {
        $this->assertSame(
            [Country::DominicanRepublic, Country::ElSalvador],
            Country::cases(),
        );
    }

    public function testDominicanRepublicMetadata(): void
    {
        $country = Country::DominicanRepublic;

        $this->assertSame('DO', $country->value);
        $this->assertSame('DO', $country->isoCode());
        $this->assertSame('República Dominicana', $country->nativeName());
        $this->assertSame(Country::DominicanRepublic, Country::from('DO'));
        $this->assertSame(Country::DominicanRepublic, Country::tryFrom('DO'));
        $this->assertNull(Country::tryFrom('US'));
    }

    public function testDominicanRepublicResolvesItsValidator(): void
    {
        $validator = Country::DominicanRepublic->validator();

        $this->assertInstanceOf(DominicanRepublicNationalIdValidator::class, $validator);
        $this->assertSame(Country::DominicanRepublic, $validator->country());
    }

    public function testElSalvadorMetadata(): void
    {
        $country = Country::ElSalvador;

        $this->assertSame('SV', $country->value);
        $this->assertSame('SV', $country->isoCode());
        $this->assertSame('El Salvador', $country->nativeName());
        $this->assertSame(Country::ElSalvador, Country::from('SV'));
        $this->assertSame(Country::ElSalvador, Country::tryFrom('SV'));
    }

    public function testElSalvadorResolvesItsValidator(): void
    {
        $validator = Country::ElSalvador->validator();

        $this->assertInstanceOf(ElSalvadorDuiValidator::class, $validator);
        $this->assertSame(Country::ElSalvador, $validator->country());
    }

    public function testIsValidDocumentDelegatesToTheCountryValidator(): void
    {
        $this->assertTrue(Country::DominicanRepublic->isValidDocument('011-0021069-7'));
        $this->assertTrue(Country::DominicanRepublic->isValidDocument('01100210697'));
        $this->assertFalse(Country::DominicanRepublic->isValidDocument('011-0021069-8'));
        $this->assertTrue(Country::ElSalvador->isValidDocument('00016297-5'));
        $this->assertTrue(Country::ElSalvador->isValidDocument('000162975'));
        $this->assertFalse(Country::ElSalvador->isValidDocument('00016297-6'));
    }
}

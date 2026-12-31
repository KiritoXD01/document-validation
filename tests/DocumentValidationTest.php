<?php

declare(strict_types=1);

namespace KiritoXD01\DocumentValidation\Tests;

use KiritoXD01\DocumentValidation\Country;
use KiritoXD01\DocumentValidation\DocumentValidation;
use KiritoXD01\DocumentValidation\Validator\DominicanRepublicCedulaValidator;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(DocumentValidation::class)]
final class DocumentValidationTest extends TestCase
{
    public function testForReturnsTheValidatorOfTheGivenCountry(): void
    {
        $validator = DocumentValidation::for(Country::DominicanRepublic);

        $this->assertInstanceOf(DominicanRepublicCedulaValidator::class, $validator);
        $this->assertSame(Country::DominicanRepublic, $validator->country());
        $this->assertTrue($validator->isValid('01100210697'));
    }

    public function testValidaCedulaKeepsTheLegacyEntryPoint(): void
    {
        $this->assertTrue(DocumentValidation::validaCedula('011-0021069-7'));
        $this->assertFalse(DocumentValidation::validaCedula('011-0021069-8'));
    }
}

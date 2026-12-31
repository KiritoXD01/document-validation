<?php

declare(strict_types=1);

namespace KiritoXD01\DocumentValidation;

interface DocumentValidator
{
    public function country(): Country;

    public function isValid(string $document): bool;
}

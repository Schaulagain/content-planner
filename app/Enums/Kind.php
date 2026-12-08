<?php

namespace App\Enums;

/** What a clip shows: nature, a place, or me. See GLOSSARY.md. */
enum Kind: string
{
    case Nature = 'nature';
    case Place = 'place';
    case Me = 'me';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}

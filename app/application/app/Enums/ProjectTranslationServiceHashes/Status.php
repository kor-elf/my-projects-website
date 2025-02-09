<?php declare(strict_types=1);

namespace App\Enums\ProjectTranslationServiceHashes;

enum Status: int
{
    case Waiting = 0;
    case Success = 10;
}

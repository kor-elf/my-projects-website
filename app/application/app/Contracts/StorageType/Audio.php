<?php declare(strict_types=1);

namespace App\Contracts\StorageType;

use App\Contracts\StorageType as StorageTypeContract;

interface Audio extends StorageTypeContract
{
    public function isAudio(): bool;
}

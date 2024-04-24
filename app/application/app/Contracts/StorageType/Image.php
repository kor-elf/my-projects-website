<?php declare(strict_types=1);

namespace App\Contracts\StorageType;

use App\Contracts\StorageType as StorageTypeContract;

interface Image extends StorageTypeContract
{
    public function isImage(): bool;
}

<?php declare(strict_types=1);

namespace App\Contracts;

interface StorageType
{
    public function getTitle(): string;
    public function getAcceptMimes(): array;
    public function getFolderName(): string;
    public static function cases(): array;
}

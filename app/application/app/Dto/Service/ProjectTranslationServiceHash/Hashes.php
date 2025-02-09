<?php declare(strict_types=1);

namespace App\Dto\Service\ProjectTranslationServiceHash;

final class Hashes
{
    private array $hashes = [];
    private array $ids = [];

    public function add(int $hashId, string $fieldName, string $hash): void
    {
        $this->hashes[$hashId] = [
            'field' => $fieldName,
            'hash'  => $hash,
        ];
        $this->ids[] = $hashId;
    }

    public function getHash(int $hashId): ?array
    {
        return $this->hashes[$hashId] ?? null;
    }

    public function getIds(): array
    {
        return $this->ids;
    }
}

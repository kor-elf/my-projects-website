<?php declare(strict_types=1);

namespace App\Enums;

use App\Models\Project;

enum Morph: int
{
    case Project = 1;

    public function getPathModel(): string
    {
        return match ($this) {
            self::Project => Project::class,
        };
    }

    public function getFolderName(): string
    {
        return $this->name;
    }

    public static function map(): array
    {
        $map = [];
        foreach (self::cases() as $item) {
            $map[$item->value] = $item->getPathModel();
        }
        return $map;
    }
}

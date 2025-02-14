<?php declare(strict_types=1);

namespace App\Dto\Service\Admin\Project\ServiceTranslate;

final class Translations
{
    private array $translations;

    public function add(Translation $translation): void
    {
        $this->translations[] = $translation;
    }

    public function getTranslations(): array
    {
        return $this->translations;
    }
}

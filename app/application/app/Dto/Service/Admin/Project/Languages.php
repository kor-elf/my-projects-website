<?php declare(strict_types=1);

namespace App\Dto\Service\Admin\Project;

final class Languages
{
    private $languages = [];

    public function addLanguage(Language $language): void
    {
        $this->languages[] = $language;
    }

    public function getLanguages(): array
    {
        return $this->languages;
    }
}

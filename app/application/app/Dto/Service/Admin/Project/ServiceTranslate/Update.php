<?php declare(strict_types=1);

namespace App\Dto\Service\Admin\Project\ServiceTranslate;

use App\Dto\Service\Dto;

final readonly class Update extends Dto
{
    public function __construct(
        private Translations $translations,
    ) { }

    public function getTranslations(): Translations
    {
        return $this->translations;
    }
}

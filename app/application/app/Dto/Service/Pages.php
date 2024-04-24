<?php declare(strict_types=1);

namespace App\Dto\Service;

abstract readonly class Pages extends Dto
{
    public function __construct(
        private int $page
    ) { }

    public function getPage(): int
    {
        return $this->page;
    }
}

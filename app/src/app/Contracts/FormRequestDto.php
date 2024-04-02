<?php declare(strict_types=1);

namespace App\Contracts;

use App\Dto\Service\Dto;

interface FormRequestDto
{
    public function getDto(): Dto;
}

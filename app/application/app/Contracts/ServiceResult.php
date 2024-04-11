<?php
declare(strict_types=1);

namespace App\Contracts;

interface ServiceResult
{
    public function isSuccess(): bool;
    public function isError(): bool;
}

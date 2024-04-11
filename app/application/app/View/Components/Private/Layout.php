<?php declare(strict_types=1);

namespace App\View\Components\Private;

use App\View\Components\PrivateLayout;

final class Layout extends PrivateLayout
{
    protected function getNavigation(): string
    {
        return 'private.layout._navigation';
    }
}

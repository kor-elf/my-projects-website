<?php declare(strict_types=1);

namespace App\View\Components\Admin;

use App\View\Components\PrivateLayout;

final class Layout extends PrivateLayout
{
    protected function getNavigation(): string
    {
        return 'admin.layout._navigation';
    }
}

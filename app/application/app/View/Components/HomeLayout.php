<?php declare(strict_types=1);

namespace app\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

final class HomeLayout extends Component
{
    public function render(): View
    {
        return view('layout.home');
    }
}

<?php declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin/dashboard/index');
    }
}

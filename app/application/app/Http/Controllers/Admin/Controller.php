<?php declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller as BaseController;
use Illuminate\Support\Facades\Config;

abstract class Controller extends BaseController
{
    public function __construct()
    {
        Config::set('breadcrumbs.view', 'breadcrumbs::bootstrap4');
    }
}

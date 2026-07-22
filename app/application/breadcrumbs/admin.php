<?php

use Diglactic\Breadcrumbs\Breadcrumbs;

Breadcrumbs::for('admin.home', function ($trail) {
    $trail->push(__('Home'), route('admin.home'));
});

<?php

use Diglactic\Breadcrumbs\Breadcrumbs;

Breadcrumbs::for('admin.home', function ($trail) {
    $trail->push(__('Home'), route('admin.home'), ['icon' => '<svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>']);
});

Breadcrumbs::for('admin.roles.index', function ($trail) {
    $trail->parent('admin.home');

    $trail->push(__('admin-sections.User group'), route('admin.roles.index'));
});

Breadcrumbs::for('admin.roles.create', function ($trail) {
    $trail->parent('admin.roles.index');

    $trail->push(__('Create'), route('admin.roles.create'));
});

Breadcrumbs::for('admin.roles.edit', function ($trail, \App\Models\Role $role) {
    $trail->parent('admin.roles.index');

    $trail->push(__('Edit'), route('admin.roles.edit', $role));
});



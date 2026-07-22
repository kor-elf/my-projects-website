<?php

use App\Services\WebsiteTranslations;
use Diglactic\Breadcrumbs\Breadcrumbs;

Breadcrumbs::for('home', function ($trail, WebsiteTranslations $websiteTranslations) {
    $trail->push($websiteTranslations->translate('Home'), route('home'));
});

<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about-api', function () {
    $this->comment('Products REST API');
})->purpose('Display a short API project message');

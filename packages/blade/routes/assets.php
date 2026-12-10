<?php

use Jetcar\Jds\Assets\AssetController;

app('router')->get('/frame/assets/{path}', AssetController::class)
    ->where('path', '.+')
    ->name('frame.assets');

<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
$app->boot();

$route = \Illuminate\Support\Facades\Route::getRoutes()->getByName('roles.store');
echo 'roles.store middleware: ' . implode(', ', $route->gatherMiddleware()) . PHP_EOL;

$route2 = \Illuminate\Support\Facades\Route::getRoutes()->getByName('roles.index');
echo 'roles.index middleware: ' . implode(', ', $route2->gatherMiddleware()) . PHP_EOL;

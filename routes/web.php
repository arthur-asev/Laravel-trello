<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('app');
});
if (app()->environment() !== 'production' && config('lighthouse.graphiql.enabled')) {
    Route::get('/graphiql', function () {
        return view('vendor.lighthouse.graphiql');
    })->name('graphiql');
}
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/{any}', function () {
    return view('app'); // ou 'index', dependendo do nome do seu blade
})->where('any', '.*');
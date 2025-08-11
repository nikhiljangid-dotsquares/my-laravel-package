<?php

use Illuminate\Support\Facades\Route;

Route::get('/mypackage', function () {
    return view('mypackage::welcome');
});

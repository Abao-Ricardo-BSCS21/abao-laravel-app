<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/sum/{x}/{y}', action: function ($x, $y): string {
  $sum = $x = $y;
    return "The sum of $x and $y is $sum";
});

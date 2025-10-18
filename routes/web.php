<?php


use Illuminate\Support\Facades\Route;
use App\Models\Hotel;

Route::get('/hotels', function () {
    $hotels = Hotel::orderBy('id','desc')->get();
    return view('index', compact('hotels'));
});

<?php

use App\Services\ParseProductsService;
use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    $service = new ParseProductsService();
    $products = $service->parseXmlToProducts('https://www.miamania.com/google-shopping-feed-el.xml');
    dd("END");
});

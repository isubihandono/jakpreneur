<?php


Route::get('/', 'FrontendController@index')->name('home');

Route::get('/{catchall?}', 'FrontendController@index')->where('catchall', '^(?!(api|web|backend|admin|imagecache)).*$')->name('index');

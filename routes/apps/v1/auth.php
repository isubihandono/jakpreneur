<?php

/*
|--------------------------------------------------------------------------
| Mobule Apps Routes
|--------------------------------------------------------------------------
|
*/

//PATH api/v1/auth/
Route::group([
  'prefix' => 'auth',
], function () {

  //GET api/v1/auth/user
  Route::get('/user', 'Api\AuthController@user')->name('user');
  //GET api/v1/auth/profil
  Route::get('/profil', 'Api\AuthController@profil')->name('profil');

  //GET api/v1/auth/logout
  Route::delete('/logout', 'Api\AuthController@logout')->name('logout');

});


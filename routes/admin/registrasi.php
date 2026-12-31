<?php

/*
|--------------------------------------------------------------------------
| Peserta Routes
|--------------------------------------------------------------------------
|
| Here is where you can register Peserta routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "web" middleware group and inside Peserta namespace.
|
*/

//admin.registrasi.
Route::group([
  'namespace' => 'Peserta',
  'as' => 'registrasi.',
  // 'middleware' => ['can:Manage User']
], function () {
  // if (config('account.can_register')) {
  //   // Registration Routes...
  //   Route::post('register', 'RegistrasiController@register')->name('register_post');
  // }
  // Route::post('nik-check', 'RegistrasiController@checkNikNotExist')->name('check_nik');
  Route::delete('registrasi/{registrasi}', 'RegistrasiController@destroy')->name('destroy');
  Route::get('registrasi/show/{registrasi}', 'RegistrasiController@show')->name('show');
  Route::get('registrasi/search', 'RegistrasiController@search')->name('search');
  Route::get('registrasi/search-nondki', 'RegistrasiController@searchNonDki')->name('search_nondki');
  Route::post('registrasi/batch_action', 'RegistrasiController@batchAction')->name('batch_action');
  Route::post('registrasi/proses', 'RegistrasiController@proses')->name('proses');

  Route::post('registrasi/validasi/{registrasi}', 'RegistrasiController@validasi')->name('validasi');
  Route::post('registrasi/validasi-nondki/{registrasi}', 'RegistrasiController@validasiNonDki')->name('validasi_nondki');

});


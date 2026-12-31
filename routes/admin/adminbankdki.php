<?php

//admin.admin-skpd
Route::group([
  'middleware' => ['can:Manage User']
], function () {
  Route::get('admin-bank-dki/search', 'AdminBankDkiController@search')->name('admin-bank-dki.search');
  Route::post('admin-bank-dki/exist', 'AdminBankDkiController@exist')->name('admin-bank-dki.exist');
  Route::get('admin-bank-dki/{admin_bank_dki}/show', 'AdminBankDkiController@show')->name('admin-bank-dki.show');
  Route::post('admin-bank-dki/batch_action', 'AdminBankDkiController@batchAction')->name('admin-bank-dki.batch_action');
  Route::post('admin-bank-dki/{admin_bank_dki}/active', 'AdminBankDkiController@activeToggle')->name('admin-bank-dki.active');

  Route::resource('admin-bank-dki', 'AdminBankDkiController', [
    'only' => ['store', 'update', 'destroy']
  ]);
});


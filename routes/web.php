<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/media/download/{media}', 'Backend\DownloadController@show')->name('download.show');
Route::post(
  config('newsletter_subscription.subscribe_url'),
  'Backend\NewsletterSubscriptionController@store'
)->name('web.newsletter.subscribe');;
Route::get(
  config('newsletter_subscription.unsubscribe_url'),
  'Backend\NewsletterSubscriptionController@destroy'
)->name('web.newsletter.unsubscribe');;
Route::get('robots.txt', 'SeoController@robots');
Route::get('sitemap.xml', 'SeoController@sitemap');

Route::get('/download/profil-usaha/{user_id}/{profil_usaha}', 'Backend\DownloadController@profilUsaha')->name('download.profil-usaha');
Route::get('/download/profil-usaha/{user_id}', 'Backend\DownloadController@allProfilUsaha')->name('download.profil-usaha');

// rekomendasi peserta pdf
Route::get('/download/rekomendasi-peserta/{user_id}', 'Backend\DownloadController@rekomendasiPeserta')->name('download.rekomendasi-peserta');
Route::get('/download/profil-peserta/{user_id}', 'Backend\DownloadController@profilPeserta')->name('download.profil-peserta');

<?php

Route::group(
  ['middleware' => ['can:Manage Content']],
  function () {
    Route::get('slide-peserta/index', 'SliderPesertaController@index')->name('slide-peserta.index');
    Route::get('slide-peserta/search', 'SliderPesertaController@search')->name('slide-peserta.search');
    Route::get('slide-peserta/{slide_peserta}/show', 'SliderPesertaController@show')->name('slide-peserta.show');

    Route::post('slide-peserta/create', 'SliderPesertaController@store')->name('slide-peserta.store');
    Route::patch('slide-peserta/update/{slide_peserta}', 'SliderPesertaController@update')->name('slide-peserta.update');
    Route::delete('slide-peserta/delete/{slide_peserta}', 'SliderPesertaController@destroy')->name('slide-peserta.destroy');

    Route::post('slide-peserta/batch_action', 'SliderPesertaController@batchAction')->name('slide-peserta.batch_action');
    Route::post('slide-peserta/{slide_peserta}/active', 'SliderPesertaController@activeToggle')->name('slide-peserta.active');
    Route::post('slide-peserta/{slide_peserta}/up/{prev}', 'SliderPesertaController@up')->name('slide-peserta.up');
    Route::post('slide-peserta/{slide_peserta}/down/{next}', 'SliderPesertaController@down')->name('slide-peserta.down');
  }
);

Route::group(
  ['middleware' => ['can:Manage Content']],
  function () {
    Route::get('slide-kisah/index', 'SliderKisahController@index')->name('slide-kisah.index');
    Route::get('slide-kisah/search', 'SliderKisahController@search')->name('slide-kisah.search');
    Route::get('slide-kisah/{slide_kisah}/show', 'SliderKisahController@show')->name('slide-kisah.show');

    Route::post('slide-kisah/create', 'SliderKisahController@store')->name('slide-kisah.store');
    Route::patch('slide-kisah/update/{slide_kisah}', 'SliderKisahController@update')->name('slide-kisah.update');
    Route::delete('slide-kisah/delete/{slide_kisah}', 'SliderKisahController@destroy')->name('slide-kisah.destroy');

    Route::post('slide-kisah/batch_action', 'SliderKisahController@batchAction')->name('slide-kisah.batch_action');
    Route::post('slide-kisah/{slide_kisah}/active', 'SliderKisahController@activeToggle')->name('slide-kisah.active');
    Route::post('slide-kisah/{slide_kisah}/up/{prev}', 'SliderKisahController@up')->name('slide-kisah.up');
    Route::post('slide-kisah/{slide_kisah}/down/{next}', 'SliderKisahController@down')->name('slide-kisah.down');
  }
);

Route::group(
  ['middleware' => ['can:Manage Content']],
  function () {
    Route::get('video-pemasaran/index', 'VideoPemasaranController@index')->name('video-pemasaran.index');
    Route::get('video-pemasaran/search', 'VideoPemasaranController@search')->name('video-pemasaran.search');
    Route::get('video-pemasaran/{video_pemasaran}/show', 'VideoPemasaranController@show')->name('video-pemasaran.show');

    Route::post('video-pemasaran/create', 'VideoPemasaranController@store')->name('video-pemasaran.store');
    Route::patch('video-pemasaran/update/{video_pemasaran}', 'VideoPemasaranController@update')->name('video-pemasaran.update');
    Route::delete('video-pemasaran/delete/{video_pemasaran}', 'VideoPemasaranController@destroy')->name('video-pemasaran.destroy');

    Route::post('video-pemasaran/batch_action', 'VideoPemasaranController@batchAction')->name('video-pemasaran.batch_action');
    Route::post('video-pemasaran/{video_pemasaran}/active', 'VideoPemasaranController@activeToggle')->name('video-pemasaran.active');
    Route::post('video-pemasaran/{video_pemasaran}/up/{prev}', 'VideoPemasaranController@up')->name('video-pemasaran.up');
    Route::post('video-pemasaran/{video_pemasaran}/down/{next}', 'VideoPemasaranController@down')->name('video-pemasaran.down');
  }
);

Route::group(
  ['middleware' => ['can:Manage Content']],
  function () {
    Route::get('slide-hero/index', 'SliderHeroController@index')->name('slide-hero.index');
    Route::get('slide-hero/search', 'SliderHeroController@search')->name('slide-hero.search');
    Route::get('slide-hero/{slide_hero}/show', 'SliderHeroController@show')->name('slide-hero.show');

    Route::post('slide-hero/create', 'SliderHeroController@store')->name('slide-hero.store');
    Route::patch('slide-hero/update/{slide_hero}', 'SliderHeroController@update')->name('slide-hero.update');
    Route::delete('slide-hero/delete/{slide_hero}', 'SliderHeroController@destroy')->name('slide-hero.destroy');

    Route::post('slide-hero/batch_action', 'SliderHeroController@batchAction')->name('slide-hero.batch_action');
    Route::post('slide-hero/{slide_hero}/active', 'SliderHeroController@activeToggle')->name('slide-hero.active');
    Route::post('slide-hero/{slide_hero}/up/{prev}', 'SliderHeroController@up')->name('slide-hero.up');
    Route::post('slide-hero/{slide_hero}/down/{next}', 'SliderHeroController@down')->name('slide-hero.down');
  }
);

Route::group(
  ['middleware' => ['can:Manage Content']],
  function () {
    Route::get('slide-pelatihan/index', 'SliderPelatihanController@index')->name('slide-pelatihan.index');
    Route::get('slide-pelatihan/search', 'SliderPelatihanController@search')->name('slide-pelatihan.search');
    Route::get('slide-pelatihan/{slide_pelatihan}/show', 'SliderPelatihanController@show')->name('slide-pelatihan.show');

    Route::post('slide-pelatihan/create', 'SliderPelatihanController@store')->name('slide-pelatihan.store');
    Route::patch('slide-pelatihan/update/{slide_pelatihan}', 'SliderPelatihanController@update')->name('slide-pelatihan.update');
    Route::delete('slide-pelatihan/delete/{slide_pelatihan}', 'SliderPelatihanController@destroy')->name('slide-pelatihan.destroy');

    Route::post('slide-pelatihan/batch_action', 'SliderPelatihanController@batchAction')->name('slide-pelatihan.batch_action');
    Route::post('slide-pelatihan/{slide_pelatihan}/active', 'SliderPelatihanController@activeToggle')->name('slide-pelatihan.active');
    Route::post('slide-pelatihan/{slide_pelatihan}/up/{prev}', 'SliderPelatihanController@up')->name('slide-pelatihan.up');
    Route::post('slide-pelatihan/{slide_pelatihan}/down/{next}', 'SliderPelatihanController@down')->name('slide-pelatihan.down');
  }
);

Route::group(
  ['middleware' => ['can:Manage Content']],
  function () {
    Route::get('slide-pelatihan-kategori/index', 'SliderPelatihanKategoriController@index')->name('slide-pelatihan-kategori.index');
    Route::get('slide-pelatihan-kategori/search', 'SliderPelatihanKategoriController@search')->name('slide-pelatihan-kategori.search');
    Route::get('slide-pelatihan-kategori/{slide_pelatihan}/show', 'SliderPelatihanKategoriController@show')->name('slide-pelatihan-kategori.show');

    Route::post('slide-pelatihan-kategori/create', 'SliderPelatihanKategoriController@store')->name('slide-pelatihan-kategori.store');
    Route::patch('slide-pelatihan-kategori/update/{slide_pelatihan}', 'SliderPelatihanKategoriController@update')->name('slide-pelatihan-kategori.update');
    Route::delete('slide-pelatihan-kategori/delete/{slide_pelatihan}', 'SliderPelatihanKategoriController@destroy')->name('slide-pelatihan-kategori.destroy');

    Route::post('slide-pelatihan-kategori/batch_action', 'SliderPelatihanKategoriController@batchAction')->name('slide-pelatihan-kategori.batch_action');
    Route::post('slide-pelatihan-kategori/{slide_pelatihan}/active', 'SliderPelatihanKategoriController@activeToggle')->name('slide-pelatihan-kategori.active');
    Route::post('slide-pelatihan-kategori/{slide_pelatihan}/up/{prev}', 'SliderPelatihanKategoriController@up')->name('slide-pelatihan-kategori.up');
    Route::post('slide-pelatihan-kategori/{slide_pelatihan}/down/{next}', 'SliderPelatihanKategoriController@down')->name('slide-pelatihan-kategori.down');
  }
);

Route::group(
  ['middleware' => ['can:Manage Content']],
  function () {
    Route::get('slide-keuangan/index', 'SliderKeuanganController@index')->name('slide-keuangan.index');
    Route::get('slide-keuangan/search', 'SliderKeuanganController@search')->name('slide-keuangan.search');
    Route::get('slide-keuangan/{slide_keuangan}/show', 'SliderKeuanganController@show')->name('slide-keuangan.show');

    Route::post('slide-keuangan/create', 'SliderKeuanganController@store')->name('slide-keuangan.store');
    Route::patch('slide-keuangan/update/{slide_keuangan}', 'SliderKeuanganController@update')->name('slide-keuangan.update');
    Route::delete('slide-keuangan/delete/{slide_keuangan}', 'SliderKeuanganController@destroy')->name('slide-keuangan.destroy');

    Route::post('slide-keuangan/batch_action', 'SliderKeuanganController@batchAction')->name('slide-keuangan.batch_action');
    Route::post('slide-keuangan/{slide_keuangan}/active', 'SliderKeuanganController@activeToggle')->name('slide-keuangan.active');
    Route::post('slide-keuangan/{slide_keuangan}/up/{prev}', 'SliderKeuanganController@up')->name('slide-keuangan.up');
    Route::post('slide-keuangan/{slide_keuangan}/down/{next}', 'SliderKeuanganController@down')->name('slide-keuangan.down');
  }
);

Route::group(
  ['middleware' => ['can:Manage Content']],
  function () {
    Route::get('slide-keuangan-kategori/index', 'SliderKeuanganKategoriController@index')->name('slide-keuangan-kategori.index');
    Route::get('slide-keuangan-kategori/search', 'SliderKeuanganKategoriController@search')->name('slide-keuangan-kategori.search');
    Route::get('slide-keuangan-kategori/{slide_keuangan}/show', 'SliderKeuanganKategoriController@show')->name('slide-keuangan-kategori.show');

    Route::post('slide-keuangan-kategori/create', 'SliderKeuanganKategoriController@store')->name('slide-keuangan-kategori.store');
    Route::patch('slide-keuangan-kategori/update/{slide_keuangan}', 'SliderKeuanganKategoriController@update')->name('slide-keuangan-kategori.update');
    Route::delete('slide-keuangan-kategori/delete/{slide_keuangan}', 'SliderKeuanganKategoriController@destroy')->name('slide-keuangan-kategori.destroy');

    Route::post('slide-keuangan-kategori/batch_action', 'SliderKeuanganKategoriController@batchAction')->name('slide-keuangan-kategori.batch_action');
    Route::post('slide-keuangan-kategori/{slide_keuangan}/active', 'SliderKeuanganKategoriController@activeToggle')->name('slide-keuangan-kategori.active');
    Route::post('slide-keuangan-kategori/{slide_keuangan}/up/{prev}', 'SliderKeuanganKategoriController@up')->name('slide-keuangan-kategori.up');
    Route::post('slide-keuangan-kategori/{slide_keuangan}/down/{next}', 'SliderKeuanganKategoriController@down')->name('slide-keuangan-kategori.down');
  }
);



Route::group(
  ['middleware' => ['can:Manage Content']],
  function () {
    Route::get('kolaborator/index', 'KolaboratorController@index')->name('kolaborator.index');
    Route::get('kolaborator/search', 'KolaboratorController@search')->name('kolaborator.search');
    Route::get('kolaborator/{kolaborator}/show', 'KolaboratorController@show')->name('kolaborator.show');

    Route::resource('kolaborator', 'KolaboratorController', [
      'only' => ['store', 'update', 'destroy'],
    ]);

    Route::post('kolaborator/batch_action', 'KolaboratorController@batchAction')->name('kolaborator.batch_action');
    Route::post('kolaborator/{kolaborator}/active', 'KolaboratorController@activeToggle')->name('kolaborator.active');
    Route::post('kolaborator/{kolaborator}/up/{prev}', 'KolaboratorController@up')->name('kolaborator.up');
    Route::post('kolaborator/{kolaborator}/down/{next}', 'KolaboratorController@down')->name('kolaborator.down');
  }
);

Route::group(
  ['middleware' => ['can:Manage Content']],
  function () {
    Route::get('acara/index', 'AcaraController@index')->name('acara.index');
    Route::get('acara/search', 'AcaraController@search')->name('acara.search');
    Route::get('acara/{acara}/show', 'AcaraController@show')->name('acara.show');
    Route::get('acara/search-skpd', 'AcaraController@searchSKPD')->name('acara.search-skpd');

    Route::resource('acara', 'AcaraController', [
      'only' => ['store', 'update', 'destroy'],
    ]);

    Route::post('acara/batch_action', 'AcaraController@batchAction')->name('acara.batch_action');
    Route::post('acara/{acara}/active', 'AcaraController@activeToggle')->name('acara.active');
  }
);

Route::group(
  [
    'middleware' => ['can:Manage Content'
  ]
],
  function () {
    Route::get('banner/search', 'BannerController@search')->name('banner.search');
    Route::get('banner/all', 'BannerController@all')->name('banner.all');
    Route::get('banner/{banner}/show', 'BannerController@show')->name('banner.show');

    Route::resource('banner', 'BannerController', [
      'only' => ['store', 'update', 'destroy'],
    ]);

    Route::post('banner/{banner}/active', 'BannerController@activeToggle')->name('banner.active');
  }
);

Route::group(
  [
    'middleware' => ['can:Manage Content'
  ]
],
  function () {
    Route::get('kategori-pilihan/search', 'KategoriPilihanController@search')->name('kategori-pilihan.search');
    Route::get('kategori-pilihan/all', 'KategoriPilihanController@all')->name('kategori-pilihan.all');
    Route::get('kategori-pilihan/{kategori_pilihan}/show', 'KategoriPilihanController@show')->name('kategori-pilihan.show');

    Route::resource('kategori-pilihan', 'KategoriPilihanController', [
      'only' => ['store', 'update', 'destroy'],
    ]);

    Route::post('kategori-pilihan/{kategori_pilihan}/active', 'KategoriPilihanController@activeToggle')->name('kategori-pilihan.active');
  }
);

Route::group(
  [
    'middleware' => ['can:Manage Content'
  ]
],
  function () {
    Route::get('banner-pemasaran/search', 'BannerPemasaranController@search')->name('banner-pemasaran.search');
    Route::get('banner-pemasaran/all', 'BannerPemasaranController@all')->name('banner-pemasaran.all');
    Route::get('banner-pemasaran/{banner_pemasaran}/show', 'BannerPemasaranController@show')->name('banner-pemasaran.show');

    Route::resource('banner-pemasaran', 'BannerPemasaranController', [
      'only' => ['store', 'update', 'destroy'],
    ]);

    Route::post('banner-pemasaran/{banner_pemasaran}/active', 'BannerPemasaranController@activeToggle')->name('banner-pemasaran.active');
  }
);

Route::group(
  [
    'middleware' => ['can:Manage Referensi SKPD']
  ],
  function () {
    Route::get('pelatihan-kolaborator/search', 'PltKolaboratorController@search')->name('pltkolaborator.search');
    Route::get('pelatihan-kolaborator/{pltkolaborator}/show', 'PltKolaboratorController@show')->name('pltkolaborator.show');

    Route::resource('pltkolaborator', 'PltKolaboratorController', [
      'only' => ['store', 'update', 'destroy'],
    ]);

    Route::post('pelatihan-kolaborator/batch_action', 'PltKolaboratorController@batchAction')->name('pltkolaborator.batch_action');
    Route::post('pelatihan-kolaborator/{pltkolaborator}/active', 'PltKolaboratorController@activeToggle')->name('pltkolaborator.active');
    Route::get('pelatihan-kolaborator/search-penyelenggara', 'PltKolaboratorController@search_penyelenggara')->name('pltkolaborator.search-penyelenggara');
    Route::get('pelatihan-kolaborator/peserta-list', 'PltKolaboratorController@list_peserta')->name('pltkolaborator.list_peserta');
    Route::get('pelatihan-kolaborator/show/{record}', 'PltKolaboratorController@show_pelatihan')->name('pltkolaborator.show_pelatihan');
  }
);

Route::group(
  [
    'middleware' => ['can:Manage Referensi']
  ],
  function () {
    Route::get('kategori-pemasaran/search', 'KategoriPemasaranController@search')->name('kategori-pemasaran.search');
    Route::get('kategori-pemasaran/{kategori_pemasaran}/show', 'KategoriPemasaranController@show')->name('kategori-pemasaran.show');
    Route::resource('kategori-pemasaran', 'KategoriPemasaranController', [
      'only' => ['store', 'update', 'destroy'],
    ]);
    Route::post('kategori-pemasaran/batch_action', 'KategoriPemasaranController@batchAction')->name('kategori-pemasaran.batch_action');
    Route::post('kategori-pemasaran/{kategori_pemasaran}/active', 'KategoriPemasaranController@activeToggle')->name('kategori-pemasaran.active');
  }
);

Route::group(
  [
    'middleware' => ['can:Manage Referensi']
  ],
  function () {
    Route::get('investor-pemodalan/search', 'InvestorPemodalanController@search')->name('investor-pemodalan.search');
    Route::get('investor-pemodalan/{investor_pemodalan}/show', 'InvestorPemodalanController@show')->name('investor-pemodalan.show');
    Route::resource('investor-pemodalan', 'InvestorPemodalanController', [
      'only' => ['store', 'update', 'destroy'],
    ]);
    Route::post('investor-pemodalan/batch_action', 'InvestorPemodalanController@batchAction')->name('investor-pemodalan.batch_action');
    Route::post('investor-pemodalan/{investor_pemodalan}/active', 'InvestorPemodalanController@activeToggle')->name('investor-pemodalan.active');
  }
);

Route::group(
  ['middleware' => ['can:Manage Elearning']],
  function () {
    Route::get('elearning/index', 'ElearningController@index')->name('elearning.index');
    Route::get('elearning/search', 'ElearningController@search')->name('elearning.search');
    Route::get('elearning/{elearning}/show', 'ElearningController@show')->name('elearning.show');
    Route::get('elearning/search-skpd', 'ElearningController@searchSKPD')->name('elearning.search-skpd');

    Route::resource('elearning', 'ElearningController', [
      'only' => ['store', 'update', 'destroy'],
    ]);


    Route::post('elearning/create', 'ElearningController@store')->name('elearning.store');
    Route::patch('elearning/update/{elearning}', 'ElearningController@update')->name('elearning.update');
    Route::delete('elearning/delete/{elearning}', 'ElearningController@destroy')->name('elearning.destroy');

    Route::post('elearning/batch_action', 'ElearningController@batchAction')->name('elearning.batch_action');
    Route::post('elearning/{elearning}/active', 'ElearningController@activeToggle')->name('elearning.active');
    Route::post('elearning/{elearning}/up/{prev}', 'ElearningController@up')->name('elearning.up');
    Route::post('elearning/{elearning}/down/{next}', 'ElearningController@down')->name('elearning.down');
  }
);


Route::group(
  ['middleware' => ['can:Manage Kasi']],
  function () {
    Route::get('kasi/index', 'RefTtdWuibController@index')->name('kasi.index');
    Route::get('kasi/search', 'RefTtdWuibController@search')->name('kasi.search');
    Route::get('kasi/{kasi}/show', 'RefTtdWuibController@show')->name('kasi.show');
    Route::get('kasi/search-skpd', 'RefTtdWuibController@searchSKPD')->name('kasi.search-skpd');

    Route::resource('kasi/store-kasi', 'RefTtdWuibController', [
      'only' => ['store', 'update', 'destroy'],
    ]);


    Route::post('kasi/create', 'RefTtdWuibController@store')->name('kasi.store');
    Route::patch('kasi/update/{kasi}', 'RefTtdWuibController@update')->name('kasi.update');
    Route::delete('kasi/delete/{kasi}', 'RefTtdWuibController@destroy')->name('kasi.destroy');

    Route::post('kasi/batch_action', 'RefTtdWuibController@batchAction')->name('kasi.batch_action');
    Route::post('kasi/{kasi}/active', 'RefTtdWuibController@activeToggle')->name('kasi.active');
    Route::post('kasi/{kasi}/up/{prev}', 'RefTtdWuibController@up')->name('kasi.up');
    Route::post('kasi/{kasi}/down/{next}', 'RefTtdWuibController@down')->name('kasi.down');
  }
);

Route::group(
  [
    'middleware' => [
      'can:Manage Content'
    ]
  ],
  function () {
    Route::get('berita/search', 'BeritaController@search')->name('berita.search');
    Route::get('berita/all', 'BeritaController@all')->name('berita.all');
    Route::get('berita/{berita}/show', 'BeritaController@show')->name('berita.show');

    Route::resource('berita', 'BeritaController', [
      'only' => ['store', 'update', 'destroy'],
      'parameters' => [
        'berita' => 'berita'
      ]
    ]);

    Route::post('berita/{berita}/active', 'BeritaController@activeToggle')->name('berita.active');
  }
);

Route::group(
  [
    'middleware' => [
      'can:Manage Content'
    ]
  ],
  function () {
    Route::get('testimonial/search', 'TestimonialController@search')->name('testimonial.search');
    Route::get('testimonial/all', 'TestimonialController@all')->name('testimonial.all');
    Route::get('testimonial/{testimonial}/show', 'TestimonialController@show')->name('testimonial.show');

    Route::resource('testimonial', 'TestimonialController', [
      'only' => ['store', 'update', 'destroy'],
      'parameters' => [
        'testimonial' => 'testimonial'
      ]
    ]);

    Route::post('testimonial/{testimonial}/active', 'TestimonialController@activeToggle')->name('testimonial.active');
  }
);

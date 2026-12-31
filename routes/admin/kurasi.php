<?php
//admin.kurasi
Route::group(
  [
    'namespace' => 'Kurasi',
    'as' => 'kurasi.',
  ],
  function () {
    Route::get('kurasi/search-jenis-usaha', 'KurasiController@getJenisUsaha')->name('search-jenis-usaha');
    Route::get('kurasi/list-peserta', 'KurasiController@listPesertaPunyaUsaha')->name('list-peserta-punya-usaha');
    Route::get('kurasi/search-kasi-or-pendamping', 'KurasiController@getKasiOrPendamping')->name('search-kasi-or-pendamping');
    Route::post('kurasi/create', 'KurasiController@store')->name('store');
    Route::patch('kurasi/update/{record}', 'KurasiController@update')->name('update');
    Route::get('kurasi/show/{record}', 'KurasiController@show')->name('show');
    Route::get('kurasi/search', 'KurasiController@search')->name('search');
    Route::resource('kurasi', 'KurasiController', [
      'only' => ['destroy'],
    ])->names(['destroy' => 'destroy']);
    Route::get('kurasi/kriteria', 'KurasiController@getKriteria')->name('all-kriteria');
    Route::get('kurasi/get-penilaian-kurasi', 'KurasiController@getPenilaianKurasi')->name('get-penilaian-kurasi');
    Route::get('kurasi/kurasi-requirement', 'KurasiController@getKurasiRequirement')->name('requirement');
    Route::get('kurasi/get-penilaian-kurasi-peserta', 'KurasiController@getPenilaianKurasiPeserta')->name('get-penilaian-kurasi-peserta');
    Route::get('kurasi/get-penilaian-kurasi-peserta-wawancara', 'KurasiController@getPenilaianKurasiPesertaWawancara')->name('get-penilaian-kurasi-peserta-wawancara');
  }
);

Route::group(
  [
    'namespace' => 'Kurasi',
    'as' => 'peserta-kurasi.',
  ],
  function () {
    Route::get('kurasi/{kurasi}/peserta-kurasi', 'KurasiPesertaController@searchPesertaKurasi')->name('search');
    Route::get('kurasi/{peserta}/produk-peserta', 'KurasiPesertaController@getProdukPeserta')->name('produk-peserta');
    Route::get('kurasi/{peserta}/{kurasi}/{detailId}/produk-peserta-kurasi', 'KurasiPesertaController@getProdukPesertaKurasi')->name('produk-peserta-kurasi');
    Route::get('kurasi/{peserta}/kasatpel-peserta-kurasi', 'KurasiPesertaController@getKasatpelPesertaKurasi')->name('kasatpel-peserta-kurasi');
    Route::post('kurasi/{peserta}/save', 'KurasiPesertaController@store')->name('save');
    Route::post('kurasi/{id}/update', 'KurasiPesertaController@update')->name('update');
    Route::post('kurasi/{id}/verifikasi-ikutserta', 'KurasiPesertaController@verifikasiKeikutsertaan')->name('verifikasi-ikutserta');

    Route::post('kurasi/{produk}/validasi', 'KurasiPesertaController@validasiProdukKurasi')->name('validasi-kurasi');
    Route::post('kurasi/{produk}/validasi_pendamping-kurasi', 'KurasiPesertaController@validasiPendampingProdukKurasi')->name('validasi_pendamping-kurasi');
    Route::post('kurasi/{produk}/validasi_sudin-kurasi', 'KurasiPesertaController@validasiSudinProdukKurasi')->name('validasi_sudin-kurasi');
    Route::post('kurasi/{produk}/teruskan', 'KurasiPesertaController@teruskanPesertaKurasi')->name('teruskan-kurasi');
    Route::post('kurasi/{produk}/proses', 'KurasiPesertaController@prosesPesertaKurasi')->name('proses-kurasi');
    Route::post('kurasi/{produk}/grade', 'KurasiPesertaController@gradePesertaKurasi')->name('grade-kurasi');
    Route::get('kurasi/list-akan', 'KurasiPesertaController@getKurasiAkan')->name('list-akan');
    Route::get('kurasi/list-verifikasi-ikutserta', 'KurasiPesertaController@listVerifikasiKeikutsertaan')->name('list-verifikasi-ikutserta');
    Route::get('kurasi/{kurasi}/export', 'KurasiPesertaController@exportDataKurasi')->name('export-data-kurasi');
    Route::get('kurasi/{peserta}/history', 'KurasiPesertaController@historyKurasi')->name('history-produk-kurasi');
    Route::get('kurasi/{produk}/cetak', 'KurasiPesertaController@cetakSertifikat')->name('cetak-produk-kurasi');
    
    Route::get('kurasi/export-peserta-kurasi', 'KurasiPesertaController@exportDaftarPesertaKurasi')->name('export-kurasi-daftar');
    Route::post('kurasi/batal-kurasi', 'KurasiPesertaController@batalKurasi')->name('batal-kurasi');
    // PEMBINAAN
    Route::get('kurasi/{peserta_id}/peserta-pendampingan', 'KurasiPesertaController@riwayatPendampinganPeserta')->name('riwayat-pendampingan-peserta');
    Route::get('kurasi/{peserta_id}/peserta-perizinan', 'KurasiPesertaController@riwayatPerizinanPeserta')->name('riwayat-perizinan-peserta');
    Route::get('kurasi/{peserta_id}/peserta-pemasaran', 'KurasiPesertaController@riwayatPemasaranPeserta')->name('riwayat-pemasaran-peserta');
    Route::get('kurasi/{peserta_id}/peserta-pelaporan-keuangan', 'KurasiPesertaController@riwayatPelaporanKeuanganPeserta')->name('riwayat-pelaporan-keuangan-peserta');
    Route::get('kurasi/{peserta_id}/peserta-pemodalan', 'KurasiPesertaController@riwayatPemodalanPeserta')->name('riwayat-pemodalan-peserta');

  }
);

Route::group(
  [
    'namespace' => 'Kurasi',
    'as' => 'pesertakurasinonjakpre.',
  ],
  function () {
    Route::get('pesertakurasinonjakpre/search', 'PesertaKurasiNonJakpreController@search')->name('search');
    Route::post('pesertakurasinonjakpre/exist', 'PesertaKurasiNonJakpreController@exist')->name('pesertakurasinonjakpre.exist');
    Route::get('pesertakurasinonjakpre/{pesertakurasinonjakpre}/show', 'PesertaKurasiNonJakpreController@show')->name('pesertakurasinonjakpre.show');
    Route::post('pesertakurasinonjakpre/batch_action', 'PesertaKurasiNonJakpreController@batchAction')->name('pesertakurasinonjakprek.batch_action');
    Route::post('pesertakurasinonjakpre/{pesertakurasinonjakpre}/active', 'PesertaKurasiNonJakpreController@activeToggle')->name('pesertakurasinonjakpre.active');
    Route::post('pesertakurasinonjakpre/{pesertaKurasi}/grade', 'PesertaKurasiNonJakpreController@gradePesertaKurasi')->name('grade-kurasi-premier');
    Route::post('pesertakurasinonjakpre/{pesertaKurasi}/proses', 'PesertaKurasiNonJakpreController@prosesPesertaKurasiPremierClass')->name('proses-kurasi-premier');
  
    Route::resource('pesertakurasinonjakpre', 'PesertaKurasiNonJakpreController', [
      'only' => ['store', 'update', 'destroy']
    ]);
  });

Route::group(
  [
    'namespace' => 'Kurasi',
    'as' => 'dashboard-kurasi.',
  ],
  function () {
    Route::get('kurasi/dashboard/index', 'DashboardKurasiController@kurasiDashboard')->name('index');
    Route::get('kurasi/dashboard/jenis', 'DashboardKurasiController@kurasiJenisDashboard')->name('jenis');
    Route::get('kurasi/dashboard/statistik', 'DashboardKurasiController@kurasiStatistik')->name('statistik');
  }
);

Route::group([
  'namespace' => 'Kurasi',
  'as' => 'kurasi.',
  // 'middleware' => ['can:Input Aktifitas Tahapan Sendiri']
], function () {
   Route::get('kurasi/get-kurasi', 'DashboardKurasiController@getKurator')->name('getKurator');
   Route::get('kurasi/get-wilayah-binaan', 'DashboardKurasiController@getWilayahBinaan')->name('getWilayahBinaan');
   Route::get('kurasi/get-kategori', 'DashboardKurasiController@getKategori')->name('getKategori');
  

  });
  
 

  
  Route::group(
    [
      'namespace' => 'Kurasi',
      'as' => 'kurasi.',
    ],
    function () {
      Route::get('kurasi/peserta/profil-kurasi/{filter}', 'DashboardKurasiController@byProfilKurasiNew')->name('dashboard-profil-Kurasi');
      Route::get('kurasi/peserta/{filter}/profil-kabupaten', 'DashboardKurasiController@kabupatenKurasi')->name('kabupaten-Kurasi');
      Route::get('kurasi/peserta/{filter}/kurasi-branding', 'DashboardKurasiController@kurasiBranding')->name('kurasi-branding');
      Route::get('series/peserta/{filter}/kurasigender', 'DashboardKurasiController@genderPesertaKurasi')->name('peserta_by_gender_kurasi');
      Route::get('series/peserta/{filter}/kurasiramah', 'DashboardKurasiController@KurasiRamahLingkungan')->name('kurasi_by_ramah_lingkungan');
      Route::get('series/peserta/{filter}/kurasi-rating', 'DashboardKurasiController@KurasiRating')->name('kurasi_rating');
      Route::get('series/peserta/{filter}/materialfood', 'DashboardKurasiController@KurasiMaterialFood')->name('kurasi_by_material_food');
      Route::get('series/peserta/{filter}/materialplastik', 'DashboardKurasiController@KurasiMaterialPlastik')->name('kurasi_by_material_plastik');
      Route::get('series/peserta/{filter}/kurasiUsia', 'DashboardKurasiController@usiaPesertaKurasi')->name('peserta_by_usia_kurasi');
      Route::get('series/peserta/{filter}/kurasi-skala-usaha', 'DashboardKurasiController@kurasiSkalaUsaha')->name('kurasi_skala_usaha');
      Route::get('series/peserta/{filter}/kurasi-food-grade', 'DashboardKurasiController@kurasiFoodGrade')->name('kurasi_food_grade');
      Route::get('series/peserta/{filter}/kurasi-kemasan-plastik', 'DashboardKurasiController@kurasiKemasanPlastik')->name('kurasi_kemasan_plastik');
      Route::get('series/peserta/{filter}/kurasi-pemilik-usaha', 'DashboardKurasiController@kurasiPemilikUsaha')->name('kurasi_pemilik_usaha');
      Route::get('kurasi/peserta/{filter}/kurasi-kecamatan', 'DashboardKurasiController@kecamatanKurasiPeserta')->name('peserta_kurasi_kecamatan');
      Route::get('series/peserta/{filter}/klasifikasi-kurasi', 'DashboardKurasiController@klasifikasiPesertaKurasi')->name('peserta_klasifikasi_kurasi');
      Route::get('series/peserta/{filter}/by-wilayah', 'DashboardKurasiController@profil_kurasi_wilayah')->name('profil_kurasi_wilayah');
      Route::get('series/peserta/{filter}/legalitas', 'DashboardKurasiController@legalitasKurasi')->name('legalitas_kurasi');
      Route::get('series/peserta/qriskurasi', 'DashboardKurasiController@qrisKurasi')->name('qris-kurasi');
      Route::get('series/peserta/{filter}/by-profil-kategori-kurasi', 'DashboardKurasiController@profil_kategori_kurasi')->name('profil_kategori_kurasi');
      // Route::get('series/peserta/statistikkurasi', 'DashboardKurasiController@statistikKurasi')->name('statistik_kurasi');
      Route::get('series/peserta/{filter}/data-kurasi', 'DashboardKurasiController@KulkulasiKurasi')->name('KulkulasiKurasi');
      Route::get('series/peserta/{filter}/kurasi-rasa-makanan', 'DashboardKurasiController@kurasiRasaMakanan')->name('kurasi_rasa_makanan');
      Route::get('series/peserta/{filter}/kurasi-kualitas-jahitan', 'DashboardKurasiController@kurasiKualitasJahitan')->name('kurasi_kualitas_jahitan');
      Route::get('series/peserta/{filter}/kualitas-makanan', 'DashboardKurasiController@kualitasMakanan')->name('kualitas_makanan');
      Route::get('series/peserta/kriteria-kategori', 'DashboardKurasiController@kriteriaKategori')->name('kriteria-kategori');
      Route::get('series/peserta/pelaporan-kurasi-perbulan', 'DashboardKurasiController@kurasiPesertaPerbulan')->name('pelaporan_kurasi_perbulan');
      Route::get('series/peserta/pelaporan-nama-kurasi/cari', 'DashboardKurasiController@kurasiSearchNama')->name('search_nama_kurasi');
      Route::get('series/peserta/total-peserta-terkurasi/list', 'KurasiController@listPesertaTerkurasi')->name('list_peserta_terkurasi');
      Route::get('series/peserta/total-keikutsertaan-kurasi/list', 'KurasiController@keikutsertaanKurasi')->name('keikutsertaan_kurasi');
      Route::get('series/peserta/total-daftar-kurasi/list', 'KurasiController@daftarPesertaKurasi')->name('daftar_kurasi');
      Route::get('series/peserta/{filter}/kurasi-rekomendasi', 'DashboardKurasiController@kurasiRekomendasi')->name('kurasi_rekomendasi');
      Route::get('series/peserta/{filter}/table-kategori', 'DashboardKurasiController@tableKategori')->name('table_kategori');
      Route::get('kurasi/{kurasi}/peserta-terkurasi', 'DashboardKurasiController@PesertaTerkurasi')->name('terkurasi');
     
      // ekspor
      // Route::get('export/peserta/exportkatagorikurasi', 'DashboardKurasiController@exportPesertaKurasiKategori')->name('export_peserta_kurasi_kategori');
      Route::get('export/peserta/peserta-kurasi-kategori/{filter}', 'DashboardKurasiController@exportPesertaKurasiKategori')->name('export_peserta_kurasi_kategori');
      Route::get('export/peserta/peserta-kurasi-klasifikasi/{filter}', 'DashboardKurasiController@exportPesertaKurasiKlasifikasi')->name('export_peserta_kurasi_klasifikasi');
      Route::get('export/peserta/peserta-kurasi-usia/{filter}', 'DashboardKurasiController@exportPesertaKurasiUsia')->name('export_peserta_kurasi_usia');
      Route::get('export/peserta/peserta-kurasi-gender/{filter}', 'DashboardKurasiController@exportPesertaKurasiGender')->name('export_peserta_kurasi_gender');
      Route::get('export/peserta/peserta-kurasi-legalitas/{filter}', 'DashboardKurasiController@exportPesertaKurasilegalitas')->name('export_peserta_kurasi_legalitas');
      Route::get('export/peserta/peserta-kurasi-place/{filter}', 'DashboardKurasiController@exportPesertaKurasiPlace')->name('export_peserta_kurasi_place');
      Route::get('export/peserta/peserta-kurasi-kabupaten/{filter}', 'DashboardKurasiController@exportPesertaKurasiKabupaten')->name('export_peserta_kurasi_kabupaten');
      Route::get('export/peserta/peserta-kurasi-qris/{filter}', 'DashboardKurasiController@exportPesertaKurasiQris')->name('export_peserta_kurasi_qris');
      Route::get('export/peserta/kurasi-kulitas-produk/{filter}', 'DashboardKurasiController@exportKurasiKualitasProduk')->name('export-kurasi-kulitas-produk');
      Route::get('export/peserta/kurasi-branding/{filter}', 'DashboardKurasiController@exportKurasibranding')->name('export-kurasi-branding');
      Route::get('export/peserta/kurasi-ramah-lingkungan/{filter}', 'DashboardKurasiController@exportKurasiRamahLingkungan')->name('export-ramah-lingkungan');
      Route::get('export/peserta/kurasi-skala-usaha/{filter}', 'DashboardKurasiController@exportKurasiSkalaUsaha')->name('export_skala_usaha');
      Route::get('export/peserta/kurasi-pemilik-usaha/{filter}', 'DashboardKurasiController@exportKurasiPemilikUsaha')->name('export_pemilik_usaha');
      Route::get('export/peserta/kurasi-food-grade/{filter}', 'DashboardKurasiController@exportKurasiFoodGrade')->name('export_food_grade');
      Route::get('export/peserta/kurasi-kemasan-plastik/{filter}', 'DashboardKurasiController@exportKurasiKemasanPlastik')->name('export_kemasan_plastik');
      Route::get('export/peserta/kurasi-rasa-makanan/{filter}', 'DashboardKurasiController@exportKurasiRasaMakanan')->name('export_rasa_makanan');
      Route::get('export/peserta/kurasi-kualitas-jahitan/{filter}', 'DashboardKurasiController@exportKurasiKualitasJahitan')->name('export_kualitas_jahitan');
      Route::get('export/peserta/kurasi-kualitas-makanan/{filter}', 'DashboardKurasiController@exportKurasiKualitasMakanan')->name('export_kualitas_makanan');



     
    }
  );
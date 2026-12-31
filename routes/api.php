<?php

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
//PATH api/

use App\Services\WhatsappIApi;
use Illuminate\Support\Facades\Request;

Route::group(['as' => 'api.'], function () {
  Route::get('slides/index', 'Backend\SliderController@index')->name('slides.index');
  Route::get('slides-hero/index', 'Backend\SliderHeroController@index')->name('slide-hero.index');
  Route::get('slides-pelatihan/index', 'Backend\SliderPelatihanController@index')->name('slide-pelatihan.index');
  Route::get('slides-pelatihan/kategori', 'Backend\SliderPelatihanController@kategori')->name('slide-pelatihan.kategori');

  Route::get('slides-keuangan/index', 'Backend\SliderKeuanganController@index')->name('slide-keuangan.index');
  Route::get('slides-keuangan/kategori', 'Backend\SliderKeuanganController@kategori')->name('slide-keuangan.kategori');

  Route::get('slides-peserta/index', 'Backend\SliderPesertaController@index')->name('slide-peserta.index');
  Route::get('slides-kisah/index', 'Backend\SliderKisahController@index')->name('slide-kisah.index');
  Route::get('slides-kisah/all', 'Backend\SliderKisahController@all')->name('slide-kisah.all');
  Route::get('video-pemasaran/index', 'Backend\VideoPemasaranController@index')->name('video-pemasaran.index');
  Route::get('video-pemasaran/all', 'Backend\VideoPemasaranController@all')->name('video-pemasaran.all');
  Route::get('elearning/index', 'Backend\ElearningController@index')->name('elearning.index');
  Route::get('elearning/video', 'Backend\ElearningController@video')->name('elearning.video');
  Route::get('elearning/materi', 'Backend\ElearningController@materi')->name('elearning.materi');
  Route::get('elearning/index/{id}', 'Backend\ElearningController@show')->name('elearning.show');
  Route::get('kasi/index', 'Backend\KasiController@index')->name('kasi.index');
  Route::get('kasi/video', 'Backend\KasiController@video')->name('kasi.video');
  Route::get('kasi/materi', 'Backend\KasiController@materi')->name('kasi.materi');
  Route::get('kasi/index/{id}', 'Backend\KasiController@show')->name('kasi.show');
  Route::get('kolaborator/index', 'Backend\KolaboratorController@index')->name('kolaborator.index');
  Route::get('acara/index', 'Backend\AcaraController@index')->name('acara.index');
  Route::get('acara/show/{id}', 'Backend\AcaraController@show')->name('acara.show');

  Route::get('faqs/index', 'Backend\FaqController@index')->name('faqs.index');
  // Route::get('berita/index', 'Backend\PostController@index')->name('posts.index');
  Route::get('berita/fresh', 'Backend\PostController@getFreshPosts')->name('posts.fresh');
  Route::get('berita/{slug}/show', 'Backend\PostController@showBerita')->name('posts.show');
  Route::get('berita/tags', 'Backend\PostController@postTags')->name('posts.tags');
  Route::get('berita/tag/{tag}', 'Backend\PostController@indexByTag')->name('posts.indexTag');

  Route::get('berita/index', 'Frontend\FrontendController@beritaAll')->name('berita.index');
  Route::get('berita/{id}/tampilkan', 'Frontend\FrontendController@berita')->name('berita.show');
  Route::get('index/content', 'Frontend\FrontendController@allContent')->name('index.content');
  Route::get('ipunique/visitor', 'Frontend\FrontendController@ipunique')->name('ipunique.index');
  Route::get('index/testimonial', 'Frontend\FrontendController@allTestimonial')->name('index.testimonial');
  Route::get('index/feed', 'Frontend\FrontendController@igMedia')->name('index.feed-ig');

  Route::get('fasilitas-perizinan/index', 'Backend\Fasilitas\FasilitasController@index')->name('Fperizinan.index');
  Route::get('fasilitas-laporan-keuangan/{perizinan}/tampilkan-perizinan', 'Backend\Fasilitas\FasilitasController@tampilkanPerizinan')->name('Fperizinan.tampilkanPerizinan');
  Route::get('fasilitas-laporan-keuangan/frondEnd', 'Backend\Fasilitas\FasilitasLaporanKeuanganController@frontEnd')->name('Flaporankeuangan.frontEnd');

  if (config('account.can_register')) {
    // Registration Routes...
    // Route::post('register', 'Backend\Peserta\RegistrasiController@register')->name('registrasi.register_post');
    Route::post('register', 'Backend\Peserta\RegistrasiController@registerV2')->name('registrasi.register_post');
  }
  //V2
  Route::post('check-nik', 'Backend\Peserta\RegistrasiController@checkNIK')->name('registrasi.checknik');
  Route::post('check-email', 'Backend\Peserta\RegistrasiController@checkEmail')->name('registrasi.checkemail');
  Route::post('check-phone', 'Backend\Peserta\RegistrasiController@checkPhone')->name('registrasi.checkphone');
  Route::post('register-kurasi', 'Backend\Peserta\RegistrasiController@registerKurasiNonJp')->name('registrasi.register_kurasi');
  //Old
  Route::post('nik-check', 'Backend\Peserta\RegistrasiController@checkNikNotExist')->name('registrasi.check_nik');
  Route::post('nik-check-recruitment', 'Backend\Peserta\RegistrasiController@checkRecruitmentNikNotExist')->name('registrasi.check_nik_recruitment');
  Route::post('nik-check2018', 'Backend\Peserta\RegistrasiController@checkNikNotExist2018')->name('registrasi.check_nik2018');
  Route::post('nik-dki-check', 'Backend\Peserta\RegistrasiController@checkNikDki')->name('registrasi.check-nik-dki');
  Route::post('email-check', 'Backend\Peserta\RegistrasiController@checkEmailNotExist')->name('registrasi.check-email');
  Route::post('phone-check', 'Backend\Peserta\RegistrasiController@checkPhoneNotExist')->name('registrasi.check-phone');
  Route::post('registrasi-seleksi-pendamping/{seleksi}', 'Backend\Peserta\RegistrasiController@registrasiSeleksiPendamping')->name('registrasi.seleksi_pendamping');
  Route::get('kelompok-sasaran/all', 'Backend\Referensi\KelompokSasaranController@all')->name('kelompok-sasaran.all');
  Route::get('kelompok-sasaran/{id}', 'Backend\Referensi\KelompokSasaranController@byId')->name('kelompok-sasaran.by_id');
  Route::get('setingan/{config?}', 'Backend\ConfigController@pkt')->name('config.pkt');
  Route::get('jenis-pelatihan/search-all', 'Backend\Referensi\JenisPelatihanController@searchAll')->name('jenis-pelatihan.search_all');
  Route::get('jenis-usaha/search-all', 'Backend\Referensi\JenisUsahaController@searchAll')->name('jenis-usaha.search_all');
  Route::get('jenis-perizinan/search-all', 'Backend\Referensi\JenisPerizinanController@searchAll')->name('jenis-perizinan.search_all');
  Route::get('skpd/search-all', 'Backend\Referensi\SkpdController@searchAll')->name('skpd.search_all');
  Route::get('skpd/search-nondisnaker', 'Backend\Referensi\SkpdController@searchNonDisnaker')->name('skpd.search_nondisnaker');
  Route::get('kodepos/search-all', 'Backend\Referensi\KodePosController@searchAll')->name('kodepos.search_all');
  Route::get('rekrutmen-seleksi/published', 'Backend\Rekrutmen\RekrutmenSeleksiController@listPublished')->name('rekrutmen-seleksi.list-published');
  Route::get('rekrutmen-seleksi/show/{record}', 'Backend\Rekrutmen\RekrutmenSeleksiController@show')->name('rekrutmen-seleksi.show');

  Route::get('skpd/search-active', 'Backend\Referensi\SkpdController@searchActive')->name('skpd.search');
  Route::get('skpd/search-new', 'Backend\Referensi\SkpdController@searchNew')->name('skpd.search-new');
  Route::get('skpd/search-group', 'Backend\Referensi\SkpdController@searchGroup')->name('skpd.search-group');
  Route::get('skpd/{skpd}/search-skpd', 'Backend\Referensi\SkpdController@searchSkpd')->name('skpd.search-skpd');

  Route::get('ptsp-nik/{nik}', 'Backend\PtspController@getPerijinanByNik')->name('ptsp.nik');
  Route::get('ptsp-nik/{nik}/get', 'Backend\PtspController@getPerijinanLocalByNik')->name('ptsp.nik.local');


  //chart dashboard
  Route::get('series/peserta/by-tahapan', 'Frontend\DashboardController@byTahapan')->name('dashboard.peserta_by_tahapan');
  Route::get('series/peserta/by-tahapan-tahun/{tahun}', 'Frontend\DashboardController@byTahapanTahun')->name('dashboard.peserta_by_tahapan_tahun');
  Route::get('series/peserta/by-tahapan-tahun-v2/{tahun}', 'Frontend\DashboardController@byTahapanV2')->name('dashboard.peserta_by_tahapan_tahun');
  Route::get('series/peserta/by-kelompok-sasaran', 'Frontend\DashboardController@byKelompokSasaran')->name('dashboard.peserta_by_kelompok_sasaran');
  Route::get('series/peserta/by-skpd/{limit?}', 'Frontend\DashboardController@bySkpd')->name('dashboard.peserta_by_skpd');
  Route::get('series/peserta/by-ukpd/{skpd}', 'Frontend\DashboardController@byUkpd')->name('dashboard.peserta_by_ukpd');
  Route::get('series/peserta/by-gender', 'Frontend\DashboardController@byGender')->name('dashboard.peserta_by_gender');
  Route::get('pivot/peserta/by-ukpd/{skpd}', 'Frontend\DashboardController@pivotUkpd')->name('dashboard.peserta_pivot_ukpd');
  Route::get('pivot/peserta/by-wilayah/{jenis?}', 'Frontend\DashboardController@pivotWilayah')->name('dashboard.peserta_pivot_wilayah');
  Route::get('data/kelompok-sasaran', 'Frontend\DashboardController@kelompokSasaran')->name('dashboard.data_kelompok_sasaran');
  Route::get('data/tahapan/{kelompok_sasaran}', 'Frontend\DashboardController@tahapanKelompokSasaran')->name('dashboard.tahapan_kelompok_sasaran');

  Route::get('katalog/index', 'Frontend\KatalogProdukController@list')->name('katalog.index');
  Route::get('katalog/{skpd}/skpd', 'Frontend\KatalogProdukController@katalogListSkpd')->name('katalog.skpd');
  Route::get('katalog/search', 'Frontend\KatalogProdukController@search')->name('katalog.search');
  Route::get('katalog/produk/{id}', 'Frontend\KatalogProdukController@show')->name('katalog.show');
  Route::get('katalog/category', 'Backend\Referensi\JenisUsahaController@index')->name('category.all');
  Route::get('katalog/category-show', 'Backend\KategoriPilihanController@all')->name('category-show.all');
  Route::get('katalog-produk/index', 'Frontend\ProdukUsahaController@all')->name('katalog-produk.all');
  Route::get('show-produk/{id}', 'Frontend\ProdukUsahaController@single')->name('katalog-produk.single');
  Route::get('banner-pemasaran/all', 'Backend\BannerPemasaranController@all')->name('banner-pemasaran.all');
  Route::get('kategori/all-category', 'Frontend\FrontendController@category')->name('kategori.all');
  Route::get('inkubasi-usaha/index', 'Backend\Referensi\InkubasiUsahaController@index')->name('inkubasi-usah.index');
  Route::get('peserta/{peserta}/show-by-nik', 'Backend\Peserta\PesertaController@showMinimumByNik')->name('peserta.show-by-nik');
  Route::post('testimonial/submit', 'Backend\TestimonialController@storeFrontend')->name('testimonial.submit');

  //user
  // Route::get('userlogin', 'Frontend\LoginController2@loginApi');
  Route::post('userlogin', 'Frontend\LoginController2@loginApi');
  Route::post('loginNotif', 'Frontend\LoginController2@loginNotif');
  Route::post('loginNotif/pendamping', 'Frontend\LoginController2@loginAPiPendamping');
  // Route::post('loginNotif/credential', 'Frontend\LoginController2@credentialsHash');
  // Route::post('loginNotif/notifLogin', 'Frontend\LoginController2@notifLogin');

  // public routes
  //POST api/login
  Route::post('/login', 'Api\AuthController@login')->name('login.app');

  Route::get('get-peserta/{id}', 'Backend\Peserta\PesertaController@trackingByQr')->name('get-peserta');
  Route::get('get-peserta/kurasi/{id}', 'Backend\Peserta\PesertaController@trackingByQrKurasi')->name('get-peserta-kurasi');
  Route::get('contact/index', 'Backend\ContactController@index')->name('contact.index');

  //Hubungi Kami
  Route::get('hubungikami/index', 'Backend\HubungiKamiController@index')->name('hubungikami.index');
  Route::post('hubungikami/post', 'Backend\HubungiKamiController@store')->name('hubungikami.store');

  //jumlah peserta jakpreneur
  Route::get('peserta/index', 'Frontend\PesertaController@pesertaAll')->name('peserta.index');

  Route::get('pelatihan-kolaborator/search-ksbb', 'Backend\PltKolaboratorController@searchWithKsbb')->name('kolaborator.search-ksbb');
  // Route::get('pelatihan-kolaborator/search-ksbb2', 'Backend\PltKolaboratorController@searchWithKsbb2')->name('kolaborator.search-ksbb2');
  Route::get('pelatihan-kolaborator/search-kolaborasi', 'Backend\PltKolaboratorController@searchIdxExceptKsbb')->name('kolaborator.all');

  // pelatihan apbd
  Route::get('pelatihan-apbd/search-apbd', 'Backend\Referensi\PelatihanController@searchApbd')->name('pelatihan-apbd.all');

  Route::get('banner/{banner}/index', 'Backend\BannerController@index')->name('banner.index');

  //reference kota
  Route::get('provinsi/search-all', 'Backend\Referensi\ProvinsiController@searchAll')->name('provinsi.search_all');
  Route::get('kabupaten/search-all/{prov?}', 'Backend\Referensi\KabupatenController@searchAll')->name('kabupaten.search_all');
  Route::get('kecamatan/search-all/{kab?}', 'Backend\Referensi\KecamatanController@searchAll')->name('kecamatan.search_all');
  Route::get('kelurahan/search-all/{kec?}', 'Backend\Referensi\KelurahanController@searchAll')->name('kelurahan.search_all');
  Route::get('kelurahan/search-by-name/{name?}', 'Backend\Referensi\KelurahanController@searchByName')->name('kelurahan.search_byname');

  Route::get('kecamatan/all/{kab?}', 'Backend\Referensi\KecamatanController@allV2')->name('kecamatan.allV2');
  Route::get('kabupaten/all/{kec?}', 'Backend\Referensi\KabupatenController@allV2')->name('kabupaten.allV2');

  //reference pekerjaan
  Route::get('pekerjaan/search-all', 'Backend\Referensi\PekerjaanController@searchAll')->name('pekerjaan.search_all');

  //page acara
  Route::get('acara/by-month', 'Frontend\AcaraController@acaraByMonth')->name('acara.by_month');
  Route::get('acara/by-month1', 'Frontend\AcaraController@acaraByMonth1')->name('acara.by_month1');
  Route::get('acara/by-year', 'Frontend\AcaraController@acaraByYear')->name('acara.by_year');
  Route::get('acara/{id}/detail', 'Frontend\AcaraController@showAcara')->name('acara.show-detail');
  Route::get('pelatihan/{id}/detail', 'Frontend\AcaraController@pelatihanDetail')->name('pelatihan.pelatihan-detail');
  Route::get('acara/{thbl}/fe-by-month', 'Frontend\AcaraController@feAcaraByMonth')->name('acara.fe_by_month');
  Route::get('acara/{thbl}/pelatihan-by-month', 'Frontend\AcaraController@fePelatihanByMonth')->name('acara.pelatihan_by_month');
  Route::get('acara/upcoming', 'Frontend\AcaraController@upcomingEvent')->name('acara.upcoming');
  Route::get('acara/upcoming/pelatihan', 'Frontend\AcaraController@upcomingPelatihans')->name('acara.upcoming-pelatihan');

  //Page ELearning
  Route::get('elearning/index', 'Frontend\ElearningController@elearningIndex')->name('elearning.index');
  Route::get('elearning/by-month', 'Frontend\ElearningController@elearningByMonth')->name('elearning.by_month');
  Route::get('elearning/by-year', 'Frontend\ElearningController@elearningByYear')->name('elearning.by_year');
  Route::get('elearning/{id}/detail', 'Frontend\ElearningController@showElearning')->name('elearning.show-detail');
  Route::get('elearning/related', 'Frontend\ElearningController@elearningRelated')->name('elearning.related');

  Route::get('kasi/index', 'Frontend\KasiController@kasiIndex')->name('kasi.index');
  Route::get('kasi/by-month', 'Frontend\KasiController@kasiByMonth')->name('kasi.by_month');
  Route::get('kasi/by-year', 'Frontend\KasiController@kasiByYear')->name('kasi.by_year');
  Route::get('kasi/{id}/detail', 'Frontend\KasiController@showKasi')->name('kasi.show-detail');
  Route::get('kasi/related', 'Frontend\KasiController@kasiRelated')->name('kasi.related');

 //page detail toko
  Route::get('store/{id}/detail', 'Frontend\StoreController@getDetailToko')->name('store.detail');

  Route::post('validate-email', 'User\AccountController@validateMail')->name('account.validate-email');
  Route::post('send-otp/whatsapp/click', 'Backend\Peserta\OTPController@clickWhatsappOTP')->name('click.whatsapp-otp');
  Route::post('send-otp/whatsapp/test/{ponsel}', 'Backend\Peserta\OTPController@tesWhatsapp')->name('whatsapp.test');

  Route::post('send-otp/whatsapp', 'Backend\Peserta\OTPController@whatsappOTP')->name('otp.whatsapp');
  Route::get('verify-otp/whatsapp/{ponsel}/{token}', 'Backend\Peserta\OTPController@whatsappOTPVerify')->name('otp.verify.whatsapp');
  Route::get('verify-otp/whatsapp/{nik}/{ponsel}/{token}', 'Backend\Peserta\OTPController@whatsappOTPVerifyLogin')->name('otp.verify.whatsappLogin');
  Route::post('send-notif-pemasaran/whatsapp', 'Backend\Peserta\OTPController@notifPemasaran')->name('notif.whatsapp');

  Route::get('verify-otp/manual/{ponsel}', 'Backend\Peserta\OTPController@manualOTPVerify')->name('otp.verify.manual');

  Route::get('wa-otp-test/{number}', function (Request $request, $number) {
    $wa = new \App\Services\WhatsappApi();
    $otp = random_int(100000, 999999);
    $post = [
      'phone' => $number,
      'message' => 'Your OTP IS : *' . $otp . '*.',
      'spintax' => true
    ];
    $wa->sendMessage($post);

    if ($wa) {
      return response()->json(["valid" => true, "message" => "Success Send OTP"]);
    } else {
      return response()->json(["valid" => false, "message" => "Error"]);
    }
  });

  Route::post('peserta/rencana-usaha', 'Backend\Peserta\ReaktivasiController@rencanaUsaha')->name('reaktivasi.rencana_usaha');
  Route::post('check/reaktivasi', 'Backend\Peserta\ReaktivasiController@checkReaktivasi')->name('reaktivasi.check');
  Route::post('update/reaktivasi', 'Backend\Peserta\ReaktivasiController@updateReaktivasi')->name('reaktivasi.update');

  Route::get('update/form-reaktivasi/{user_id}', 'Backend\Peserta\ReaktivasiController@updateFormReaktivasi')->name('reaktivasi.update_form');
  Route::get('check/data/{username}/{ponsel}', 'Backend\Peserta\ReaktivasiController@checkDataReaktivasi')->name('reaktivasi.check.data');
  // Route::get('check/data/{user_id}', 'Backend\Peserta\ReaktivasiController@checkFormReaktivasi')->name('reaktivasi.form-check');
  Route::get('update/data/{username}/{ponsel}/{nopassword?}', 'Backend\Peserta\ReaktivasiController@updateDataReaktivasi')->name('reaktivasi.update.data');
  // Route::get('check/pendamping/{user_id}', 'Backend\Peserta\ReaktivasiController@checkPendampingExist')->name('reaktivasi.check-pendamping');

  // // Reaktivasi dengan email
  // Route::get('check/data/{username}/{ponsel}/{email}', 'Backend\Peserta\ReaktivasiController@checkDataReaktivasiEmail')->name('reaktivasi-email.check.data');
  // Route::post('update/reaktivasi/email', 'Backend\Peserta\ReaktivasiController@updateReaktivasiEmail')->name('reaktivasi-email.update');
  // // otp email
  // Route::post('send-otp/email', 'Backend\Peserta\OTPEmailController@emailOTP')->name('otp.email');

  Route::get('profil/usaha/{user_id}', 'Backend\Peserta\V2\ProfilPesertaController@getProfilUsaha')->name('profilusaha.get');
  Route::get('profil/usaha/all/{user_id}', 'Backend\Peserta\V2\ProfilPesertaController@getAllProfilUsaha')->name('profilusaha.get-all');
  Route::post('profil/usaha/{user_id}/update', 'Backend\Peserta\V2\ProfilPesertaController@updateProfilUsaha')->name('profilusaha.update');
  Route::get('profil/usaha/{user_id}/{id_profil_usaha}', 'Backend\Peserta\V2\ProfilPesertaController@getDetailProfilUsaha')->name('profilusaha.detail');

  Route::get('profil/peserta/{user_id}', 'Backend\Peserta\V2\ProfilPesertaController@getProfilPeserta')->name('profilpeserta.get');
  Route::patch('profil/peserta/{user_id}/update', 'Backend\Peserta\V2\ProfilPesertaController@updateProfilPeserta')->name('profilpeserta.update');

  Route::get('penghargaan/usaha/{user_id}', 'Backend\Peserta\V2\ProfilPesertaController@getPenghargaanUsaha')->name('penghargaanusaha.get');
  Route::post('penghargaan/usaha/{user_id}/store', 'Backend\Peserta\V2\ProfilPesertaController@storePenghargaanUsaha')->name('penghargaanusaha.store');

  Route::get('pelatihan/usaha/{user_id}', 'Backend\Peserta\V2\ProfilPesertaController@getPelatihanUsaha')->name('pelatihanusaha.get');

  Route::get('kasatpel/get-kasatpel-skpd', 'Backend\KasatpelController@getKasatpelSkpd')->name('kasatpel.getKasatpelSkpd');
  Route::get('wilayah-pendamping/show', 'PilihWilayahPendampings\PilihWilayahPendampingController@show')->name('wilayah-pendamping.show');
  Route::post('get-ukm', 'Api\PusdiklatController@getUkm');
  Route::post('get-pendamping', 'Api\PusdiklatController@getPendamping');
  Route::get('kbli/search', [App\Http\Controllers\Kblis\KbliController::class, 'search'])->name('kbli.search');
  Route::post('profil/usaha/{id}/update-by-id', 'Backend\Peserta\V2\ProfilPesertaController@updateProfilUsahaById')->name('profilusaha.update-by-id');
  Route::get('profil/usaha/{idProfilUsaha}/{nama_produk}/delete-product', 'Backend\Peserta\V2\ProfilPesertaController@deleteProductUsahaById')->name('produkUsaha.delete-by-id');

  // maintenance
  // Route::get('/maintenance/list-kasatpel', 'Backend\MaintenanceController@listKasatpel')->name('listkasatpel');
  Route::post('/maintenance/update/pendamping', 'Backend\MaintenanceController@updatePendamping')->name('maintenance.pendamping');
  Route::post('/maintenance/update/wilayah-pendamping', 'Backend\MaintenanceController@updateWilayahPendamping')->name('maintenance.wilayah-pendamping');
  Route::post('/maintenance/update/ganti-skpd', 'Backend\MaintenanceController@updateGantiSKpd')->name('maintenance.ganti-skpd');
  Route::get('/maintenance/click-otp/whatsapp', 'Backend\MaintenanceController@search')->name('otp-click.search');
  Route::get('/maintenance/click-otp/counting', 'Backend\MaintenanceController@counting')->name('otp-click.counting');
  Route::get('/maintenance/get/data-skpd', 'Backend\MaintenanceController@getSkpd')->name('get-skpd.wilayah');

  Route::post('check/pengajuan-sertifikasi', 'Backend\Sertifikasi\FacilityController@checkPengajuan')->name('pengajuan.check');
  Route::post('check/pengajuan-qris', 'Backend\Event\EventPesertaController@checkQris')->name('qrisPeserta.check');
  Route::post('check/kuota-sertifikasi', 'Backend\Sertifikasi\FacilityController@checkKuota')->name('cekKuota.check');
  // Route::resource('main-pendamping', 'Backend\MaintenanceController', [
    //   'only' => ['store', 'update', 'destroy']
    // ]);

  });

//API for Mobile Apps version 1.0
//PATH api/v1
Route::group([
  'prefix' => 'v1',
  'as' => 'app.',
  'middleware' => ['auth:api']
], function () {

  //include any mobile app route
  include_route_files(__DIR__ . '/apps/v1');
});

// api for disnaker
Route::group([
  'middleware' => ['basic.auth']
], function () {

  //include any mobile app route
  include_route_files(__DIR__ . '/apps');
});


//Route Galeri Jenis Usaha untuk Tampilan Sebelum Daftar
Route::namespace('JenisUsahas')->group(function () {

  Route::prefix('jenisusahas')->group(function () {
    Route::get('/', 'JenisUsahaController@index');
    Route::get('search', 'JenisUsahaController@search');
  });
});

Route::namespace('GaleriJenisUsahas')->group(function () {

  Route::prefix('galerijenisusahas')->group(function () {
    Route::get('/index', 'GaleriJenisUsahaController@index');
    Route::post('/create-galeri-jenisusaha', 'GaleriJenisUsahaController@store');
  });
});

//Route Informasi Web untuk Tampilan Sebelum Daftar
Route::namespace('InformasiWebs')->group(function () {

  Route::prefix('informasiwebs')->group(function () {
    Route::get('/index', 'InformasiWebController@index');
    Route::post('/create-informasi-web', 'InformasiWebController@store');
  });
});

//Route KBLI untuk Tampilan Sebelum Daftar
Route::namespace('Kblis')->group(function () {

  Route::prefix('kblis')->group(function () {
    Route::get('/index', 'KbliController@index');
    // Route::post('/create-informasi-web', 'InformasiWebController@store');
  });
});

//Route KBLI Jenis Usahauntuk Tampilan Sebelum Daftar
Route::namespace('KbliJenisUsahas')->group(function () {

  Route::prefix('kblijenisusahas')->group(function () {
    Route::get('/index', 'KbliJenisUsahaController@indexFrontend');
    Route::get('/get-jenis-usaha-kbli', 'KbliJenisUsahaController@getJenisUsahaKbli');
    Route::post('/create-kbli-jenisusaha', 'KbliJenisUsahaController@store');
    // Route::post('/create-informasi-web', 'InformasiWebController@store');
  });
});

//Route SKPD
Route::namespace('Skpds')->group(function () {
  Route::prefix('skpds')->group(function () {
    Route::get('/index', 'SkpdController@index');
  });
});

//Route Pilih Wilayah Pendamping untuk Tampilan Sebelum Daftar
Route::namespace('PilihWilayahPendampings')->group(function () {

  Route::prefix('pilihwilayahpendampings')->group(function () {
    Route::get('/index', 'pilihwilayahpendampingController@index');
    Route::post('/create-wilayah-pendamping', 'pilihwilayahpendampingController@store');
    // Route::post('/create-informasi-web', 'InformasiWebController@store');
  });
});

//Route Pilih Jenis Usaha untuk Tampilan Sebelum Daftar
Route::namespace('Pilihjenisusahas')->group(function () {

  Route::prefix('pilihjenisusahas')->group(function () {
    Route::get('/index', 'PilihJenisUsahaController@index');
    Route::post('/create-pilih-jenisusaha', 'PilihJenisUsahaController@store');
    // Route::post('/create-informasi-web', 'InformasiWebController@store');
  });
});

//Route Pilih SKPD untuk Tampilan Sebelum Daftar
Route::namespace('PilihSkpds')->group(function () {

  Route::prefix('pilihskpds')->group(function () {
    Route::get('/index', 'PilihSkpdController@index');
    Route::post('/create-pilih-skpd', 'PilihSkpdController@store');
    // Route::post('/create-informasi-web', 'InformasiWebController@store');
  });

});

// Route get data cabang bank DKI
Route::prefix('cabangbankdki')->group(function () {
  Route::get('/', 'Api\CabangBankDkiController')->name('api.getDataCabangDKI');
});
Route::get('/pemodalan/get-status', 'Backend\PesertaPemodalanIntegrasiController@getStatusPemodalan')->name('api.pemodalan.getstatus');
Route::post('/pemodalan/update-status', 'Backend\PesertaPemodalanIntegrasiController@updateStatusPemodalan')->name('api.pemodalan.updatestatus');
Route::get('/global/jenis-usaha/{only?}', 'PilihJenisUsahas\PilihJenisUsahaController@getJenisUsaha')->name('api.global.jenisusaha');
Route::get('/global/jenis-usaha-v2', 'PilihJenisUsahas\PilihJenisUsahaController@getJenisUsahaV2')->name('api.global.jenis-usaha-v2');
Route::get('/global/jenis-usaha-skpd/{only?}', 'PilihJenisUsahas\PilihJenisUsahaController@getJenisUsahaSkpd')->name('api.global.jenis-usaha-skpd');
Route::get('/reaktivasi/get-user', 'Backend\Peserta\ReaktivasiController@getDataUserRekativasi')->name('api.reaktivasi.get');
Route::get('/userjenisusaha/get', 'Backend\Peserta\ReaktivasiController@getDataUserJenisUsaha')->name('api.jenisusaha.get');
//QRIS
Route::post('/qris-reference/{action}', 'Backend\Peserta\UsersQrisController@getReference');
Route::get('/qris/mapping-jenis-usaha-status', 'Backend\Peserta\UsersQrisController@getBussinesTypeStatusMapping');
Route::post('/qris/store', 'Backend\Peserta\UsersQrisController@store')->name('api.qris.store');
Route::post('/qris/update', 'Backend\Peserta\UsersQrisController@update')->name('api.qris.update');
Route::post('/qris/check-status', 'Backend\Peserta\UsersQrisController@checkStatus')->name('api.qris.check-status');
Route::get('/qris/get-existing', 'Backend\Peserta\UsersQrisController@getExisting')->name('api.qris.get-existing');
Route::post('/qris/store-existing', 'Backend\Peserta\UsersQrisController@sinkronisasiExisting')->name('api.qris.store-existing');

Route::post('/qris/store-qris', 'Backend\Peserta\UsersQrisController@storeqris')->name('storeQris');
//Route::post('qris/store-qris', 'UsersQrisController@storeqris')->name('storeQris');
//SERTIFIKASI
// Route::post('/qris/profilusaha', 'Backend\Peserta\UsersQrisController@checkProfilUsaha')->name('profilusaha.check');
// Route::get('/qris/data/{username}/{ponsel}', 'Backend\Peserta\UsersQrisController@checkDataProfilUsaha')->name('profilusaha.check.data');

Route::get('sertifikasi/halal/{idSertifikasi}', 'Backend\Sertifikasi\FacilityController@getDetailPengumuman')->name('sertifikasi.halal');
Route::get('sertifikasi/get-status-pengajuan/{id}', 'Backend\Sertifikasi\FacilityController@getStatusPengajuan')->name('sertifikasi.getstatusPengajuan');


// api for mobile
// pemasaran event
Route::get('peserta/pemasaran-event/list-akan', 'Backend\Event\EventPesertaController@getEventAkan')->name('peserta.pemasaran-event.list-akan');
Route::get('peserta/pemasaran-event/list-verifikasi/{peserta_id}', 'Backend\Event\EventPesertaController@getEventSudah')->name('peserta.pemasaran-event.verifikasi');

// kurasi
Route::get('peserta/kurasi/list-akan', 'Backend\Kurasi\KurasiPesertaController@getKurasiAkan')->name('peserta.kurasi.list-akan');
Route::get('peserta/kurasi/list-verifikasi-ikutserta', 'Backend\Kurasi\KurasiPesertaController@listVerifikasiKeikutsertaan')->name('peserta.kurasi.list-verifikasi');
Route::get('peserta/kurasi/{peserta}/history', 'Backend\Kurasi\KurasiPesertaController@historyKurasi')->name('peserta.kurasi.list-histori');
Route::get('peserta/kurasi/{peserta}/produk-peserta', 'Backend\Kurasi\KurasiPesertaController@getProdukPeserta')->name('peserta.kurasi.produk-peserta');
Route::get('peserta/kurasi/{peserta}/{kurasi}/produk-peserta-kurasi', 'Backend\Kurasi\KurasiPesertaController@getProdukPesertaKurasi')->name('peserta.kurasi.produk-peserta-kurasi');
Route::post('peserta/kurasi/{peserta}/save', 'Backend\Kurasi\KurasiPesertaController@store')->name('peserta.kurasi.daftar');

// pelatihan
Route::get('peserta/pelatihan-apbd/list-akan/{peserta_id}', 'Backend\Peserta\PesertaPelatihanController@getPelatihanAktif')->name('peserta.pelatihan-apdb.list-akan');
Route::get('peserta/pelatihan-apbd/list-sudah/{peserta_id}', 'Backend\Peserta\PesertaPelatihanController@getPelatihanSudah')->name('peserta.pelatihan-apdb.list-sudah');
Route::post('peserta/pelatihan-apbd/mendaftar-apbd', 'Backend\Peserta\PesertaPelatihanController@mendaftarPelatihanApbd')->name('peserta.pelatihan-apdb.mendaptar');
Route::get('peserta/pelatihan-kolaborators/list-akan', 'Backend\Peserta\PesertaPltKolaboratorsController@getPelatihanAkan')->name('peserta.pelatihan-kolaborators.list-akan');
Route::get('peserta/pelatihan-kolaborators/list-sudah/{peserta_id}', 'Backend\Peserta\PesertaPltKolaboratorsController@getPelatihanSudah')->name('peserta.pelatihan-kolaborators.list-sudah');
Route::post('peserta/pelatihan-kolaborators/mendaftar-pelatihan', 'Backend\Peserta\PesertaPltKolaboratorsController@mendaftarPelatihan')->name('peserta.pelatihan-kolaborators.mendaftar');

Route::post('peserta/login', 'Api\Mobile\AuthController@login')->name('loginMobile.app');

Route::post('pemodalan-usaha-integrasi/process', 'Backend\PesertaPemodalanIntegrasiController@processPemodalanBankDki')->name('process');

// Route::get('mapping/kode_kbli', 'Backend\MaintenanceController@kodeKbli')->name('kode');

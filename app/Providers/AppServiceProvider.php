<?php

namespace App\Providers;

use App\Models\Post;
use App\Models\User;
use App\Repositories\Contracts\FacilityRepository;
use App\Repositories\Contracts\PelatihanWuibPendampingRepository;
use App\Repositories\Contracts\WuibRepository;
use App\Repositories\EloquentFacilityRepository;
use App\Repositories\EloquentPelatihanWuibPendampingRepository;
use App\Repositories\EloquentWuibRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\URL;
use App\Models\PesertaPraProfilUsaha;
use Laravel\Dusk\DuskServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use App\Repositories\EloquentFaqRepository;
use App\Repositories\EloquentKpiRepository;
use App\Repositories\EloquentTagRepository;

use App\Repositories\EloquentMetaRepository;
use App\Repositories\EloquentPostRepository;
use App\Repositories\EloquentRoleRepository;
use App\Repositories\EloquentSkpdRepository;
use App\Repositories\EloquentUserRepository;
use App\Repositories\Contracts\FaqRepository;
use App\Repositories\Contracts\KpiRepository;
use App\Repositories\Contracts\TagRepository;
use App\Repositories\EloquentAcaraRepository;
use App\Repositories\Contracts\MetaRepository;
use App\Repositories\Contracts\PostRepository;
use App\Repositories\Contracts\RoleRepository;
use App\Repositories\Contracts\SkpdRepository;
use App\Repositories\Contracts\UserRepository;
use App\Repositories\EloquentBannerRepository;
use App\Repositories\EloquentBeritaRepository;
use App\Repositories\EloquentEventsRepository;
use App\Repositories\EloquentKurasiRepository;
use App\Repositories\EloquentSliderRepository;
use App\Repositories\EloquentTargetRepository;
use App\Repositories\Contracts\AcaraRepository;
use App\Repositories\EloquentAccountRepository;
use App\Repositories\EloquentContactRepository;
use App\Repositories\EloquentRefKbliRepository;
use App\Repositories\EloquentTahapanRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Repositories\Contracts\BannerRepository;
use App\Repositories\Contracts\BeritaRepository;
use App\Repositories\Contracts\EventsRepository;
use App\Repositories\Contracts\KurasiRepository;
use App\Repositories\Contracts\SliderRepository;
use App\Repositories\Contracts\TargetRepository;
use App\Repositories\EloquentProvinsiRepository;
use App\Repositories\Contracts\AccountRepository;
use App\Repositories\Contracts\ContactRepository;
use App\Repositories\Contracts\RefKbliRepository;
use App\Repositories\Contracts\TahapanRepository;
use App\Repositories\EloquentElearningRepository;
use App\Repositories\EloquentKasiRepository;
use App\Repositories\EloquentFasilitasRepository;
use App\Repositories\EloquentKabupatenRepository;
use App\Repositories\EloquentKecamatanRepository;
use App\Repositories\EloquentKelurahanRepository;
use App\Repositories\EloquentPekerjaanRepository;
use App\Repositories\EloquentPelatihanRepository;
use App\Repositories\EloquentPesertaKurasiNonJakpreRepository;
use App\Repositories\EloquentProfilBpkRepository;
use App\Repositories\EloquentUsersQrisRepository;
use App\Repositories\Contracts\ProvinsiRepository;
use App\Repositories\EloquentJenisUsahaRepository;
use App\Repositories\EloquentSliderHeroRepository;
use App\Repositories\EloquentSliderPelatihanRepository;
use App\Repositories\EloquentSliderPelatihanKategoriRepository;
use App\Repositories\EloquentSliderKeuanganRepository;
use App\Repositories\EloquentSliderKeuanganKategoriRepository;
use App\Services\HashIdsSubscriptionCodeGenerator;
use App\Repositories\Contracts\ElearningRepository;
use App\Repositories\Contracts\KasiRepository;
use App\Repositories\Contracts\FasilitasRepository;
use App\Repositories\Contracts\KabupatenRepository;
use App\Repositories\Contracts\KecamatanRepository;
use App\Repositories\Contracts\KelurahanRepository;
use App\Repositories\Contracts\PekerjaanRepository;
use App\Repositories\Contracts\PelatihanRepository;
use App\Repositories\Contracts\ProfilBpkRepository;
use App\Repositories\Contracts\PesertaKurasiNonJakpreRepository;
use App\Repositories\Contracts\UsersQrisRepository;
use App\Repositories\EloquentHubungiKamiRepository;
use App\Repositories\EloquentKolaboratorRepository;
use App\Repositories\EloquentProfilAdminRepository;
use App\Repositories\EloquentRedirectionRepository;
use App\Repositories\EloquentSliderKisahRepository;
use App\Repositories\EloquentVideoPemasaranRepository;
use App\Repositories\EloquentTestimonialRepository;
use App\Repositories\Contracts\JenisUsahaRepository;
use App\Repositories\Contracts\SliderHeroRepository;
use App\Repositories\Contracts\SliderPelatihanRepository;
use App\Repositories\Contracts\SliderPelatihanKategoriRepository;
use App\Repositories\Contracts\SliderKeuanganRepository;
use App\Repositories\Contracts\SliderKeuanganKategoriRepository;
use App\Repositories\EloquentEventPesertaRepository;
use App\Repositories\EloquentJenisDokumenRepository;
use App\Repositories\EloquentKatalogUsahaRepository;
use App\Repositories\EloquentKegiatanSikdRepository;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Repositories\Contracts\HubungiKamiRepository;
use App\Repositories\Contracts\KolaboratorRepository;
use App\Repositories\Contracts\ProfilAdminRepository;
use App\Repositories\Contracts\RedirectionRepository;
use App\Repositories\Contracts\SliderKisahRepository;
use App\Repositories\Contracts\VideoPemasaranRepository;
use App\Repositories\Contracts\TestimonialRepository;
use App\Repositories\EloquentInkubasiUsahaRepository;
use App\Repositories\EloquentKpiPertanyaanRepository;
use App\Repositories\EloquentKurasiPesertaRepository;
use App\Repositories\EloquentPenyelenggaraRepository;
use App\Repositories\EloquentPesertaPraPktRepository;
use App\Repositories\EloquentProfilPesertaRepository;
use App\Repositories\EloquentSliderPesertaRepository;
use App\Repositories\EloquentTahapanMundurRepository;
use App\Repositories\Contracts\EventPesertaRepository;
use App\Repositories\Contracts\JenisDokumenRepository;
use App\Repositories\Contracts\KatalogUsahaRepository;
use App\Repositories\Contracts\KegiatanSikdRepository;
use App\Repositories\EloquentJenisPelatihanRepository;
use App\Repositories\EloquentJenisPerizinanRepository;
use App\Repositories\EloquentKbliJenisUsahaRepository;
use App\Repositories\EloquentPesertaDokumenRepository;
use App\Repositories\EloquentPesertaTahapanRepository;
use App\Repositories\EloquentPltKolaboratorRepository;
use App\Repositories\EloquentProfilKasatpelRepository;
use App\Repositories\EloquentTahapanSeleksiRepository;
use App\Repositories\Contracts\InkubasiUsahaRepository;
use App\Repositories\Contracts\KpiPertanyaanRepository;
use App\Repositories\Contracts\KurasiPesertaRepository;
use App\Repositories\Contracts\PenyelenggaraRepository;
use App\Repositories\Contracts\PesertaPraPktRepository;
use App\Repositories\Contracts\ProfilPesertaRepository;
use App\Repositories\Contracts\SliderPesertaRepository;
use App\Repositories\Contracts\TahapanMundurRepository;
use App\Repositories\EloquentBannerPemasaranRepository;
use App\Repositories\EloquentKatalogUsahaPraRepository;
use App\Repositories\EloquentKategoriPilihanRepository;
use App\Repositories\EloquentKelompokSasaranRepository;
use App\Repositories\EloquentPelatihanMundurRepository;
use App\Repositories\EloquentProfilAdminPtspRepository;
use App\Repositories\EloquentProfilAdminUmkmRepository;
use App\Repositories\EloquentUserProfilUsahaRepository;
use App\Repositories\Contracts\JenisPelatihanRepository;
use App\Repositories\Contracts\JenisPerizinanRepository;
use App\Repositories\Contracts\KbliJenisUsahaRepository;
use App\Repositories\Contracts\PesertaDokumenRepository;
use App\Repositories\Contracts\PesertaTahapanRepository;
use App\Repositories\Contracts\PltKolaboratorRepository;
use App\Repositories\Contracts\ProfilKasatpelRepository;
use App\Repositories\Contracts\TahapanSeleksiRepository;
use App\Repositories\EloquentAktifitasTahapanRepository;
use App\Repositories\EloquentEventStakeholderRepository;
use App\Repositories\EloquentKategoriNonAktifRepository;
use App\Repositories\EloquentPelatihanDokumenRepository;
use App\Repositories\EloquentPesertaPemasaranRepository;
use App\Repositories\EloquentPesertaPemodalanRepository;
use App\Repositories\EloquentPesertaPerizinanRepository;
use App\Repositories\EloquentProfilPendampingRepository;
use App\Repositories\EloquentRekrutmenSeleksiRepository;
use App\Repositories\EloquentRekrutmenTahapanRepository;
use App\Repositories\Contracts\BannerPemasaranRepository;
use App\Repositories\Contracts\KatalogUsahaPraRepository;
use App\Repositories\Contracts\KategoriPilihanRepository;
use App\Repositories\Contracts\KelompokSasaranRepository;
use App\Repositories\Contracts\PelatihanMundurRepository;
use App\Repositories\Contracts\ProfilAdminPtspRepository;
use App\Repositories\Contracts\ProfilAdminUmkmRepository;
use App\Repositories\Contracts\UserProfilUsahaRepository;
use App\Repositories\EloquentIndikatorValidasiRepository;
use App\Repositories\EloquentInvestorPemodalanRepository;
use App\Repositories\EloquentKasatpelPenggantiRepository;
use App\Repositories\EloquentPelatihanAngkatanRepository;
use App\Repositories\EloquentPendampingDokumenRepository;
use App\Repositories\EloquentPendampingHistoriRepository;
use App\Repositories\EloquentPendampingPesertaRepository;
use App\Repositories\EloquentPesertaRegistrasiRepository;
use App\Repositories\Contracts\AktifitasTahapanRepository;
use App\Repositories\Contracts\EventStakeholderRepository;
use App\Repositories\Contracts\KategoriNonAktifRepository;
use App\Repositories\Contracts\PelatihanDokumenRepository;
use App\Repositories\Contracts\PesertaPemasaranRepository;
use App\Repositories\Contracts\PesertaPemodalanRepository;
use App\Repositories\Contracts\PesertaPerizinanRepository;
use App\Repositories\Contracts\ProfilPendampingRepository;
use App\Repositories\Contracts\RekrutmenSeleksiRepository;
use App\Repositories\Contracts\RekrutmenTahapanRepository;
use App\Repositories\EloquentPesertaProfilUsahaRepository;
use App\Repositories\EloquentProfilAdminBankDkiRepository;
use App\Repositories\EloquentStatusFasilitasRepository;
use App\Repositories\EloquentProfilKuratorRepository;
use App\Repositories\EloquentPenerimaBantuanRepository;
use App\Repositories\EloquentQrisTransactionRepository;
use App\Repositories\EloquentDataKurasiRepository;
use App\Repositories\EloquentProfilAdminWilayahRepository;
use App\Repositories\EloquentRekrutmenPendaftarRepository;
use App\Repositories\Contracts\IndikatorValidasiRepository;
use App\Repositories\Contracts\InvestorPemodalanRepository;
use App\Repositories\Contracts\KasatpelPenggantiRepository;
use App\Repositories\Contracts\PelatihanAngkatanRepository;
use App\Repositories\Contracts\PendampingDokumenRepository;
use App\Repositories\Contracts\PendampingHistoriRepository;
use App\Repositories\Contracts\PendampingPesertaRepository;
use App\Repositories\Contracts\PesertaRegistrasiRepository;
use App\Repositories\EloquentPengajuanPindahSkpdRepository;
use App\Repositories\EloquentPenilaianPendampingRepository;
use App\Repositories\EloquentPenilaianPertanyaanRepository;
use App\Repositories\EloquentPesertaPencariKerjaRepository;
use App\Repositories\Contracts\PesertaProfilUsahaRepository;
use App\Repositories\Contracts\ProfilAdminBankDkiRepository;
use App\Repositories\Contracts\ProfilPusdiklatRepository;
use App\Repositories\Contracts\QrisTransactionRepository;
use App\Repositories\Contracts\DashboardPesertaHalalRepository;
// use App\Repositories\EloquentDashboardPesertaHalalRepository;
use App\Repositories\Contracts\StatusFasilitasRepository;
use App\Repositories\Contracts\ProfilKuratorRepository;
use App\Repositories\Contracts\PenerimaBantuanRepository;
use App\Repositories\Contracts\DataKurasiRepository;
use App\Repositories\Contracts\ProfilAdminWilayahRepository;
use App\Repositories\Contracts\RekrutmenPendaftarRepository;
use App\Repositories\EloquentGantiKelompokSasaranRepository;
use App\Repositories\EloquentProfilPusdiklatRepository;
use App\Repositories\EloquentPelatihanPemberkasanRepository;
use App\Repositories\EloquentProfilAdminPasarJayaRepository;
use App\Repositories\EloquentTahapanMundurPesertaRepository;
use App\Repositories\Contracts\PengajuanPindahSkpdRepository;
use App\Repositories\Contracts\PenilaianPendampingRepository;
use App\Repositories\Contracts\PenilaianPertanyaanRepository;
use App\Repositories\Contracts\PesertaPencariKerjaRepository;
use App\Repositories\EloquentEventPesertaIndikatorRepository;
use App\Repositories\EloquentJenisTanggalPelatihanRepository;
use App\Repositories\EloquentPesertaPraProfilUsahaRepository;
use App\Repositories\Contracts\GantiKelompokSasaranRepository;
use App\Repositories\Contracts\PelatihanPemberkasanRepository;
use App\Repositories\Contracts\ProfilAdminPasarJayaRepository;
use App\Repositories\Contracts\TahapanMundurPesertaRepository;
use App\Repositories\EloquentJenisUsahaSkpdPengampuRepository;
use App\Repositories\EloquentPelatihanMundurPesertaRepository;
use App\Repositories\EloquentPesertaLaporanKeuanganRepository;
use App\Repositories\Contracts\EventPesertaIndikatorRepository;
use App\Repositories\Contracts\JenisTanggalPelatihanRepository;
use App\Repositories\Contracts\PesertaPraProfilUsahaRepository;
use App\Repositories\EloquentPesertaRealisasiTahapanRepository;
use App\Repositories\Contracts\JenisUsahaSkpdPengampuRepository;
use App\Repositories\Contracts\PelatihanMundurPesertaRepository;
use App\Repositories\Contracts\PesertaLaporanKeuanganRepository;
use App\Repositories\EloquentFasilitasLaporanKeuanganRepository;
use App\Repositories\EloquentKategoriPemasaranKatalogRepository;
use App\Repositories\Contracts\PesertaRealisasiTahapanRepository;
use App\Repositories\EloquentPesertaPemodalanIntegrasiRepository;
use App\Repositories\Contracts\FasilitasLaporanKeuanganRepository;
use App\Repositories\Contracts\KategoriPemasaranKatalogRepository;
use App\Repositories\Contracts\PesertaPemodalanIntegrasiRepository;
use App\Repositories\EloquentKriteriaKurasiRepository;
use App\Repositories\Contracts\KriteriaKurasiRepository;
use App\Repositories\EloquentPelatihanDigitalRepository;
use App\Repositories\Contracts\PelatihanDigitalRepository;

class AppServiceProvider extends ServiceProvider
{
  /**
   * Bootstrap any application services.
   */
  public function boot()
  {
    Schema::defaultStringLength(191);

    ini_set('oci8.connection_class', env('APP_NAME', 'appname'));

    Relation::morphMap([
      'post' => Post::class,
      'user' => User::class,
    ]);

    if (config('app.url_force_https')) {
      // Force SSL if isSecure does not detect HTTPS
      URL::forceScheme('https');
    }

    config(['app.locale' => 'id']);
    \Carbon\Carbon::setLocale('id');


    /**
     * Paginate a standard Laravel Collection.
     *
     * @param int $perPage
     * @param int $total
     * @param int $page
     * @param string $pageName
     * @return array
     */
    Collection::macro('paginate', function ($perPage, $total = null, $page = null, $pageName = 'page') {
      $page = $page ?: LengthAwarePaginator::resolveCurrentPage($pageName);

      return new LengthAwarePaginator(
        $this->forPage($page, $perPage),
        $total ?: $this->count(),
        $perPage,
        $page,
        [
          'path' => LengthAwarePaginator::resolveCurrentPath(),
          'pageName' => $pageName,
        ]
      );
    });
  }

  /**
   * Register any application services.
   */
  public function register()
  {
    // Dusk, if env is appropriate
    if ($this->app->environment('local', 'testing')) {
      $this->app->register(DuskServiceProvider::class);
    }

    $this->app->bind(
      UserRepository::class,
      EloquentUserRepository::class
    );
    $this->app->bind(
      AccountRepository::class,
      EloquentAccountRepository::class
    );
    $this->app->bind(
      RoleRepository::class,
      EloquentRoleRepository::class
    );

    $this->app->bind(
      MetaRepository::class,
      EloquentMetaRepository::class
    );
    $this->app->bind(
      RedirectionRepository::class,
      EloquentRedirectionRepository::class
    );
    $this->app->bind(
      PostRepository::class,
      EloquentPostRepository::class
    );
    $this->app->bind(
      TagRepository::class,
      EloquentTagRepository::class
    );
    $this->app->bind(
      FaqRepository::class,
      EloquentFaqRepository::class
    );
    $this->app->bind(
      SliderRepository::class,
      EloquentSliderRepository::class
    );

    $this->app->bind(
      ProfilPesertaRepository::class,
      EloquentProfilPesertaRepository::class
    );
    $this->app->bind(
      ProfilAdminRepository::class,
      EloquentProfilAdminRepository::class
    );
    $this->app->bind(
      ProfilKasatpelRepository::class,
      EloquentProfilKasatpelRepository::class
    );
    $this->app->bind(
      ProfilPendampingRepository::class,
      EloquentProfilPendampingRepository::class
    );
    $this->app->bind(
      PesertaRegistrasiRepository::class,
      EloquentPesertaRegistrasiRepository::class
    );

    //REPO REFERENSI
    $this->app->bind(
      JenisUsahaRepository::class,
      EloquentJenisUsahaRepository::class
    );
    $this->app->bind(
      TahapanRepository::class,
      EloquentTahapanRepository::class
    );
    $this->app->bind(
      KelompokSasaranRepository::class,
      EloquentKelompokSasaranRepository::class
    );
    $this->app->bind(
      AktifitasTahapanRepository::class,
      EloquentAktifitasTahapanRepository::class
    );
    $this->app->bind(
      JenisPelatihanRepository::class,
      EloquentJenisPelatihanRepository::class
    );
    $this->app->bind(
      SkpdRepository::class,
      EloquentSkpdRepository::class
    );
    $this->app->bind(
      PelatihanRepository::class,
      EloquentPelatihanRepository::class
    );
    $this->app->bind(
      PelatihanDokumenRepository::class,
      EloquentPelatihanDokumenRepository::class
    );
    $this->app->bind(
      PelatihanAngkatanRepository::class,
      EloquentPelatihanAngkatanRepository::class
    );
    $this->app->bind(
      JenisTanggalPelatihanRepository::class,
      EloquentJenisTanggalPelatihanRepository::class
    );
    $this->app->bind(
      PelatihanMundurRepository::class,
      EloquentPelatihanMundurRepository::class
    );
    $this->app->bind(
      TahapanMundurRepository::class,
      EloquentTahapanMundurRepository::class
    );
    $this->app->bind(
      TargetRepository::class,
      EloquentTargetRepository::class
    );
    $this->app->bind(
      KegiatanSikdRepository::class,
      EloquentKegiatanSikdRepository::class
    );

    $this->app->bind(
      PendampingPesertaRepository::class,
      EloquentPendampingPesertaRepository::class
    );
    $this->app->bind(
      PelatihanPemberkasanRepository::class,
      EloquentPelatihanPemberkasanRepository::class
    );

    $this->app->bind(
      PesertaDokumenRepository::class,
      EloquentPesertaDokumenRepository::class
    );

    $this->app->bind(
      JenisDokumenRepository::class,
      EloquentJenisDokumenRepository::class
    );

    $this->app->bind(
      JenisPerizinanRepository::class,
      EloquentJenisPerizinanRepository::class
    );

    $this->app->bind(
      PesertaRealisasiTahapanRepository::class,
      EloquentPesertaRealisasiTahapanRepository::class
    );

    $this->app->bind(
      PesertaTahapanRepository::class,
      EloquentPesertaTahapanRepository::class
    );

    $this->app->bind(
      KatalogUsahaRepository::class,
      EloquentKatalogUsahaRepository::class
    );
    $this->app->bind(
      PesertaPerizinanRepository::class,
      EloquentPesertaPerizinanRepository::class
    );
    $this->app->bind(
      PesertaLaporanKeuanganRepository::class,
      EloquentPesertaLaporanKeuanganRepository::class
    );
    $this->app->bind(
      PesertaPemodalanRepository::class,
      EloquentPesertaPemodalanRepository::class
    );
    $this->app->bind(
      GantiKelompokSasaranRepository::class,
      EloquentGantiKelompokSasaranRepository::class
    );
    $this->app->bind(
      PesertaPraPktRepository::class,
      EloquentPesertaPraPktRepository::class
    );
     $this->app->bind(
      PesertaPemasaranRepository::class,
      EloquentPesertaPemasaranRepository::class
    );
    $this->app->bind(
      KasatpelPenggantiRepository::class,
      EloquentKasatpelPenggantiRepository::class
    );
    $this->app->bind(
      RekrutmenSeleksiRepository::class,
      EloquentRekrutmenSeleksiRepository::class
    );
    $this->app->bind(
      RekrutmenTahapanRepository::class,
      EloquentRekrutmenTahapanRepository::class
    );
    $this->app->bind(
      RekrutmenPendaftarRepository::class,
      EloquentRekrutmenPendaftarRepository::class
    );
    $this->app->bind(
      PendampingHistoriRepository::class,
      EloquentPendampingHistoriRepository::class
    );
    $this->app->bind(
      TahapanSeleksiRepository::class,
      EloquentTahapanSeleksiRepository::class
    );
    $this->app->bind(
      PendampingDokumenRepository::class,
      EloquentPendampingDokumenRepository::class
    );
    $this->app->bind(
      PenilaianPertanyaanRepository::class,
      EloquentPenilaianPertanyaanRepository::class
    );
    $this->app->bind(
      PenilaianPendampingRepository::class,
      EloquentPenilaianPendampingRepository::class
    );
    $this->app->bind(
      EventsRepository::class,
      EloquentEventsRepository::class
    );
    $this->app->bind(
      EventStakeholderRepository::class,
      EloquentEventStakeholderRepository::class
    );
    $this->app->bind(
      EventPesertaRepository::class,
      EloquentEventPesertaRepository::class
    );
    $this->app->bind(
      EventPesertaIndikatorRepository::class,
      EloquentEventPesertaIndikatorRepository::class
    );
    $this->app->bind(
      IndikatorValidasiRepository::class,
      EloquentIndikatorValidasiRepository::class
    );
    $this->app->bind(
      ProfilAdminUmkmRepository::class,
      EloquentProfilAdminUmkmRepository::class
    );
    $this->app->bind(
      ContactRepository::class,
      EloquentContactRepository::class
    );
    $this->app->bind(
      HubungiKamiRepository::class,
      EloquentHubungiKamiRepository::class
    );
    $this->app->bind(
      PesertaPencariKerjaRepository::class,
      EloquentPesertaPencariKerjaRepository::class
    );
    $this->app->bind(
      SliderPesertaRepository::class,
      EloquentSliderPesertaRepository::class
    );
    $this->app->bind(
      SliderKisahRepository::class,
      EloquentSliderKisahRepository::class
    );
    $this->app->bind(
      VideoPemasaranRepository::class,
      EloquentVideoPemasaranRepository::class
    );
    $this->app->bind(
      ElearningRepository::class,
      EloquentElearningRepository::class
    );
    $this->app->bind(
      KasiRepository::class,
      EloquentKasiRepository::class
    );
    $this->app->bind(
      SliderHeroRepository::class,
      EloquentSliderHeroRepository::class
    );
    $this->app->bind(
      SliderPelatihanRepository::class,
      EloquentSliderPelatihanRepository::class
    );
    $this->app->bind(
      SliderPelatihanKategoriRepository::class,
      EloquentSliderPelatihanKategoriRepository::class
    );
    $this->app->bind(
      SliderKeuanganRepository::class,
      EloquentSliderKeuanganRepository::class
    );
    $this->app->bind(
      SliderKeuanganKategoriRepository::class,
      EloquentSliderKeuanganKategoriRepository::class
    );
    $this->app->bind(
      KolaboratorRepository::class,
      EloquentKolaboratorRepository::class
    );
    $this->app->bind(
      ProvinsiRepository::class,
      EloquentProvinsiRepository::class
    );
    $this->app->bind(
      KabupatenRepository::class,
      EloquentKabupatenRepository::class
    );
    $this->app->bind(
      KecamatanRepository::class,
      EloquentKecamatanRepository::class
    );
    $this->app->bind(
      KelurahanRepository::class,
      EloquentKelurahanRepository::class
    );
    $this->app->bind(
      AcaraRepository::class,
      EloquentAcaraRepository::class
    );
    $this->app->bind(
      PltKolaboratorRepository::class,
      EloquentPltKolaboratorRepository::class
    );
    $this->app->bind(
      ProfilAdminWilayahRepository::class,
      EloquentProfilAdminWilayahRepository::class
    );
    $this->app->bind(
      PesertaProfilUsahaRepository::class,
      EloquentPesertaProfilUsahaRepository::class
    );
    $this->app->bind(
      ProfilAdminBankDkiRepository::class,
      EloquentProfilAdminBankDkiRepository::class
    );
    $this->app->bind(
      ProfilPusdiklatRepository::class,
      EloquentProfilPusdiklatRepository::class
    );
    $this->app->bind(
      DashboardPesertaHalalRepository::class
      // EloquentDashboardPesertaHalalRepository::class
    );
    $this->app->bind(
      StatusFasilitasRepository::class,
      EloquentStatusFasilitasRepository::class
    );
	$this->app->bind(
      ProfilKuratorRepository::class,
      EloquentProfilKuratorRepository::class
    );
    $this->app->bind(
      PenerimaBantuanRepository::class,
      EloquentPenerimaBantuanRepository::class
    );
    $this->app->bind(
      DataKurasiRepository::class,
      EloquentDataKurasiRepository::class
    );
     $this->app->bind(
      ProfilAdminPtspRepository::class,
      EloquentProfilAdminPtspRepository::class
    );
    $this->app->bind(
      BannerRepository::class,
      EloquentBannerRepository::class
    );
    $this->app->bind(
      PesertaPraProfilUsahaRepository::class,
      EloquentPesertaPraProfilUsahaRepository::class
    );
    $this->app->bind(
      KatalogUsahaPraRepository::class,
      EloquentKatalogUsahaPraRepository::class
    );
    $this->app->bind(
      KategoriPilihanRepository::class,
      EloquentKategoriPilihanRepository::class
    );
    $this->app->bind(
      BannerPemasaranRepository::class,
      EloquentBannerPemasaranRepository::class
    );
    $this->app->bind(
      PenyelenggaraRepository::class,
      EloquentPenyelenggaraRepository::class
    );
    $this->app->bind(
      ProfilAdminPasarJayaRepository::class,
      EloquentProfilAdminPasarJayaRepository::class
    );
    $this->app->bind(
      KategoriNonAktifRepository::class,
      EloquentKategoriNonAktifRepository::class
    );
    $this->app->bind(
      PengajuanPindahSkpdRepository::class,
      EloquentPengajuanPindahSkpdRepository::class
    );
    $this->app->bind(
      ProfilBpkRepository::class,
      EloquentProfilBpkRepository::class
    );
    $this->app->bind(
      PesertaKurasiNonJakpreRepository::class,
      EloquentPesertaKurasiNonJakpreRepository::class
    );
    $this->app->bind(
      KategoriPemasaranKatalogRepository::class,
      EloquentKategoriPemasaranKatalogRepository::class
    );
    $this->app->bind(
      PekerjaanRepository::class,
      EloquentPekerjaanRepository::class
    );

    $this->app->bind(
      KpiRepository::class,
      EloquentKpiRepository::class
    );

    $this->app->bind(
      KpiPertanyaanRepository::class,
      EloquentKpiPertanyaanRepository::class
    );

    $this->app->bind(
      InvestorPemodalanRepository::class,
      EloquentInvestorPemodalanRepository::class
    );

    $this->app->bind(
      PesertaPemodalanIntegrasiRepository::class,
      EloquentPesertaPemodalanIntegrasiRepository::class
    );

    $this->app->bind(
      UserProfilUsahaRepository::class,
      EloquentUserProfilUsahaRepository::class
    );

    $this->app->singleton('subscription-code-generator', function () {
      return new HashIdsSubscriptionCodeGenerator(config('app.key'));
    });
    $this->app->bind(
      UsersQrisRepository::class,
      EloquentUsersQrisRepository::class
    );
    $this->app->bind(
      JenisUsahaSkpdPengampuRepository::class,
      EloquentJenisUsahaSkpdPengampuRepository::class
    );
    $this->app->bind(
      RefKbliRepository::class,
      EloquentRefKbliRepository::class
    );
    $this->app->bind(
      KbliJenisUsahaRepository::class,
      EloquentKbliJenisUsahaRepository::class
    );
    $this->app->bind(
      BeritaRepository::class,
      EloquentBeritaRepository::class
    );
    $this->app->bind(
      TestimonialRepository::class,
      EloquentTestimonialRepository::class
    );
    $this->app->bind(
      InkubasiUsahaRepository::class,
      EloquentInkubasiUsahaRepository::class
    );
    $this->app->bind(
      FasilitasRepository::class,
      EloquentFasilitasRepository::class
    );
    $this->app->bind(
      FasilitasLaporanKeuanganRepository::class,
      EloquentFasilitasLaporanKeuanganRepository::class
    );
   $this->app->bind(
      KurasiRepository::class,
      EloquentKurasiRepository::class
    );
    $this->app->bind(
      PenerimaBantuanRepository::class,
      EloquentPenerimaBantuanRepository::class
    );
    $this->app->bind(
      DataKurasiRepository::class,
      EloquentDataKurasiRepository::class
    );
    $this->app->bind(
      KurasiPesertaRepository::class,
      EloquentKurasiPesertaRepository::class
    );
    $this->app->bind(
      FacilityRepository::class,
      EloquentFacilityRepository::class
    );
    $this->app->bind(
      WuibRepository::class,
      EloquentWuibRepository::class
    );
    $this->app->bind(
      PelatihanWuibPendampingRepository::class,
      EloquentPelatihanWuibPendampingRepository::class
    );
    $this->app->bind(
      QrisTransactionRepository::class,
      EloquentQrisTransactionRepository::class
    );
    $this->app->bind(
      KriteriaKurasiRepository::class,
      EloquentKriteriaKurasiRepository::class
    );
    $this->app->bind(
      PelatihanDigitalRepository::class,
      EloquentPelatihanDigitalRepository::class
    );
  }
}

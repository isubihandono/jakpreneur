<?php

namespace App\Http\Controllers\Backend\Peserta;

use Gate;
use App\Models\User;
use App\Models\Tahapan;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\PesertaTahapan;
use App\Models\KelompokSasaran;
use App\Models\PesertaPelatihan;
use App\Exceptions\GeneralException;
use App\Models\PesertaKelompokSasaran;
use App\Models\PesertaPelatihanAntrian;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Controllers\Backend\Peserta\PesertaProfilUsahaController;
use App\Http\Controllers\Backend\Peserta\KatalogUsahaController;
use App\Models\PesertaPraPkt;

class PesertaPendaftaranController extends BackendController
{
  /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new peserta as well as their
    | validation and creation.
   */

  protected $profil_usaha;
  protected $katalog_usaha;

  /**
   * RegisterController constructor.
   *
   * @param AccountRepository $peserta
   */
  public function __construct(PesertaProfilUsahaController $profil_usaha, KatalogUsahaController $katalog_usaha)
  {
    $this->profil_usaha = $profil_usaha;
    $this->katalog_usaha = $katalog_usaha;
  }

  /**
   * Get a validator for an incoming registration request.
   *
   * @param array $data
   *
   * @return \Illuminate\Contracts\Validation\Validator
   */
  protected function validator(array $data)
  {
    return Validator::make($data, [
      'kelompok_sasaran' => 'required',
      'pelatihan' => 'required',
      'pernyataan' => 'required',
    ]);
  }

  /**
   * @param User              $user
   * @param UpdateUserRequest $request
   *
   * @throws \Illuminate\Database\Eloquent\MassAssignmentException
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $request->merge([
      'from_pendaftaran' => true
    ]);
    // $this->authorize('Manage Peserta') || auth()->user()->peserta_id == $peserta_profil->id;
    // $jenisProfil = config('pkt.jenis_profil_kelompok');
    // $this->validator($request->all());  //this will throw error 422 if validation fail
    if ($request->has('jenis_usaha')) {
      $request->merge(['jenis_usaha_id' => $request->jenis_usaha['id']]);
    }
    if ($request->has('dinas_pembina')) {
      $request->merge(['dinas_pembina_id' => $request->dinas_pembina['id']]);
    }

    $saved = \DB::transaction(function () use ($request) {
      //ambil tahapan1 di kelompok sasaran yg dipilih
      $ks = KelompokSasaran::find($request->kelompok_sasaran['id']);
      // $tahapanPilih = null;
      // if ($request->tahapan) {
      //   $tahapanPilih = $ks->tahapans()->actives()->where('urutan', $request->tahapan)->first();
      // }
      // $tahapan1 = $ks->tahapans()->actives()->orderBy('urutan', 'ASC')->first();

      // if (!$ks || !$tahapan1) throw new GeneralException("Error Simpan data Pendaftaran Peserta PKT! Kelompok Sasaran yang dimaksud tidak ada atau Kelompok Sasaran tersebut tidak ada Tahapan yang aktif.");
      if (!$ks) throw new GeneralException("Error Simpan data Pendaftaran Peserta Jakpreneur! Kelompok Sasaran yang dimaksud tidak ada.");

      // try {
      $peserta = auth()->user()->profil;
      if (!($peserta instanceof ProfilPeserta)) throw new GeneralException("Tidak bisa mendaftar program PKT karena Profil anda bukan Profil Peserta!");
      if ($request->has('skpd_id')) {
        $peserta->skpd_id = $request->skpd_id;
        $peserta->save();
      }
      if ($request->has('is_have_usaha')) {
        $peserta->is_have_usaha = $request->is_have_usaha;
        $peserta->save();
      }
      if ($request->has('npwp')) {
        $peserta->npwp = $request->npwp;
        $peserta->save();
      }
      //isian jenis usaha dan jenis perizinan berupa model jadi mesti diurai
      if ($request->has('jenis_usaha')) {
        $request->merge(['jenis_usaha_id' => $request->jenis_usaha['id']]);
      }
      if ($request->has('jenis_perizinan')) {
        $request->merge(['jenis_perizinan_id' => $request->jenis_perizinan['id']]);
      }

      $profil = "\\App\\Models\\" . $request->kelompok_sasaran['jenis_profil'];
      $profilKS = new $profil();
      $profilKS->fill($request->all());
      $profilKS->save();

      //khusus untuk kelompok sasaran menigkatkan usaha simpan foto upload jika ada
      if ($request->kelompok_sasaran['jenis_profil'] == 'ProfilMeningkatkanUsaha') {
        if ($request->hasFile('upload_produk')) {
          $profilKS->addMedia($request->upload_produk)
            ->toMediaCollection('foto produk usaha');
        }
        if ($request->hasFile('upload_tempat')) {
          $profilKS->addMedia($request->upload_tempat)
            ->toMediaCollection('foto tempat usaha');
        }
      }

      $checkNik = PesertaPraPkt::where('nik', $peserta->nik)->where('terdaftar_pkt', 0)->first();
      $periode = $checkNik ? 2018 : date('Y');

      $pesertaKS = new PesertaKelompokSasaran();
      $pesertaKS->fill([
        'peserta_id' => $peserta->id,
        'kelompok_sasaran_id' => $ks->id,
        'periode' => $periode,
        'profil_id' => $profilKS->id,
        'profil_type' => get_class($profilKS)
      ]);
      $pesertaKS->save();

      // //untuk peserta dki langsung buka semua tahapan
      // //jika belum punya usaha wajib ikut pelatihan dahulu dan belum bisa ikut tahapan yg lainnya
      // //tahapan (1) pendaftaran di set sudah selesai
      // $tahapans = $ks->tahapans()->actives()->orderBy('urutan', 'ASC')->get();
      // foreach ($tahapans as $t) {
      //   if ($t->urutan == 1) {
      //     $pt = PesertaTahapan::create([
      //       'peserta_id' => $peserta->id,
      //       'peserta_kelompok_sasaran_id' => $pesertaKS->id,
      //       'tahapan_id' => $t->id,
      //       'active' => false,
      //       'status' => 'persiapan',
      //       'selesai' => true
      //     ]);
      //     continue;
      //   }
      //   if ($t->urutan == 2) {
      //     $pt = PesertaTahapan::create([
      //       'peserta_id' => $peserta->id,
      //       'peserta_kelompok_sasaran_id' => $pesertaKS->id,
      //       'tahapan_id' => $t->id,
      //       'active' => true,
      //       'status' => 'persiapan',
      //     ]);
      //     continue;
      //   }
      //   $pt = PesertaTahapan::create([
      //     'peserta_id' => $peserta->id,
      //     'peserta_kelompok_sasaran_id' => $pesertaKS->id,
      //     'tahapan_id' => $t->id,
      //     'active' => $request->is_have_usaha ? true : false,
      //     'status' => 'persiapan',
      //   ]);
      // }

      $tahapan1 = Tahapan::where('urutan',1)->first();
      $pesertaTahapan = PesertaTahapan::create([
        'peserta_id' => $peserta->id,
        'peserta_kelompok_sasaran_id' => $pesertaKS->id,
        'tahapan_id' => $tahapan1 ? $tahapan1->id : 1,
        'active' => false,
        'status' => 'tervalidasi', //utk sop baru tahapan dianggap sudah tervalidasi
        'selesai' => true,  //true user menyatakan tahapan ini sudah selesai (active di set false)
      ]);

      // if ($tahapanPilih) {
      //   // $pesertaTahapan->active = false;  //non aktifkan tahapan pendaftaran
      //   // $pesertaTahapan->save();
      //   $pesertaTahapanPilih = new PesertaTahapan();
      //   $pesertaTahapanPilih->create([
      //     'peserta_id' => $peserta->id,
      //     'peserta_kelompok_sasaran_id' => $pesertaKS->id,
      //     'tahapan_id' => $tahapanPilih->id,
      //     'active' => true,
      //   ]);
      // }

      if (!empty($request->pelatihan['id'])) {
        $peserta_id = $peserta->id;
        if (!empty($request->antrian)) {
          $urutan = PesertaPelatihanAntrian::where('pelatihan_id', $request->pelatihan['id'])->max('urutan');
          $psa = PesertaPelatihanAntrian::create([
            'peserta_id' => $peserta_id,
            'pelatihan_id' => $request->pelatihan['id'],
            'peserta_kelompok_sasaran_id' => $pesertaKS->id,
            'urutan' => $urutan ? $urutan + 1 : 1,
          ]);
        } else {
          $ps = PesertaPelatihan::create([
            'peserta_id' => $peserta_id,
            'pelatihan_id' => $request->pelatihan['id'],
            // 'pelatihan_angkatan_id' => $request->pelatihan['pelatihan_angkatan_id'],
            'peserta_kelompok_sasaran_id' => $pesertaKS->id,
            'status' => 'menunggu', //menunggu verifikasi berkas
          ]);
        }
      }

      if ($request->is_have_usaha) {
        if (!empty($request->profil_usaha['nama_usaha'])) {
          if (empty($request->profil_usaha['id'])) {
            $profilUsaha = $this->profil_usaha->store($request);
          } else {
            $profilUsaha = $this->profil_usaha->update($request->profil_usaha['slug_path'], $request);
          }
        }

        if (!empty($request->katalog_usaha['nama_produk'])) {
          $request->merge([
            'profil_usaha_id' => $profilUsaha['profil_usaha_id'],
            'peserta_kelompok_sasaran_id' => $pesertaKS->id
          ]);
          $this->katalog_usaha->storeV2($request);
        }
      }

      // } catch (\Exception $ex) {
      //   \Log::debug('Error Saving data Pendaftaran Peserta PKT! ' . $ex->getMessage());
      //   throw new GeneralException('Error Simpan Pendaftaran Peserta PKT! Isian tidak sesuai atau anda sudah pernah tergabung dalam kelompok sasaran tersebut.');
      // }

      return true;
    });

    // $savePelatihan = \DB::transaction(function () use ($request) {
    //   try {

    //   } catch (\Exception $ex) {
    //     \Log::debug('Error Saving data Pendaftaran Pelatihan oleh Peserta! ' . $ex->getMessage());
    //     return false;
    //   }

    //   return true;
    // });
    // dd($saved);
    return $saved ? $this->redirectResponse($request, 'Pendaftaran Peserta Jakpreneur Berhasil disimpan!')
      : $this->redirectResponse($request, 'Pendaftaran Peserta Jakpreneur Gagal disimpan!');
  }
}

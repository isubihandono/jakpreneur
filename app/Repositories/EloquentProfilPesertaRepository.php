<?php

namespace App\Repositories;

use Gate, DB;
use App\Models\Role;
use App\Models\User;
use App\Models\KodePos;
use App\Models\ProfilPeserta;
use App\Services\DukcapilApi;
use App\Models\PesertaRegistrasi;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Events\PesertaRegisterAccepted;
use App\Models\PesertaKelompokSasaran;
use App\Models\PesertaTahapan;
use App\Repositories\Contracts\ProfilPesertaRepository;

/**
 * Class EloquentPesertaRepository.
 */
class EloquentProfilPesertaRepository extends EloquentBaseRepository implements ProfilPesertaRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param ProfilPeserta                                              $peserta
   */
  public function __construct(ProfilPeserta $peserta)
  {
    parent::__construct($peserta);
  }

  public function store(array $input, $need_validate = false)
  {
    $dukcapil = new DukcapilApi();
    $cek = $dukcapil->getAnggota($input['nik']);
    if ($cek['status'] == '1') //jika valid
    {
      $data = $cek['data'];
      //daftarkan sebagai peserta baru
      $proses = DB::transaction(function () use ($cek, $data, $input) {
        try {
          $reg = new PesertaRegistrasi();
          $peserta = new ProfilPeserta();
          $user = new User();
          //ambil kodepos dari tabel referensi
          $kodepos = KodePos::select('kode_pos')
            ->where('id_prov',$data->NO_PROP)
            ->where('id_kota',$data->NO_KAB)
            ->where('id_kec',$data->NO_KEC)
            ->where('id_kel',$data->NO_KEL)
            ->first()
          ;
          //buat registrasi baru dengan status registrasi accept
          $reg = $reg->create([
            'nik' => $input['nik'],
            'kk' => $data->NO_KK,
            'email' => $input['email'],
            'ponsel' => $input['ponsel'],
            'status_validasi' => 'accept',
            'tgl_validasi' => \Carbon\Carbon::now(),
            'respon_validasi' => json_encode($cek),
            'catatan_validasi' => 'NIK terdaftar di data Dukcapil DKI Jakarta. Peserta ditambahkan oleh Administrator.',
            'validated_by' => auth()->check() ? auth()->user()->username : '',
          ]);
          $reg->secret = str_random(10);  //buat random string 10 karakter untuk password

          $profil = $peserta->create([
            'registrasi_id' => $reg->id,
            'nik' => $reg->nik,
            'kk' => $reg->kk,
            'email' => $reg->email,  //map to user->email
            'ponsel' => $reg->ponsel, //map to user->ponsel
            'nama' => $data->NAMA_LGKP,   //map to user->name
            'jenis_kelamin' => $data->JENIS_KLMIN,
            'tempat_lahir' => $data->TMPT_LHR,
            'tgl_lahir' => \Carbon\Carbon::createFromFormat('d/m/Y', $data->TGL_LHR),
            'agama' => $data->DSC_AGAMA,
            'status_kawin' => $data->DSC_STAT_KWN,
            'status_keluarga' => $data->DSC_STAT_HBKEL,
            'pendidikan' => $data->DSC_PDDK_AKH,
            'pekerjaan' => $data->DSC_JENIS_PKRJN,
            'alamat' => $data->ALAMAT,
            'no_rt' => $data->NO_RT,
            'no_rw' => $data->NO_RW,
            'kelurahan' => $data->NM_KEL,
            'kecamatan' => $data->NM_KEC,
            'kabupaten' => $data->NM_KAB,
            'provinsi' => $data->NM_PROP,
            'kode_pos'=>$kodepos ? $kodepos->kode_pos: '',
          ]);
              //buat user baru dengan username nik
          $login = $user->create([
            'name' => $data->NAMA_LGKP,
            'username' => $reg->nik,
            'ponsel' => $reg->ponsel,
            'alamat' => '',
            'email' => $reg->email,
            'email_verified_at' => now(),
            'password' => bcrypt($reg->secret),
            'active' => true,
            'locale' => app()->getLocale(),
            'timezone' => config('app.timezone'),
            'profil_id' => $profil->id,
            'profil_type' => ProfilPeserta::class,
          ]);
          $pesertaRole = Role::where('name', config('pkt.role_masyarakat','masyarakat'))->first();
          if ($pesertaRole) {
            $login->roles()->save($pesertaRole);
          }

          return $reg;
        } catch (\Exception $ex) {
          \Log::debug('Tambah peserta oleh Administrator tidak dapat diproses. ' . $ex->getMessage());
          throw new GeneralException('Registrasi peserta tidak dapat diproses! Cek kembali NIK dan Nomor KK apakah telah didaftarkan sebelumnya.');
        }

        return false;
      });

      if ($proses) {
        //kirim username dan password ke email peserta tersebut
        event(new PesertaRegisterAccepted($proses));
        return true;
      }

    }
    return false;
  }

  public function activate($id)
  {
    $peserta = $this->model->find($id);
    return $peserta ? $peserta->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $peserta = $this->model->find($id);
    return $peserta ? $peserta->update(['active', false]) : null;
  }

  /**
   * @param array $ids
   *
   * @return \Illuminate\Database\Eloquent\Builder
   */
  private function batchQuery(array $ids)
  {
    $query = $this->query()->whereIn('id', $ids);
    return $query;
  }

  /**
   * @param array $ids
   *
   * @throws \Exception|\Throwable
   *
   * @return mixed
   */
  public function batchDestroy(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      /** @var ProfilPeserta[] $peserta */
      $peserta = $query->get();

      foreach ($peserta as $item) {
        $this->destroy($item);
      }

      return true;
    });

    return true;
  }

  /**
   * @param array $ids
   *
   * @throws \Throwable
   * @throws \Exception
   *
   * @return mixed
   */
  public function batchActivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      if ($query->update(['active' => true])) {
        $this->syncActiveUser($ids,true);
        return true;
      }

      throw new GeneralException('Batch Activate Error!');
    });
  }

  public function batchDeactivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      if ($query->update(['active' => false])) {
        $this->syncActiveUser($ids,false);
        return true;
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  private function syncActiveUser(array $ids,$status)
  {
    DB::transaction(function () use ($ids,$status) {
      $items = $this->query()->whereIn('id', $ids)
        ->get();
      $items->each(function($item){
        $user = $item->user;
        if ($user && isset($user->active))
        {
          $user->update(['active'=>$status]);
        }
      });
    });
  }
  public function setPendamping(PesertaKelompokSasaran $pks, array $input)
  {
    DB::transaction(function () use ($pks, $input) {
      if (!$pks->save()) {
        return false;
      }

      $tahapan = new PesertaTahapan();
      $tahapan->where('peserta_kelompok_sasaran_id', $input['pks_id'])
      ->where('active', 1)
      ->update([
        'active' => 0,
        'status' => 'tervalidasi',
        'selesai' => 1,
        'status_verifikasi' => 'verifikasi_diterima',
        'tgl_verifikasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
        'status_validasi' => 'validasi_diterima',
        'tgl_validasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
      ]);

        return true;
    });

    return true;
  }

  public function save(ProfilPeserta $peserta, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($peserta, $input, $image) {
      if (!$peserta->save()) {
        return false;
      }

      // try {
      //   // Photo image is only on User model
      //   $currentPhotoImage = $peserta->user->getMedia('avatar image')->first();

      //   //Delete current image if replaced or delete asking
      //   if ($currentPhotoImage && $image) {
      //     $currentPhotoImage->delete();
      //   }

      //   if ($image) {
      //     $peserta->user->addMedia($image)
      //       ->toMediaCollection('avatar image');
      //   }
      // } catch (\Exception $ex) {
      //   \Log::debug('Photo peserta tidak bisa disimpan! '.$ex->getMessage());
      //   // throw new GeneralException('Photo peserta tidak bisa disimpan!');
      // }

      return true;
    });

    return true;
  }

  /**
   * @param ProfilPeserta $peserta
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(ProfilPeserta $peserta)
  {
    if (!$peserta->delete()) {
      throw new GeneralException('Error Delete Peserta');
    }

    return true;
  }
}

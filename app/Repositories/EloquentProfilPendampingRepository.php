<?php

namespace App\Repositories;

use Gate, DB;
use App\Models\Role;
use App\Models\Skpd;
use App\Models\User;
use App\Models\KodePos;
use App\Services\PjlpApi;
use App\Services\DukcapilApi;
use App\Models\ProfilPendamping;
use Illuminate\Http\UploadedFile;
use App\Events\PendampingRegister;
use App\Events\PendampingRegistered;
use App\Exceptions\GeneralException;
use App\Models\KelompokSasaran;
use Illuminate\Support\Facades\Hash;
use App\Repositories\Contracts\ProfilPendampingRepository;
use Carbon\Carbon;

/**
 * Class EloquentPendampingRepository.
 */
class EloquentProfilPendampingRepository extends EloquentBaseRepository implements ProfilPendampingRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param ProfilPendamping                                              $pendamping
   */
  public function __construct(ProfilPendamping $pendamping)
  {
    parent::__construct($pendamping);
  }

  public function store(array $input, $need_validate = false)
  {
    $pjlp = new PjlpApi();
    $dukcapil = new DukcapilApi();
    //cek current user apakah sebelumnya sudah terdaftar
    $current = null;
    $kode_skpd = null;
    $tahun = null;
    $this_year = Carbon::now()->format('Y');

    $cek_current = User::query()->where('username', $input['idphl'])->first();
    if($cek_current) {
      $current = User::query()->where('username', $input['idphl'])
      ->with(['profilPendamping' => function ($query) {
        $query->with('skpd');
      }])
      ->first();
      $kode_skpd = $current->profilPendamping->kode_skpd;
      $tahun = $current->profilPendamping->skpd->tahun_aktif;
    }

    //get profil data from pjlp api based on idphl or dukcapil on nik
    $api = $input['jenisId'] == 'IDPHL' ? $pjlp->getPegawai($input['idphl']) : $dukcapil->getAnggota($input['idphl']);
    $exception = 'Error simpan Pendamping baru.';
    if ($api['status']) //jika ada data return
    {
      //daftarkan sebagai pendamping baru
      $data = $api['data'];
      if (empty($data)) return false;
      $proses = DB::transaction(function () use ($data, $input, &$exception, $current, $kode_skpd, $tahun, $this_year) {
        try {
          $pendamping = new ProfilPendamping();
          $user = new User();
          $nama = '';
          if ($input['jenisId'] == 'IDPHL') {
            $nama = $data->NAMA_PHL;
          } else {
            $nama = $data->NAMA_LGKP;
          }

          if ($current) {
            if ($data->C_SKPD != $kode_skpd || $tahun != $this_year) {
              $login = $pendamping->where('idphl', $input['idphl'])->update([
                'active' => false,
              ]);
            }
          }

          $profil = $pendamping->create([
            'idphl' => $input['idphl'],
            'skpd_id' => isset($input['skpd_id']) ? $input['skpd_id'] : null,
            'nama' => $nama,   //map to user->name
            'email' => $input['email'],
            'ponsel' => $input['ponsel'], //map to user->ponsel
            'alamat' => $data->ALAMAT,
            'kuota_peserta' => $input['kuota_peserta'], //map to user->ponsel
            'kasatpel_id' => isset($input['kasatpel_id']) ? $input['kasatpel_id'] : null,
          ]);
          $profil->secret = str_random(10);  //buat random string 10 karakter untuk password

          //nama role pendamping diambil dari config
          $pendampingRole = Role::where('name', config('pkt.role_pendamping', 'pendamping'))->first();
          if ($current) {
            if ($data->C_SKPD != $kode_skpd || $tahun != $this_year) {
              $login = $user->where('id', $current->id)->update([
                'active' => true,
                'ponsel' => $input['ponsel'],
                'alamat' => $data->ALAMAT,
                'email' => $input['email'],
                'password' => bcrypt($profil->secret),
                'profil_id' => $profil->id,
                'profil_type' => ProfilPendamping::class,
              ]);
            }
          } else {
            //buat user baru dengan username nrk
            $login = $user->create([
              'name' => $nama,
              'username' => $input['idphl'],
              'ponsel' => $input['ponsel'],
              'alamat' => $data->ALAMAT,
              'email' => $input['email'],
              'email_verified_at' => now(),
              'password' => bcrypt($profil->secret),
              'active' => true,
              'locale' => app()->getLocale(),
              'timezone' => config('app.timezone'),
              'profil_id' => $profil->id,
              'profil_type' => ProfilPendamping::class,
            ]);
            if ($pendampingRole) {
              $login->roles()->save($pendampingRole);
            }
          }

          return $profil;
        } catch (\Exception $ex) {
          \Log::debug('Tambah pendamping baru tidak dapat diproses. ' . $ex->getMessage());
          $exception = $ex->getMessage();
          // throw new GeneralException('Registrasi pendamping tidak dapat diproses! '.$ex->getMessage());
        }

        return false;
      });

      if ($proses) {
        //kirim username dan password ke email pendamping tersebut
        event(new PendampingRegistered($proses));
        return ['status' => true, 'message' => 'Data Pendamping berhasil disimpan'];
      }
    }
    return ['status' => false, 'message' => 'Tambah Pendamping baru tidak bisa dilakukan. Pendamping tersebut sudah diinput atau ada isian yang belum sesuai.'];
  }

  public function activate($id)
  {
    $pendamping = $this->model->find($id);
    return $pendamping ? $pendamping->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $pendamping = $this->model->find($id);
    return $pendamping ? $pendamping->update(['active', false]) : null;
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

      /** @var ProfilPendamping[] $pendamping */
      $pendamping = $query->get();

      foreach ($pendamping as $item) {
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
        $this->syncActiveUser($ids, true);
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
        $this->syncActiveUser($ids, false);
        return true;
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  private function syncActiveUser(array $ids, $status)
  {
    DB::transaction(function () use ($ids, $status) {
      $items = $this->query()->whereIn('id', $ids)
        ->get();
      $items->each(function ($item) {
        $user = $item->user;
        if ($user && isset($user->active)) {
          $user->update(['active' => $status]);
        }
      });
    });
  }

  public function saveProfil(ProfilPendamping $pendamping, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($pendamping, $input, $image) {
      $pjlp = new PjlpApi();
      $dukcapil = new DukcapilApi();
      //get profil data from pjlp api based on idphl or dukcapil on nik
      $nik = $pendamping->nik;
      if (empty($nik)) {  //jika nik masih kosong maka ambil dari pjlp
        $dataPjlp = $pjlp->getPegawai($pendamping->idphl);
        if ($dataPjlp['status']) //jika ada data return
        {
          $profilPjlp = $dataPjlp['data'];
          $nik = $profilPjlp->NIK;
        }
      }
      //jika nik masih juga kosong maka tidak bisa diupdate profilnya
      if (empty($nik)) {
        throw new GeneralException('Update profil pendamping tidak dapat diproses! ');
      }

      $dataDukcapil = $dukcapil->getAnggota($nik);
      if ($dataDukcapil['status']) //jika ada data return
      {
        //daftarkan sebagai pendamping baru
        $data = $dataDukcapil['data'];
        if (empty($data)) {
          throw new GeneralException('Update profil pendamping tidak dapat diproses! Data dari Dukcapil DKI tidak ada/sedang error.');
        }
        //ambil kodepos dari tabel referensi
        $kodepos = KodePos::select('kode_pos')
          ->where('id_prov', $data->NO_PROP)
          ->where('id_kota', $data->NO_KAB)
          ->where('id_kec', $data->NO_KEC)
          ->where('id_kel', $data->NO_KEL)
          ->first();
        $in = [
          'nik' => $data->NIK,
          'kk' => $data->NO_KK,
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
          'kode_pos' => $kodepos ? $kodepos->kode_pos : '',
          'filled' => true, //tandai sudah diupdate profilnya
        ];
        $pendamping->fill($in);

        if (!$pendamping->save()) {
          throw new GeneralException('Data Pendamping tidak bisa disimpan!');
        }
      }
    });

    return true;
  }

  public function save(ProfilPendamping $pendamping, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($pendamping, $input, $image) {
      if (!$pendamping->save()) {
        throw new GeneralException('Data Pendamping tidak bisa disimpan!');
      }

      try {
        $user = new User();
        if (isset($input['password']) && !empty($input['password'])) {
          $user->password = Hash::make($input['password']);
        }
        if ($user->password) {
          $user->where('username', $input['idphl'])
            ->update(['password' => $user->password]);
        }
        if($input['email']){
          $user->where('username', $input['idphl'])
            ->update(['email' => $input['email']]);
        }
        if($input['ponsel']){
          $user->where('username', $input['idphl'])
            ->update(['ponsel' => $input['ponsel']]);
        }
      } catch (\Exception $e) {
        throw new GeneralException('Data Pendamping tidak bisa disimpan!!');
      }
      // try {
      //   // Photo image is only on User model
      //   /** @var Media $currentPhotoImage */
      //   $currentPhotoImage = $pendamping->user->getMedia('avatar image')->first();

      //   // Delete current image if replaced or delete asking
      //   if ($currentPhotoImage && ($image || !$input['has_photo_image'])) {
      //     $currentPhotoImage->delete();
      //   }

      //   if ($image) {
      //     $pendamping->user->addMedia($image)
      //       ->toMediaCollection('avatar image');
      //   }
      // } catch (\Exception $e) {
      //   throw new GeneralException('Photo Pendamping tidak bisa disimpan!');
      // }

      return true;
    });

    return true;
  }

  /**
   * @param ProfilPendamping $pendamping
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(ProfilPendamping $pendamping)
  {
    if (!$pendamping->delete()) {
      throw new GeneralException('Error Delete Pendamping');
    }

    return true;
  }

  /**
   * Data statisik pendamping terkait peserta yang didampingi
   *
   * @param ProfilPendamping $pendamping
   * @return [
   * namaKelompokSasaran
   * jumlahPeserta
   * prosentase
   * ]
   */
  public function statistik(ProfilPendamping $pendamping)
  {
    if (!$pendamping) {
      throw new GeneralException('Error, pendamping kosong/null!');
    }

    $query = \DB::table('peserta_kelompok_sasaran')->select([
      'kelompok_sasaran_id',
      'ref_kelompok_sasaran.nama',
      \DB::raw('count(peserta_kelompok_sasaran.id) as jml')
    ])->join('ref_kelompok_sasaran','peserta_kelompok_sasaran.kelompok_sasaran_id', '=', 'ref_kelompok_sasaran.id')
    ->where('pendamping_id',$pendamping->id)
    ->where('ref_kelompok_sasaran.active',true)
    // ->where('periode',\Carbon\Carbon::now()->year)
    ->groupBy('kelompok_sasaran_id')
    ->get()
    ;

    if (!$query) return null;

    $total = $query->sum('jml');
    $out = $query->map(function($d) use ($total) {
      $persen = $total == 0 ? 0 : $d->jml/$total*100;
      $ks = KelompokSasaran::find($d->kelompok_sasaran_id);
      $o=[
        'id'=>$d->kelompok_sasaran_id,
        'slug_path'=>$ks->slug_path,
        'nama'=>$d->nama,
        'jumlah'=>$d->jml,
        'persen'=>$persen,
      ];
      return $o;
    });
    return $out;
  }
}

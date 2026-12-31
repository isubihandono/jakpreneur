<?php

namespace App\Repositories;

use Crypt;
use App\Models\Role;
use App\Models\User;
use App\Models\KodePos;
use Illuminate\Support\Arr;
use App\Models\ProfilPeserta;
use App\Models\UserReaktivasi;
use App\Models\RekrutmenSeleksi;
use App\Events\PesertaRegistered;
use App\Models\PesertaRegistrasi;
use Illuminate\Support\Facades\DB;
use App\Exceptions\GeneralException;
use App\Events\PesertaNonDkiRegistered;
use App\Events\PesertaSeleksiRegistered;
use App\Events\PartisipanSeleksiRegistered;
use App\Repositories\EloquentBaseRepository;
use App\Models\PesertaPraPkt;
use App\Models\UsersJenisUsaha;
use App\Models\UsersSKPDPengampu;
use App\Models\V2InformasiWeb;
use App\Repositories\Contracts\PesertaRegistrasiRepository;
/**
 * Class EloquentPesertaRegistrasiRepository.
 */
class EloquentPesertaRegistrasiRepository extends EloquentBaseRepository implements PesertaRegistrasiRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PesertaRegistrasi $peserta
   */
  public function __construct(PesertaRegistrasi $peserta)
  {
    parent::__construct($peserta);
  }

  /**
   * @param array $input
   *
   * @throws \Throwable
   * @throws \Exception
   *
   * @return \App\Models\User
   */
  public function register(array $input)
  {
    $dataCrypt = $input['data'];

    $reg = $this->make(
      Arr::only($input, [
        'nik',
        'kk',
        'email',
        'ponsel',
        'ktp_jakarta',  //true jika memiliki ktp jakarta, false jika bukan ktp jakarta
        'nama',
        'alamat',
        'jenis_kelamin',
        'tempat_lahir',
        'tgl_lahir',
        'agama',
        'status_kawin',
        'status_keluarga',
        'pendidikan',
        'pekerjaan',
        'kewarganegaraan',
        'no_rt',
        'no_rw',
        'kelurahan',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'kode_pos',
        'skpd_id'
      ])
    );

    if (!$reg->save()) {
      return false;
    }

    // upload ktp
    $upload_ktp = $input['upload_ktp'];
    if ($upload_ktp) {
      $reg->addMedia($upload_ktp)
        ->toMediaCollection('registrasi ktp');
    }

    // upload kk
    $upload_kk = $input['upload_kk'];
    if ($upload_kk) {
      $reg->addMedia($upload_kk)
        ->toMediaCollection('registrasi kk');
    }

    // upload ktp
    $upload_domisili = $input['upload_domisili'];
    if ($upload_domisili) {
      $reg->addMedia($upload_domisili)
        ->toMediaCollection('registrasi domisili');
    }

    $prapkt = PesertaPraPkt::where('nik', $input['nik'])->first();
    if($prapkt) {
      $prapkt->update([
        'is_active' => 0,
        'keterangan' => 'SUDAH REGISTRASI ULANG'
      ]);
    }


    if ($reg->ktp_jakarta) {
      //cek validasi via api dukcapil, dan menambahkan user baru jika valid dan notifikasi email ke user
      event(new PesertaRegistered($reg, $dataCrypt));
    } else {
      //cek validasi oleh kasatpel, dan notifikasi email ke user
      event(new PesertaNonDkiRegistered($reg));
    }

    return true;
  }

  public function registrasiSeleksi(RekrutmenSeleksi $seleksi, array $input)
  {
    $dataCrypt = $input['data'];

    $reg = $this->make(
      Arr::only($input, [
        'nik',
        'kk',
        'email',
        'ponsel',
        'ktp_jakarta',  //true jika memiliki ktp jakarta, false jika bukan ktp jakarta
        'nama',
        'alamat',
        'jenis_kelamin',
        'tempat_lahir',
        'tgl_lahir',
        'agama',
        'status_kawin',
        'status_keluarga',
        'pendidikan',
        'pekerjaan',
        'kewarganegaraan',
        'no_rt',
        'no_rw',
        'kelurahan',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'kode_pos',
      ])
    );

    if (!$reg->save()) {
      return false;
    }

    //cek validasi via api dukcapil,
    //jika valid menambahkan user baru dan notifikasi email ke user
    //dan mendaftartkan peserta tersebut sebagai partisipan seleksi
    event(new PesertaSeleksiRegistered($reg, $seleksi, $dataCrypt));

    return true;
  }

  private function save(PesertaRegistrasi $reg, array $input)
  {
    if (!$reg->save()) {
      return false;
    }

    //cek validasi via api dukcapil, dan menambahkan user baru jika valid dan notifikasi email ke user
    event(new PesertaRegistered($reg, null));

    return true;
  }

  public function destroy(PesertaRegistrasi $reg)
  {
    if (!$reg->delete()) {
      throw new GeneralException('Registrasi peserta tersebut tidak bisa dihapus!');
    }

    return true;
  }

  private function batchQuery(array $ids)
  {
    $query = $this->query()->whereIn('id', $ids);

    return $query;
  }

  public function batchDestroy(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      /** @var Post[] $posts */
      $regs = $query->get();

      foreach ($regs as $reg) {
        $this->destroy($reg);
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
  public function batchProcess(array $ids)
  {
    DB::transaction(function () use ($ids) {
      // $query = $this->batchQuery($ids);

      // if (! Gate::check('Manage Content')) {
      //     // Filter to only current user's regs
      //     $query->whereUserId(auth()->id());
      // }

      // if (Gate::check('Manage Content')) {
      //     if ($query->update(['status' => Post::PUBLISHED])) {
      //         return true;
      //     }
      // } else {
      //     // Set to moderation pending if no right to publish
      //     if ($query->update(['status' => Post::PENDING])) {
      //         return true;
      //     }
      // }

      throw new GeneralException('Registrasi peserta tidak dapat diproses!');
    });
  }

  /**
   * Memvalidasi Registrasi Secara Otomatis melalui cek NIK via api dukcapil
   *
   * @param PesertaRegistrasi $reg
   * @return boolean true:valid, false:invalid
   */
  public function validasiRegistrasi(PesertaRegistrasi $reg, $data = null, $partisipan = false)
  {
    if ($reg->ktp_jakarta) {
      $cek = null;
      if($reg) {
        $data = Crypt::decrypt($data);
        //NIK ada di dukcapil tapi nomor KK tidak sama dengan yang diinput
        //NO_KK ternyata di masking dengan xxxx sehingga gak akan cocok
        $reg->secret = "1234567890";  //buat random string 10 karakter untuk password
        $proses = DB::transaction(function () use ($cek, $reg, $data, $partisipan) {
          //daftarkan sebagai peserta baru
          try {
            $peserta = new ProfilPeserta();
            $user = new User();
            //ambil kodepos dari tabel referensi
            //get callback json response from request
            $dataRequest = $data->getData()->data;
            $postalCode = '';
            $kodepos = null;
            if(empty($dataRequest->data)){ //data kemendagri not found
              $postalCode = $reg->kode_pos;
            }else{
              $get = Crypt::decrypt($dataRequest->post);
              $get = json_decode($get);
              $kodepos = KodePos::select('kode_pos')
              ->where(\DB::raw('trim(id_prov)'), $get->NO_PROP)
              ->where(\DB::raw('trim(id_kota)'), $get->NO_KAB)
              ->where(\DB::raw('trim(id_kec)'), $get->NO_KEC)
              ->where(\DB::raw('trim(id_kel)'), $get->NO_KEL)
              ->first();
            }

            $profil = $peserta->create([
              'registrasi_id' => $reg->id,
              'nik' => $reg->nik,
              'kk' => $reg->kk,
              'email' => $reg->email,  //map to user->email
              'ponsel' => $reg->ponsel, //map to user->ponsel
              'nama' => $reg->nama,   //map to user->name
              'jenis_kelamin' => $reg->jenis_kelamin,
              'tempat_lahir' => $reg->tempat_lahir,
              'tgl_lahir' => $reg->tgl_lahir,
              'agama' => $reg->agama,
              'status_kawin' => $reg->status_kawin,
              'status_keluarga' => $reg->status_keluarga,
              'pendidikan' => $reg->pendidikan,
              'pekerjaan' => $reg->pekerjaan,
              'alamat' => $reg->alamat,
              'no_rt' => $reg->no_rt,
              'no_rw' => $reg->no_rw,
              'kelurahan' => $reg->kelurahan,
              'kecamatan' => $reg->kecamatan,
              'kabupaten' => $reg->kabupaten,
              'provinsi' => $reg->provinsi,
              'kode_pos' => !empty($kodepos) ? $kodepos->kode_pos : $postalCode,
              'skpd_id' => $reg->skpd_id
            ]);
            //buat user baru dengan username nik
            $login = $user->create([
              'name' => $reg->nama,
              'username' => $reg->nik,
              'ponsel' => $reg->ponsel,
              'alamat'  => $reg->alamat,
              'email' => $reg->email,
              'email_verified_at' => now(),
              'password' => bcrypt($reg->secret),
              'active' => true,
              'locale' => app()->getLocale(),
              'timezone' => config('app.timezone'),
              'profil_id' => $profil->id,
              'profil_type' => ProfilPeserta::class,
              'partisipan_seleksi' => $partisipan,
            ]);
            //@fix nama role peserta sebaiknya diambil dari config
            $pesertaRole = Role::where('name', 'masyarakat')->first();
            if ($pesertaRole) {
              $login->roles()->save($pesertaRole);
            }

              //Insert Reaktivasi
            $reaktivasi = UserReaktivasi::create([
              'user_id'           => $login->id,
              'nik'               => $reg->nik,
              'nomor_whatsapp'    => $reg->ponsel,
              'aktivasi_whatsapp' => true,
              'email'             => $reg->email,
              'aktivasi_email'    => false,
              'form_reaktivasi'   => true,
              'is_register'       => 1
            ]);
            if($reg->info_jakpreneur == 'lainnya'){
              $info_jakpreneur = $reg->info_jakpreneur_lainnya;
            } else {
              $info_jakpreneur = $reg->info_jakpreneur;
            }

            //Set Informasi
            V2InformasiWeb::create([
              'user_id'           => $login->id,
              'pemberi_informasi' => $info_jakpreneur,
              'active'            => true,
            ]);

            UsersSKPDPengampu::create([
              'user_id'           => $login->id,
              'skpd_pengampu'     => $reg->skpd_id,
            ]);

            //update status registrasi accept
            $reg->update([
              'status_validasi' => 'accept',
              'tgl_validasi' => \Carbon\Carbon::now(),
              'respon_validasi' => json_encode($cek),
              'catatan_validasi' => 'NIK terdaftar di data Dukcapil DKI Jakarta',
              'validated_by' => auth()->check() ? auth()->user()->username : '',
            ]);

            return true;
          } catch (\Exception $ex) {
            throw new GeneralException('Registrasi peserta tidak dapat diproses! ' . $ex->getMessage());
          }

          return false;
        });

        //kirim notifikasi penolakan ke email peserta tersebut
        // event(new PesertaRegisterRejected($reg)); //nonaktif notif email
        return false;
      }
      return false;
    } //end if ktp jakarta
    //proses untuk peserta dengan ktp non dki
    $reg->secret = "1234567890";  //buat random string 10 karakter untuk password
    $proses = DB::transaction(function () use ($reg) {
      //daftarkan sebagai peserta baru
      try {
        $peserta = new ProfilPeserta();
        $user = new User();
        $profil = $peserta->create([
          'registrasi_id' => $reg->id,
          'nik' => $reg->nik,
          'kk' => $reg->kk,
          'email' => $reg->email,  //map to user->email
          'ponsel' => $reg->ponsel, //map to user->ponsel
          'ktp_jakarta' => false,   //bukan ktp jakarta
          'nama' => $reg->nama,   //map to user->name
          'jenis_kelamin' => $reg->jenis_kelamin,
          'tempat_lahir' => $reg->tempat_lahir,
          'tgl_lahir' => $reg->tgl_lahir,
          'agama' => $reg->agama,
          'status_kawin' => $reg->status_kawin,
          'status_keluarga' => $reg->status_keluarga,
          'pendidikan' => $reg->pendidikan,
          'pekerjaan' => $reg->pekerjaan,
          'alamat' => $reg->alamat,
          'no_rt' => $reg->no_rt,
          'no_rw' => $reg->no_rw,
          'kelurahan' => $reg->kelurahan,
          'kecamatan' => $reg->kecamatan,
          'kabupaten' => $reg->kabupaten,
          'provinsi' => $reg->provinsi,
          'kode_pos' => $reg->kode_pos,
        ]);
        //buat user baru dengan username nik
        $login = $user->create([
          'name'              => $reg->nama,
          'username'          => $reg->nik,
          'ponsel'            => $reg->ponsel,
          'alamat'            => $reg->alamat,
          'email'             => $reg->email,
          'email_verified_at' => now(),
          'password'          => bcrypt($reg->secret),
          'active'            => true,
          'locale'            => app()->getLocale(),
          'timezone'          => config('app.timezone'),
          'profil_id' => $profil->id,
          'profil_type' => ProfilPeserta::class,
        ]);
        //@fix nama role peserta sebaiknya diambil dari config
        $pesertaRole = Role::where('name', 'masyarakat')->first();
        if ($pesertaRole) {
          $login->roles()->save($pesertaRole);
        }

        //Insert Reaktivasi
        $reaktivasi = UserReaktivasi::create([
          'user_id'           => $login->id,
          'nik'               => $reg->nik,
          'nomor_whatsapp'    => $reg->ponsel,
          'aktivasi_whatsapp' => true,
          'email'             => $reg->email,
          'aktivasi_email'    => false,
          'form_reaktivasi'   => true,
        ]);
        if($reg->info_jakpreneur == 'lainnya'){
          $info_jakpreneur = $reg->info_jakpreneur_lainnya;
        } else {
          $info_jakpreneur = $reg->info_jakpreneur;
        }

        //Set Informasi
        V2InformasiWeb::create([
          'user_id'           => $login->id,
          'pemberi_informasi' => $info_jakpreneur,
          'active'            => true,
        ]);

        UsersSKPDPengampu::create([
          'user_id'           => $login->id,
          'skpd_pengampu'     => $reg->skpd_id,
        ]);

        //update status registrasi accept
        $reg->update([
          'status_validasi' => 'accept',
          'tgl_validasi' => \Carbon\Carbon::now(),
          'respon_validasi' => 'peserta dengan ktp non dki',
          'catatan_validasi' => '',
          'validated_by' => auth()->check() ? auth()->user()->username : '',
        ]);

        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Registrasi peserta tidak dapat diproses! ' . $ex->getMessage());
      }

      return false;
    });

    if ($proses && $reg->ktp_jakarta) {
      //kirim username dan password ke email peserta tersebut
      // event(new PesertaRegisterAccepted($reg)); //nonaktif notif email
      return true;
    }
  } //end validasi registrasi

  /**
   * Memvalidasi Registrasi Secara Otomatis melalui cek NIK via api dukcapil
   *
   * @param PesertaRegistrasi $reg
   * @return boolean true:valid, false:invalid
   */
  public function validasiRegistrasiNonDki(PesertaRegistrasi $reg, array $input)
  {
    if ($reg->ktp_jakarta) {
      return false;
    }

    //update status registrasi
    $reg->update([
      'status_validasi' => $input['status_validasi'],
      'tgl_validasi' => \Carbon\Carbon::now(),
      'respon_validasi' => 'registrasi peserta dengan ktp non dki',
      'catatan_validasi' => $input['catatan_validasi'],
      'validated_by' => auth()->check() ? auth()->user()->username : '',
    ]);

    if ($input['status_validasi'] == 'reject') {
      // event(new PesertaRegisterNonDkiRejected($reg));
      return false;
    }

    //proses untuk peserta dengan ktp non dki
    $reg->secret = "1234567890";  //buat random string 10 karakter untuk password
    $proses = DB::transaction(function () use ($reg) {
      //daftarkan sebagai peserta baru
      try {
        // $peserta = new ProfilPeserta();
        // $user = new User();
        $profil = ProfilPeserta::create([
          'registrasi_id' => $reg->id,
          'nik' => $reg->nik,
          'kk' => $reg->kk,
          'email' => $reg->email,  //map to user->email
          'ponsel' => $reg->ponsel, //map to user->ponsel
          'ktp_jakarta' => false,   //bukan ktp jakarta
          'nama' => $reg->nama,   //map to user->name
          'jenis_kelamin' => $reg->jenis_kelamin,
          'tempat_lahir' => $reg->tempat_lahir,
          'tgl_lahir' => $reg->tgl_lahir,
          'agama' => $reg->agama,
          'status_kawin' => $reg->status_kawin,
          'status_keluarga' => $reg->status_keluarga,
          'pendidikan' => $reg->pendidikan,
          'pekerjaan' => $reg->pekerjaan,
          'alamat' => $reg->alamat,
          'no_rt' => $reg->no_rt,
          'no_rw' => $reg->no_rw,
          'kelurahan' => $reg->kelurahan,
          'kecamatan' => $reg->kecamatan,
          'kabupaten' => $reg->kabupaten,
          'provinsi' => $reg->provinsi,
          'kode_pos' => $reg->kode_pos,
          'skpd_id' => $reg->skpd_id,
        ]);
        //buat user baru dengan username nik
        $login = User::create([
          'name'              => $reg->nama,
          'username' => $reg->nik,
          'ponsel'             => $reg->ponsel,
          'alamat'  => $reg->alamat,
          'email'             => $reg->email,
          'email_verified_at' => now(),
          'password'          => bcrypt($reg->secret),
          'active'            => true,
          'locale'            => app()->getLocale(),
          'timezone'          => config('app.timezone'),
          'profil_id' => $profil->id,
          'profil_type' => ProfilPeserta::class,
        ]);
        //@fix nama role peserta sebaiknya diambil dari config
        $pesertaRole = Role::where('name', 'masyarakat')->first();
        if ($pesertaRole) {
          $login->roles()->save($pesertaRole);
        }

        //Insert Reaktivasi
        $reaktivasi = UserReaktivasi::create([
          'user_id'           => $login->id,
          'nik'               => $reg->nik,
          'nomor_whatsapp'    => $reg->ponsel,
          'aktivasi_whatsapp' => true,
          'email'             => $reg->email,
          'aktivasi_email'    => false,
          'form_reaktivasi'   => true,
          'is_register'       => 1
        ]);
        if($reg->info_jakpreneur == 'lainnya'){
          $info_jakpreneur = $reg->info_jakpreneur_lainnya;
        } else {
          $info_jakpreneur = $reg->info_jakpreneur;
        }

        //Set Informasi
        V2InformasiWeb::create([
          'user_id'           => $login->id,
          'pemberi_informasi' => $info_jakpreneur,
          'active'            => true,
        ]);

        //Create Jenis Usaha
        UsersJenisUsaha::create([
          // 'user_id'           => $login->id,
          'user_id'           => $reg->id,
          'jenis_usaha'       => $reg->jenis_usaha,
        ]);

        UsersSKPDPengampu::create([
          'user_id'           => $login->id,
          'skpd_pengampu'     => $reg->skpd_pengampu,
        ]);

        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Registrasi peserta tidak dapat diproses! ' . $ex->getMessage());
      }

      return false;
    });

    if ($proses) {
      //kirim username dan password ke email peserta tersebut
      // event(new PesertaRegisterNonDkiAccepted($reg)); //nonaktif notif email
      return true;
    }
  }

  public function validasiRegistrasiSeleksi(PesertaRegistrasi $reg, RekrutmenSeleksi $seleksi, $data)
  {
    $registered = $this->validasiRegistrasi($reg, $data, true);
    //daftarkan sebagai partisipan seleksi
    if ($registered) {
      if ($seleksi->status_registrasi == 'Tutup') {
        return false;
      }

      $peserta = $reg->profilPeserta;
      $pendaftar = $peserta->user;

      $terdaftar = $this->mendaftarSeleksi($seleksi, $pendaftar);
      if ($terdaftar) {
        //kirim email bahwa peserta tersebut sudah terdaftar di seleksi tersebut
        event(new PartisipanSeleksiRegistered($pendaftar, $seleksi));
      }
      return $terdaftar;
    }

    return false;
  }

  private function mendaftarSeleksi(RekrutmenSeleksi $record, $pendaftar)
  {
    $result = DB::transaction(function () use ($record, $pendaftar) {
      //jika sedang mengikuti seleksi di tahun berjalan maka tidak bisa mendaftar seleksi lagi
      $boleh = $pendaftar ? !$pendaftar->sedang_rekrutmen : false;
      if (!$boleh) throw new GeneralException('Tidak bisa proses pendaftaran seleksi. Peserta tersebut sedang mengikuti seleksi. Setiap peserta hanya boleh mengikuti satu seleksi dalam waktu bersamaan.');

      if (empty($record->id)) {
        throw new GeneralException('Pendaftaran seleksi tidak bisa diproses!');
      }

      $tahap = $record->tahapan->sortBy('urutan')->first();

      //cek jika sudah mendaftar sebelumnya maka abaikan
      $old = $tahap->partisipan->firstWhere('user_id', $pendaftar->id);
      if ($old) return $old;

      $profil = $pendaftar->profil;
      $in = [
        'user_id' => $pendaftar->id,
        'nik' => $profil->nik ? $profil->nik : '',
        'rekrutmen_tahapan_id' => $tahap->id,
      ];
      $out = $tahap->partisipan()->create($in);
      return $out;
    });

    return $result;
  }
}

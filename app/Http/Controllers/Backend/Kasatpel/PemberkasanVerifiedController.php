<?php

namespace App\Http\Controllers\Backend\Kasatpel;

use Gate, DB;
use App\Models\Pelatihan;
use Illuminate\Http\Request;
use App\Models\PesertaTahapan;
use App\Models\PesertaPelatihan;
use App\Models\ProfilPendamping;
use App\Utils\RequestSearchQuery;
use App\Models\PelatihanPemberkasan;
use Composer\DependencyResolver\Problem;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Backend\BackendController;
use App\Models\Skpd;
use App\Repositories\Contracts\PesertaTahapanRepository;
use App\Repositories\Contracts\PelatihanPemberkasanRepository;

class PemberkasanVerifiedController extends BackendController
{

  protected $pelatihan_pemberkasan;
  protected $peserta_tahapan;

  public function __construct(PelatihanPemberkasanRepository $pelatihan_pemberkasan, PesertaTahapanRepository $peserta_tahapan)
  {
    $this->pelatihan_pemberkasan = $pelatihan_pemberkasan;
    $this->peserta_tahapan = $peserta_tahapan;
  }

  public function show(PesertaPelatihan $verifikasi_pemberkasan)
  {
    return $verifikasi_pemberkasan;
  }

  public function pesertaPelatihan(Request $request)
  {
    $data = PesertaPelatihan::query()->whereIn('id', $request->ids)->get();

    $group = $data->mapToGroups(function ($item, $key) {
      return [$item['pelatihan_id'] => $item['id']];
    });

    $out = $group->map(function ($item, $key) {
      $pelatihan = Pelatihan::find($key);
      //hanya jadwal pelatihan yang aktif, kuota masih belum penuh, dan tanggal mulai belum lewat
      $angkatan = $pelatihan ? $pelatihan->angkatans()->actives()->orderBy('mulai', 'ASC')->get() : [];
      // $jadwal = $angkatan->filter(function ($item, $key) {
      //   return $item->sisa_kuota > 0 && $item->mulai->gt(\Carbon\Carbon::now());
      // });
      $jadwal = [];
      $angkatan->each(function ($item) use (&$jadwal) {
        // if ($item->sisa_kuota > 0 && $item->mulai->gt(\Carbon\Carbon::now())) {
        if ($item->mulai->gt(\Carbon\Carbon::now())) {
          $jadwal[] = $item;
        }
      });
      //jika oleh kasatpel maka hanya pendamping dibawah kasatpel tersebut saja
      if (auth()->user()->is_kasatpel) {
        $pendamping = ProfilPendamping::query()->actives()->where('kasatpel_id', optional(auth()->user()->profil)->id)->get();
      } else {
        $pendamping = ProfilPendamping::query()->actives()->where('skpd_id', optional($pelatihan->skpd)->id)->get();
      }
      $peserta = [];
      foreach ($item as $v) {
        $peserta[] = PesertaPelatihan::find($v);
      }
      return ['pelatihan' => $pelatihan, 'peserta' => $peserta, 'jadwal' => $jadwal, 'pendamping' => $pendamping];
    });

    $result = [];
    foreach ($out as $key => $value) {
      $result[] = $value;
    }

    return response()->json($result);
  }

  public function search(Request $request, $pelatihan = '')
  {
    $pelatihan = Pelatihan::findBySlug($pelatihan);
    //hanya peserta yang jenis pelatihannya itu di sudah diverifikasi dan belum diset jadwal/angkatan pelatihan
    //dan hanya pelatihan kewirausahaan (verifikator: pendamping)
    $profil = auth()->user()->profil;
    $query = PesertaPelatihan::query()
      ->leftJoin('pelatihan_pemberkasan', 'pelatihan_pemberkasan.peserta_pelatihan_id', '=', 'peserta_pelatihan.id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_pelatihan.peserta_id')
      ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.id', '=', 'peserta_pelatihan.peserta_kelompok_sasaran_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->where('ref_kelompok_sasaran.verifikator', 'pendamping')
      ->where('pelatihan_pemberkasan.status', 'verifikasi_diterima')
      ->whereNull('peserta_pelatihan.pelatihan_angkatan_id');

    $kode_lama = optional($profil->skpd)->kode_lama;
    $skpd_id = optional($profil->skpd)->id;
    if (!empty($kode_lama)) {
      $kodes = explode(",", $kode_lama);
      $ids = Skpd::whereIn('kode', $kodes)->get()->pluck('id');
      $skpd_ids = $ids->merge($skpd_id);
      // $query = $query->whereIn('ref_pelatihan.skpd_id', $skpd_ids)
      //   ->orWhereIn('profil_peserta.skpd_id', $skpd_ids);
      $query = $query->where(function ($q) use ($skpd_ids) {
        $q->whereIn('ref_pelatihan.skpd_id', $skpd_ids)
          ->orWhereIn('profil_peserta.skpd_id', $skpd_ids);
      });
      $request->merge(['req_skpd' =>$skpd_ids]);
    } else {
      // $query = $query->where('ref_pelatihan.skpd_id', optional($profil->skpd)->id);
      $query = $query->where(function ($q) use ($skpd_id) {
        $q->where('ref_pelatihan.skpd_id', $skpd_id)
          ->orWhere('profil_peserta.skpd_id', $skpd_id);
      });
      $request->merge(['req_skpd' =>$skpd_id]);
    }

    if (isset($pelatihan->id))  //jika diminta untuk difilter menurut pelatihan
    {
      $query = $query->where('peserta_pelatihan.pelatihan_id', $pelatihan->id);
      $request->merge(['req_pelatihan' => $pelatihan->id]);
    }

    if ($request->get('exportData')) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'ref_pelatihan.nama'
      ]);

      return $requestSearchQuery->export(
        [
          'profil_peserta.nama',
          'profil_peserta.nik',
          'profil_peserta.email',
          'profil_peserta.ponsel',
          'profil_peserta.alamat',
          'ref_pelatihan.nama',
          'pelatihan_pemberkasan.created_at',
        ],
        [
          'Nama Lengkap',
          'Nomor Induk Kependudukan',
          'Email',
          'Nomor HP',
          'Alamat',
          'Pelatihan',
          'Tanggal Pemberkasan',
        ],
        'peserta_pemberkasan_pkt'
      );
    }

    $cache_key = PesertaPelatihan::CACHE_TAG . '-berkasverified-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaPelatihan::CACHE_TAG, PelatihanPemberkasan::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'profil_peserta.nama',
        'profil_peserta.nik',
        'profil_peserta.email',
        'profil_peserta.ponsel',
        'profil_peserta.alamat',
        'ref_pelatihan.nama'
      ]);

      return $requestSearchQuery->result([
        'peserta_pelatihan.id',
        'peserta_pelatihan.peserta_id',
        'peserta_pelatihan.pelatihan_id',
        'peserta_pelatihan.pelatihan_angkatan_id',
        'peserta_pelatihan.peserta_kelompok_sasaran_id',
        'peserta_pelatihan.created_at',
      ]);
    });
    return $data;
  }

  public function count(Request $request, $pelatihan = '')
  {
    $pelatihan = Pelatihan::findBySlug($pelatihan);
    //hanya peserta yang jenis pelatihannya itu di sudah diverifikasi dan belum diset jadwal/angkatan pelatihan
    //dan hanya pelatihan kewirausahaan (verifikator: pendamping)
    $profil = auth()->user()->profil;
    $query = PesertaPelatihan::query()
      ->leftJoin('pelatihan_pemberkasan', 'pelatihan_pemberkasan.peserta_pelatihan_id', '=', 'peserta_pelatihan.id')
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_pelatihan.peserta_id')
      ->join('ref_pelatihan', 'ref_pelatihan.id', '=', 'peserta_pelatihan.pelatihan_id')
      ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.id', '=', 'peserta_pelatihan.peserta_kelompok_sasaran_id')
      ->join('ref_kelompok_sasaran', 'ref_kelompok_sasaran.id', '=', 'peserta_kelompok_sasaran.kelompok_sasaran_id')
      ->where('ref_kelompok_sasaran.verifikator', 'pendamping')
      ->where('pelatihan_pemberkasan.status', 'verifikasi_diterima')
      ->whereNull('peserta_pelatihan.pelatihan_angkatan_id');

    $kode_lama = optional($profil->skpd)->kode_lama;
    $skpd_id = optional($profil->skpd)->id;
    if (!empty($kode_lama)) {
      $kodes = explode(",", $kode_lama);
      $ids = Skpd::whereIn('kode', $kodes)->get()->pluck('id');
      $skpd_ids = $ids->merge($skpd_id);
      // $query = $query->whereIn('ref_pelatihan.skpd_id', $skpd_ids)
      //   ->orWhereIn('profil_peserta.skpd_id', $skpd_ids);
      $query = $query->where(function ($q) use ($skpd_ids) {
        $q->whereIn('ref_pelatihan.skpd_id', $skpd_ids)
          ->orWhereIn('profil_peserta.skpd_id', $skpd_ids);
      });
    } else {
      // $query = $query->where('ref_pelatihan.skpd_id', optional($profil->skpd)->id);
      $query = $query->where(function ($q) use ($skpd_id) {
        $q->where('ref_pelatihan.skpd_id', $skpd_id)
          ->orWhere('profil_peserta.skpd_id', $skpd_id);
      });
    }

    return $query->count();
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
      'pelatihan_angkatan_id' => 'required',
      'pendamping_id' => 'required',
      'peserta' => 'required',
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
    // $this->validator($request->all())->validate();  //this will throw error 422 if validation fail

    $input = $request->input();
    $saved = DB::transaction(function () use ($input) {
      try {
        foreach ($input as $in) {
          foreach ($in['peserta'] as $pid) {
            //set angkatan peserta
            $pp = PesertaPelatihan::find($pid);
            $peserta_pemberkasan = $pp->berkasPendaftaran;
            if ($pp) {
              $pp->pelatihan_angkatan_id = $in['pelatihan_angkatan_id'];
              $pp->save();
              //set Pendamping
              $pks = $pp->pesertaKelompokSasaran;
              if ($pks) {
                if ($in['pendamping_id']) {
                  $pks->pendamping_id = $in['pendamping_id'];
                }
                $pks->save();
              }
            }
            if ($peserta_pemberkasan) {
              $this->naikTahapan($peserta_pemberkasan);
            }
            //TODO: notify peserta bahwa telah dialokasikan jadwal pelatihan
          }
        }
      } catch (\Exception $ex) {
        \Log::debug('Error saat simpan set jadwal dan pendamping' . $ex->getMessage());
        return false;
      }
      return true;
    });

    return $saved ? $this->redirectResponse($request, 'Set Jadwal Pelatihan dan Pendamping Peserta BERHASIL disimpan!')
      : $this->redirectResponse($request, 'Set Jadwal Pelatihan dan Pendamping Peserta GAGAL disimpan!');
  }

  public function update($verifikasi_pemberkasan, Request $request)
  {
    $verifikasi_pemberkasan = PelatihanPemberkasan::findBySlug($verifikasi_pemberkasan);
    $verifikasi_pemberkasan->fill([
      'status' => $request->status_verifikasi_berkas,
      'catatan_verifikasi' => $request->catatan_verifikasi_berkas,
      'verifikator' => auth()->user()->id
    ]);

    $saved = $this->pelatihan_pemberkasan->save($verifikasi_pemberkasan, $request->input(), null);

    //TODO: notify peserta that berkas status has changed
    return $saved ? $this->redirectResponse($request, 'Verifikasi Dokumen Pemberkasan BERHASIL disimpan!')
      : $this->redirectResponse($request, 'Verifikasi Dokumen Pemberkasan GAGAL disimpan!');
  }

  public function destroy(PesertaPelatihan $verifikasi_pemberkasan, Request $request)
  {
    $verifikasi_pemberkasan = PesertaPelatihan::findBySlug($verifikasi_pemberkasan);
    $verifikasi_pemberkasan->berkasPendaftaran->delete();

    return $this->redirectResponse($request, 'Berkas Pendaftaran telah BERHASIL dihapus!');
  }

  // private function naikTahapan($pelatihan_pemberkasan)
  // {
  //   $pelatihan_pemberkasan = PelatihanPemberkasan::findBySlug($pelatihan_pemberkasan);
  //   //maka juga naik tahapan
  //   $peserta_tahapan = optional(optional($pelatihan_pemberkasan->pesertaPelatihan)->pesertaKelompokSasaran)->pesertaTahapans()->orderBy('created_at', 'ASC')->first();
  //   if ($peserta_tahapan) {
  //     $peserta_tahapan->fill([
  //       'tgl_validasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
  //       'validated_by' => auth()->user()->id,
  //       'active' => false,
  //       'status' => 'tervalidasi',
  //       'selesai' => true,
  //     ]);
  //     $peserta_tahapan->save();
  //     $naik = $this->prosesNaikTahapan($peserta_tahapan);
  //     if ($naik) {
  //       \Log::notice('Pemberkasan telah diverifikasi dan berhasi naik tahapan berikutnya.');
  //     } else {
  //       \Log::notice('Pemberkasan telah diverifikasi namun gagal naik tahapan berikutnya.');
  //     }
  //   } else {
  //     \Log::notice('Pemberkasan telah diverifikasi namun gagal naik tahapan berikutnya.');
  //   }
  // }

  // private function prosesNaikTahapan($peserta_tahapan)
  // {
  //   $peserta_tahapan = PesertaTahapan::findBySlug($peserta_tahapan);
  //   DB::transaction(function () use ($peserta_tahapan) {
  //     //ambil tahapan berikutnya dari tahapan di kelompok_sasaran
  //     try {
  //       $current = $peserta_tahapan->tahapan;
  //       $nexts = $peserta_tahapan->kelompokSasaran->tahapans()->where('urutan', '>', $current->urutan)->orderBy('urutan', 'ASC')->get();
  //       if (count($nexts) > 0)
  //       {
  //         foreach ($nexts as $next) {
  //           $new = PesertaTahapan::firstOrCreate([
  //             'peserta_id' => $peserta_tahapan->peserta_id,
  //             'peserta_kelompok_sasaran_id' => $peserta_tahapan->peserta_kelompok_sasaran_id,
  //             'tahapan_id' => $next->id,
  //             'active' => true,
  //           ]);
  //         }
  //       }
  //     } catch (\Exception $ex) {
  //       return false;
  //     }

  //     return true;
  //   });

  //   return true;
  // }

  private function naikTahapan(PelatihanPemberkasan $pelatihan_pemberkasan)
  {
    //maka juga naik tahapan
    $peserta_tahapan = optional(optional($pelatihan_pemberkasan->pesertaPelatihan)->pesertaKelompokSasaran)->pesertaTahapans()->orderBy('created_at', 'ASC')->first();
    if ($peserta_tahapan) {
      $peserta_tahapan->fill([
        'tgl_validasi' => \Carbon\Carbon::now()->format('Y-m-d H:i:s'),
        'validated_by' => auth()->user()->id,
        'active' => false,
        'status' => 'tervalidasi',
        'selesai' => true,
      ]);
      $peserta_tahapan->save();
      $naik = $this->prosesNaikTahapan($peserta_tahapan);
      if ($naik) {
        \Log::notice('Pemberkasan telah diverifikasi dan berhasi naik tahapan berikutnya.');
      } else {
        \Log::notice('Pemberkasan telah diverifikasi namun gagal naik tahapan berikutnya.');
      }
    } else {
      \Log::notice('Pemberkasan telah diverifikasi namun gagal naik tahapan berikutnya.');
    }
  }

  public function prosesNaikTahapan(PesertaTahapan $peserta_tahapan)
  {
    DB::transaction(function () use ($peserta_tahapan) {
      //ambil tahapan berikutnya dari tahapan di kelompok_sasaran
      try {
        // $current = $peserta_tahapan->tahapan;
        // $next = $peserta_tahapan->kelompokSasaran->tahapans()->where('urutan', '>', $current->urutan)->orderBy('urutan', 'ASC')->first();
        $tahapan_pelatihan = config('pkt.tahapan_pelatihan', 2);
        $next = $peserta_tahapan->kelompokSasaran->tahapans()->where('urutan', $tahapan_pelatihan)->first();
        if ($next) {
          $new = PesertaTahapan::firstOrCreate([
            'peserta_id' => $peserta_tahapan->peserta_id,
            'peserta_kelompok_sasaran_id' => $peserta_tahapan->peserta_kelompok_sasaran_id,
            'tahapan_id' => $next->id,
            'active' => true,
          ]);
        }
      } catch (\Exception $ex) {
        return false;
      }

      return true;
    });

    return true;
  }
}

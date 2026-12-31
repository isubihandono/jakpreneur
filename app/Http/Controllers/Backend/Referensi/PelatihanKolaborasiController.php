<?php

namespace App\Http\Controllers\Backend\Referensi;

use App\Models\Skpd;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\PltKolaborator;
use App\Models\PesertaPltKolaborator;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\PelatihanKolaborasiListResource;
use App\Repositories\Contracts\PesertaTahapanRepository;
use App\Http\Resources\PesertaPelatihanKolaborasiListResource;

class PelatihanKolaborasiController extends BackendController
{
  protected $peserta_tahapan;

  public function __construct(PesertaTahapanRepository $peserta_tahapan)
  {
    $this->peserta_tahapan = $peserta_tahapan;
  }

  public function list(Request $request)
  {
    $search = $request->get('search');
    $skpd_id = $request->get('skpd_id', optional(optional(auth()->user()->profil)->skpd)->id);
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $tahun = $request->get('tahun', date('Y'));

    $column = [
      'created_at' => 'ref_pelatihan_kolaborator.created_at',
      'nama' => 'ref_pelatihan_kolaborator.nama_pelatihan',
      'lokasi' => 'ref_pelatihan_kolaborator.lokasi_pelatihan',
      'skpd' => 'ref_skpd.nama',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'ref_pelatihan_kolaborator.nama_pelatihan' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');

    $query = PltKolaborator::query()
      ->select([
        'ref_pelatihan_kolaborator.id',
        'ref_pelatihan_kolaborator.skpd_id',
        'ref_pelatihan_kolaborator.is_pelatihan_ksbb',
        'ref_pelatihan_kolaborator.tanggal_pelatihan_selesai',
        'ref_pelatihan_kolaborator.nama_penyelenggara',
        'ref_pelatihan_kolaborator.nama_pelatihan',
        config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.lokasi_pelatihan' : \DB::raw('TO_CHAR(SUBSTR(ref_pelatihan_kolaborator.lokasi_pelatihan,0,3999)) as lokasi_pelatihan'),
        config('database.default') == 'mysql' ? 'ref_pelatihan_kolaborator.keterangan_pelatihan' : \DB::raw('TO_CHAR(SUBSTR(ref_pelatihan_kolaborator.keterangan_pelatihan,0,3999)) as keterangan_pelatihan'),
        'ref_pelatihan_kolaborator.tanggal_pelatihan',
        'ref_pelatihan_kolaborator.jumlah_kuota',
        'ref_pelatihan_kolaborator.created_by',
        'ref_pelatihan_kolaborator.created_at'
      ])
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan_kolaborator.skpd_id')
      ->when($tahun, function ($query, $tahun) {
        return $query->whereRaw(config('database.default') == 'mysql' ?
          \DB::raw('YEAR(ref_pelatihan_kolaborator.tanggal_pelatihan) = ' . $tahun) : \DB::raw('EXTRACT(YEAR FROM ref_pelatihan_kolaborator.tanggal_pelatihan) = ' . $tahun));
      })
      ->when($skpd_id, function ($query, $skpd_id) {
        $skpd = Skpd::find($skpd_id);
        $skpd_ids = $this->mappingSkpd($skpd->kode);
        return $query->whereIn('ref_skpd.id', $skpd_ids);
      })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_pelatihan_kolaborator.nama_pelatihan) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(ref_pelatihan_kolaborator.lokasi_pelatihan) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);

    $cache_key = PltKolaborator::CACHE_TAG . '-list-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PltKolaborator::CACHE_TAG . $skpd_id])->remember($cache_key, $cache_time, function () use ($page, $query, $perpage) {
      if (!$page) {
        return $query->get();
      }
      return $query->paginate($perpage);
    });

    return PelatihanKolaborasiListResource::collection($data);
  }

  public function listPeserta(PltKolaborator $model, Request $request)
  {
    $search = $request->get('search');
    $skpd_id = $request->get('skpd_id', optional(optional(auth()->user()->profil)->skpd)->id);
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $column = [
      'created_at' => 'peserta_pelatihan.created_at',
      'nama' => 'profil_peserta.nama',
      'status_absensi' => 'peserta_pelatihan.status_absensi',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'profil_peserta.nama' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $out = PesertaPltKolaborator::select([
      'peserta_pelatihan_kolaborasi.id',
      'peserta_pelatihan_kolaborasi.peserta_id',
      'peserta_pelatihan_kolaborasi.pelatihan_kolab_id',
      'peserta_pelatihan_kolaborasi.status_validasi', //null:menuggu, 1:terverifikasi, 2: tervalidasi
      'peserta_pelatihan_kolaborasi.status_absensi', //menunggu,hadir,absen
      'peserta_pelatihan_kolaborasi.catatan',
      'peserta_pelatihan_kolaborasi.created_at',
    ])
      ->join('profil_peserta', 'profil_peserta.id', '=', 'peserta_pelatihan_kolaborasi.peserta_id')
      ->join('ref_pelatihan_kolaborator', 'ref_pelatihan_kolaborator.id', '=', 'peserta_pelatihan_kolaborasi.pelatihan_kolab_id')
      ->join('ref_skpd', 'ref_skpd.id', '=', 'ref_pelatihan_kolaborator.skpd_id')
      ->where('peserta_pelatihan_kolaborasi.pelatihan_kolab_id', $model->id)
      ->when($skpd_id, function ($query, $skpd_id) use (&$request) {
        $skpd = Skpd::find($skpd_id);
        $skpd_ids = $this->mappingSkpd($skpd->kode);
        if (!auth()->user()->isAdminUmkm()) {
          $request->merge(['req_skpd_ids' => $skpd_ids]);
          return $query->whereIn('ref_pelatihan_kolaborator.skpd_id', $skpd_ids);
        }
        return $query;
      })
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(profil_peserta.nama) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(profil_peserta.alamat) like '%" . strtoupper($search) . "%'")
            ->orWhereRaw("UPPER(profil_peserta.nik) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);

    $cache_key = PesertaPltKolaborator::CACHE_TAG . '-list-' . $model->id . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([PesertaPltKolaborator::CACHE_TAG . $model->id])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return PesertaPelatihanKolaborasiListResource::collection($data);
  }

  public function addPeserta(Request $request)
  {
    // $this->authorize('Manage Content');
    $data = request()->validate([
      'peserta_id' => 'required',
      'pelatihan_kolab_id' => 'required',
      'status_absensi' => 'nullable',
    ]);

    try {
      $peserta = ProfilPeserta::find($data['peserta_id']);
      if ($peserta) {
        $pks = $peserta->kelompok_sasaran_active;
        if ($pks) {
          $exist = PesertaPltKolaborator::where([
            'peserta_id' => $peserta->id,
            'pelatihan_kolab_id' => $data['pelatihan_kolab_id'],
          ])->first();
          if ($exist) return response()->json(['status' => true, 'data' => new PesertaPelatihanKolaborasiListResource($exist), 'message' => 'Tambah peserta pelatihan BERHASIL disimpan!'], 200);
          $in = [
            'peserta_id' => $peserta->id,
            'pelatihan_kolab_id' => $data['pelatihan_kolab_id'],
            'status_absensi' => 'menunggu',
          ];
          $saved = PesertaPltKolaborator::create($data);
          // if ($saved && $data['status_absensi'] == 'hadir') {
          //   $this->peserta_tahapan->inputTahapan(2, $peserta->id, $pks->id);
          // }
        }
      }
      return $saved ? response()->json(['status' => true, 'data' => new PesertaPelatihanKolaborasiListResource($saved), 'message' => 'Tambah peserta pelatihan BERHASIL disimpan!'], 200) : response()->json(['status' => false, 'message' => 'Tambah peserta pelatihan GAGAL disimpan!'], 504);
    } catch (\Exception $error) {
      return response()->json(['status' => false, 'message' => 'Tambah peserta pelatihan GAGAL disimpan! ' . $error->getMessage()], 504);
    }
  }

  public function addPesertaMulti(Request $request)
  {
    // $this->authorize('Manage Content');
    $data = request()->validate([
      'peserta_id' => 'required',
      'pelatihan_kolab_id' => 'required',
      'status_absensi' => 'nullable',
    ]);

    try {
      $add = [];
      foreach ($data['peserta_id'] as $peserta_id) {
        $peserta = ProfilPeserta::find($peserta_id);
        if ($peserta) {
          $pks = $peserta->kelompok_sasaran_active;
          if ($pks) {
            $in = [
              'peserta_id' => $peserta->id,
              'pelatihan_kolab_id' => $data['pelatihan_kolab_id'],
              'status_absensi' => 'menunggu',
            ];
            $exist = PesertaPltKolaborator::where([
              'peserta_id' => $peserta->id,
              'pelatihan_kolab_id' => $data['pelatihan_kolab_id'],
            ])->first();
            if ($exist) continue; //sudah terdaftar, skip aja
            $saved = PesertaPltKolaborator::create($in);
            if ($saved) {
              // $this->peserta_tahapan->inputTahapan(2, $peserta->id, $pks->id);
              $add[] = new PesertaPelatihanKolaborasiListResource($saved);
            }
          }
        }
      }

      return response()->json(['status' => true, 'data' => $add, 'message' => 'Tambah peserta pelatihan BERHASIL disimpan!'], 200);

      // return count($add) > 0 ? response()->json(['status' => true, 'data' => $add, 'message' => 'Tambah peserta pelatihan BERHASIL disimpan!'], 200)
      //   : response()->json(['status' => false, 'message' => 'Tambah peserta pelatihan GAGAL disimpan!'], 504);
    } catch (\Exception $error) {
      return response()->json(['status' => false, 'message' => 'Tambah peserta pelatihan GAGAL disimpan! ' . $error->getMessage()], 504);
    }
  }

  public function absensiPeserta(PesertaPltKolaborator $model, Request $request)
  {
    // $this->authorize('Manage Content');
    $data = request()->validate([
      'status_absensi' => 'required',
    ]);

    try {
      $model->status_absensi = $data['status_absensi'];
      $saved = $model->save();
      if (!$saved) return response()->json(['status' => false, 'message' => 'Absensi peserta pelatihan GAGAL disimpan!'], 504);
      $peserta = $model->peserta;
      $pks = $peserta->kelompok_sasaran_active;
      if ($data['status_absensi'] == 'hadir') {
        $this->peserta_tahapan->inputTahapan(2, $peserta->id, $pks->id);
      } else {
        $this->peserta_tahapan->removeTahapan(2, $peserta->id, $pks->id);
      }
      return response()->json(['status' => true, 'data' => new PesertaPelatihanKolaborasiListResource($model), 'message' => 'Absensi peserta pelatihan BERHASIL disimpan!'], 200);
    } catch (\Exception $error) {
      return response()->json(['status' => false, 'message' => 'Absensi peserta pelatihan GAGAL disimpan! ' . $error->getMessage()], 504);
    }
  }

  public function deletePeserta(PesertaPltKolaborator $model)
  {
    // $this->authorize('Manage Content');
    $peserta = $model->peserta;
    $pks = $peserta->kelompok_sasaran_active;
    $deleted = $model->delete();
    //hapus peserta tahapan jika ternyata tidak ada pelatihan lainnya yg dihadiri
    $data = PesertaPltKolaborator::where('peserta_id', $model->peserta_id)->where('status_absensi', 'hadir')->first();
    if (!$data) {
      $this->peserta_tahapan->removeTahapan(2, $peserta->id, $pks->id);
    }

    return $deleted ? response()->json(['status' => true, 'data' => new PesertaPelatihanKolaborasiListResource($model), 'message' => 'Data pendaftaran pelatihan BERHASIL dihapus!'], 200) : response()->json(['status' => false, 'message' => 'Data pendaftaran pelatihan GAGAL dihapus!'], 504);
  }
}

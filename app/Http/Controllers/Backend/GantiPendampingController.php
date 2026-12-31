<?php namespace App\Http\Controllers\Backend;

use App\Exceptions\GeneralException;
use App\Http\Resources\GantiPendampingResource;
use App\Models\PendampingPengganti;
use Illuminate\Http\Request;
use App\Repositories\Contracts\ProfilPendampingRepository;
use App\Repositories\Contracts\ProfilPesertaRepository;
use App\Models\PesertaKelompokSasaran;
use App\Models\ProfilPeserta;
use App\Utils\RequestSearchQueryOracle;

class GantiPendampingController extends BackendController
{
  protected $pendamping;

  protected $peserta;

  public function __construct(ProfilPendampingRepository $pendamping,ProfilPesertaRepository $peserta)
  {
    // $this->middleware('auth');

    $this->pendamping = $pendamping;
    $this->peserta = $peserta;
  }

  /**
   * daftar peserta dibawah koordinasi pendamping tersebut
   *
   * @param [type] $nrk
   * @return void
   */
  public function getPesertaPendamping(Request $request, $idphl)
  {
    $search = $request->get('search');

    $pendamping = $this->pendamping->query()
      ->where('idphl', $idphl)
      ->where('skpd_id', $request->skpd)
      ->first();
    if (!$pendamping) return ['items' => []];

    $cache_key = ProfilPeserta::CACHE_TAG . md5($pendamping->id) . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([ProfilPeserta::CACHE_TAG, PesertaKelompokSasaran::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $search, $pendamping) {
      $item = ProfilPeserta::select([
        'peserta_kelompok_sasaran.id as id_pks',
        'profil_peserta.id',
        'profil_peserta.nik',
        'profil_peserta.nama',
        'profil_peserta.email',
        'profil_peserta.ponsel',
      ])
        ->join('peserta_kelompok_sasaran', 'peserta_kelompok_sasaran.peserta_id', '=', 'profil_peserta.id')
        ->where('peserta_kelompok_sasaran.pendamping_id', $pendamping->id);

      if ($search) {
        $item = $item->whereRaw("UPPER(profil_peserta.nik) like '%" . strtoupper($search) . "%'");
      }

      // $result = $item->get();

      $requestSearchQuery = new RequestSearchQueryOracle($request, $item, [
        'profil_peserta.nik',
      ]);
      $result = $requestSearchQuery->result();
      return GantiPendampingResource::collection($result);

      // $out = $result->map(function ($item) {
      //   return [
      //     'id' => $item->id_pks, //id PesertaKelompokSasaran
      //     'slug_path' => $item->slug_path,
      //     'nik' => $item->nik,
      //     'nama' => $item->nama,
      //     'email' => $item->email,
      //     'ponsel' => $item->ponsel,
      //     'nama_skpd' => $item->nama_skpd,
      //     'photo' => $item->photo,
      //   ];
      // });

      // return [
      //   'items' => $out
      // ];
    });
    return $data;
  }

  public function mutasi(Request $request)
  {
    $diganti = $request->pendamping_diganti;
    $pengganti = $request->pendamping_pengganti;
    $peserta = $request->peserta;

    $pendamping = new PendampingPengganti();
    $pendamping->pendamping_awal = $diganti['id'];
    $pendamping->pendamping_baru = $pengganti['id'];
    $pendamping->keterangan = '-';
    $pendamping->diubah_oleh = auth()->id();

    \DB::transaction(function () use ($pendamping, $peserta, $pengganti) {
      foreach ($peserta as $pid) {
        $pks = PesertaKelompokSasaran::find($pid);
        $pks->update(['pendamping_id' => $pengganti['id']]);
      }

      if (!$pendamping->save()) {
        throw new GeneralException('Simpan Mutasi Pendamping GAGAL!');
      }

      return true;
    });


    $message = 'Mutasi Pendamping dari '.$diganti['nama'].' ('.$diganti['idphl'].') ke Pendamping '.$pengganti['nama'].' ('. $pengganti['idphl'].') telah selesai diproses';
    return $this->redirectResponse($request, $message, $type = 'success');
  }
}

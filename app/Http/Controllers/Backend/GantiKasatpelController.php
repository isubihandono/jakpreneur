<?php namespace App\Http\Controllers\Backend;

use App\Exceptions\GeneralException;
use App\Models\KasatpelPengganti;
use Illuminate\Http\Request;
use App\Repositories\Contracts\ProfilKasatpelRepository;
use App\Repositories\Contracts\ProfilPendampingRepository;

class GantiKasatpelController extends BackendController
{
  protected $kasatpel;

  protected $pendamping;

  public function __construct(ProfilKasatpelRepository $kasatpel,ProfilPendampingRepository $pendamping)
  {
    // $this->middleware('auth');

    $this->kasatpel = $kasatpel;
    $this->pendamping = $pendamping;
  }

  /**
   * daftar pendamping dibawah koordinasi kasatpel tersebut
   *
   * @param [type] $nrk
   * @return void
   */
  public function getPendampingKasatpel($id)
  {
    $kasatpel = $this->kasatpel->query()->where('id',$id)->first();
    if (! $kasatpel) return ['items'=>[]];
    $rows = $kasatpel->pendampings;
    $result = $rows->map(function ($row) {
      return [
        'id' => $row->id,
        'slug_path' => $row->slug_path,
        'idphl' => $row->idphl,
        'nama' => $row->nama,
        'email' => $row->email,
        'ponsel' => $row->ponsel,
        'nama_skpd' => $row->nama_skpd,
        'photo' => $row->photo,
      ];
    });
    return [
      'items' => $result,
    ];
  }

  public function mutasi(Request $request)
  {
    $diganti = $request->kasatpel_diganti;
    $pengganti = $request->kasatpel_pengganti;
    $pendamping = $request->pendamping;

    $plt = new KasatpelPengganti;
    $plt->kasatpel_awal = $diganti['id'];
    $plt->kasatpel_baru = $pengganti['id'];
    $plt->diubah_oleh = auth()->id();

    \DB::transaction(function () use ($plt, $pendamping, $pengganti) {
      foreach ($pendamping as $pid) {
        $this->pendamping->updateById($pid,['kasatpel_id'=>$pengganti['id']]);
      }

      $plt->diubah_oleh = auth()->id();
      if (!$plt->save()) {
        throw new GeneralException('Simpan Kasatpel Pengganti Tetap GAGAL!');
      }

      return true;
    });

    $message = 'Mutasi Kasatpel dari '.$diganti['nama'].' ('.$diganti['nrk'].') ke Kasatpel '.$pengganti['nama'].' ('. $pengganti['nrk'].') telah selesai diproses';
    return $this->redirectResponse($request, $message, $type = 'success');
  }
}

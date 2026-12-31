<?php

namespace App\Http\Controllers\Backend\Peserta;

use App\Models\PesertaIndikator;
use App\Models\PesertaKelompokSasaran;
use Illuminate\Http\Request;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\EventPesertaIndikatorResource;
use App\Models\EventPesertaIndikator;
use App\Models\PesertaAktifHistory;
use App\Models\PesertaIndikatorPra;
use Carbon\Carbon;

class PesertaIndikatorController extends BackendController
{
  /**
   * @param StorePesertaIndikator $request
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $tanggal = \Carbon\Carbon::parse($request->tanggal);
    $tanggal = $tanggal->toDateString();
    $details = NULL;

    if (!$request->tanggal) {
      return $this->redirectResponse($request, 'Peserta Indikator gagal di simpan tanggal harap di isi.', 'error');
    }

    if (auth()->user()->is_pendamping) {
      $peserta_id = $request->peserta_id;
    } else {
      $peserta_id = auth()->user()->profil->id;
    }

    $saved = null;
    if ($request->jenis_indikator == 'omset') {
      $nilai = $request->omset;
    } else if ($request->jenis_indikator == 'aset') {
      $nilai = $request->total_aset;
      $details = [
        'aset_tidak_tetap' => $request->aset_tidak_tetap,
        'aset_tetap' => $request->aset_tetap,
      ];

    } else if ($request->jenis_indikator == 'tenaga_kerja') {
      $nilai = $request->tenaga_kerja;
    }

    if (auth()->user()->is_peserta) {
      $data = [
        'peserta_id' => $peserta_id,
        'tanggal_input' => $tanggal,
        'nilai' => $nilai,
        'jenis_indikator' => $request->jenis_indikator,
        'jenis_input' => $request->jenis_input,
        'details' => $details ? json_encode($details) : $details,
        'created_by' => '',
        'is_validated' => 1,
        'tgl_validasi' => $tanggal,
      ];
    } else {
      $data = [
        'peserta_id' => $peserta_id,
        'tanggal_input' => $tanggal,
        'nilai' => $nilai,
        'jenis_indikator' => $request->jenis_indikator,
        'jenis_input' => $request->jenis_input,
        'details' => $details ? json_encode($details) : $details,
        'created_by' => auth()->user()->profil->id,
      ];
    }

    $saved = $request->is_pkt ? PesertaIndikator::create($data) : PesertaIndikatorPra::create($data);

    return $saved ? $this->redirectResponse($request, 'Peserta Indikator berhasil di simpan.', 'success', $data) : $this->redirectResponse($request, 'Peserta Indikator gagal di simpan.', 'error');
  }

  public function update(Request $request)
  {
    $ps_indikator = $request->is_pkt ? new PesertaIndikator() : new PesertaIndikatorPra();
    $indikator = $ps_indikator->find($request->id_);

    $details = NULL;
    $indikator->updated_by = auth()->user()->profil->id;
    $indikator->jenis_input = $request->jenis_input;
    if ($request->jenis_indikator == 'omset') {
      $indikator->nilai = $request->omset;
    }
    if ($request->jenis_indikator == 'aset') {
      $details = [
        'aset_tidak_tetap' => $request->aset_tidak_tetap,
        'aset_tetap' => $request->aset_tetap,
      ];

      $indikator->nilai = $request->total_aset;
      $indikator->details = $details ? json_encode($details) : $details;
    }
    if ($request->jenis_indikator == 'tenaga_kerja') {
      $indikator->nilai = $request->tenaga_kerja;
    }
    if ($indikator->is_validated == 0) {
      $indikator->is_validated = null;
    }

    if ($indikator->save()) {
      return $this->redirectResponse($request, 'Peserta Indikator berhasil di ubah.', 'success');
    } else {
      return $this->redirectResponse($request, 'Peserta Indikator gagal di ubah.', 'error');
    }
  }

  public function checkData(Request $request)
  {
    $indikator = $request->is_pkt == 'true' ? new PesertaIndikator() : new PesertaIndikatorPra();

    if ($request->jenis_indikator == 'omset') {
      $tanggal = Carbon::parse($request->date);
      setLocale(LC_TIME, 'id');
      $tgl = $tanggal->formatLocalized('%B');

      $check = $indikator->where('peserta_id', $request->peserta_id)
        ->where('jenis_indikator', $request->jenis_indikator)
        ->whereMonth('tanggal_input', $tanggal)
        ->whereYear('tanggal_input', $tanggal);

      if ($request->jenis_input == 'daily') {
        $check = $check->where('jenis_input', 'monthly');
      } else if ($request->jenis_input == 'monthly') {
        $check = $check->where('jenis_input', 'daily');
      }
      $check = $check->first();
      if ($check) {
        return response()->json(['status' => 'exists', 'data' => ['jenis' => $check->jenis_input, 'bulan' => $tgl]]);
      }
    } else {
      $tanggal = $request->date;
    }

    $peserta_indikator = $indikator->where('peserta_id', $request->peserta_id)
      ->where('jenis_indikator', $request->jenis_indikator);
    if ($request->jenis_indikator == 'omset') {
      if ($request->jenis_input == 'daily') {
        $peserta_indikator = $peserta_indikator->whereDate('tanggal_input', $tanggal);
      } else if ($request->jenis_input == 'monthly') {
        $peserta_indikator = $peserta_indikator->whereMonth('tanggal_input', $tanggal);
        $peserta_indikator = $peserta_indikator->whereYear('tanggal_input', $tanggal);
      }
    } else {
      $peserta_indikator = $peserta_indikator->whereYear('tanggal_input', $tanggal);
      $peserta_indikator = $peserta_indikator->where('jenis_input', $request->jenis_input);
    }
    $peserta_indikator = $peserta_indikator->orderBy('created_at', 'desc')->first();

    return response()->json(['status' => 'success', 'data' => $peserta_indikator ? $peserta_indikator : null]);
  }

  public function getData(Request $request)
  {
      $ps_indikator = $request->is_pkt == 'true' ? new PesertaIndikator() : new PesertaIndikatorPra();

    $indikator = null;
    if ($request->action == 'edit') {
      $peserta_indikator = $ps_indikator->where('id', $request->id_)->orderBy('created_at', 'desc')->first();
    } else {
      $ks = PesertaKelompokSasaran::where('peserta_id', $request->id_)->first();
      //return $ks; die();
      $indikator = $ks ? $ks->profil_type::findBySlug($ks->profil->slug_path) : null;

      $peserta_indikator = $ps_indikator->where('peserta_id', $request->id_)->orderBy('created_at', 'desc')
        ->get();
    }
    $peserta_indikator = [
      'indikator' => $peserta_indikator,
      'indikator_awal' => $indikator
    ];

    return $peserta_indikator;
  }

  public function getDetail(Request $request)
  {
    if ($request->ispkt) {
      $ps_indikator = new PesertaIndikator();
      $ps_select = [
        'id',
        'peserta_id',
        'tanggal_input',
        'jenis_input',
        'nilai',
        'jenis_indikator',
        'details',
        'created_by',
        'updated_by',
        'tgl_validasi',
        'is_validated',
        'catatan_validasi',
        'validated_by',
        config('database.default') == 'mysql' ? \DB::raw("DATE_FORMAT(tanggal_input, '%Y-%m') tgl_input") : \DB::raw("TO_CHAR(tanggal_input, 'YYYY-MM') tgl_input"),
      ];

      $peserta_indikator = $ps_indikator->select(
        $ps_select
      )
      ->where('peserta_id', $request->peserta)
      ->where('jenis_indikator', $request->jenis)
      ->orderBy('created_at', 'desc')
      ->get();

      $peserta_indikator = $peserta_indikator->groupBy('tgl_input');
      return $peserta_indikator;
    }
    $ps_indikator = new PesertaIndikatorPra();
    $ps_select = [
      'peserta_id',
      'tanggal_input',
      'jenis_input',
      'nilai',
      'jenis_indikator',
      'details',
      'created_by',
      'updated_by',
      'tgl_validasi',
      'is_validated',
      'catatan_validasi',
      'validated_by',
      config('database.default') == 'mysql' ? \DB::raw("DATE_FORMAT(tanggal_input, '%Y-%m') tgl_input") : \DB::raw("TO_CHAR(tanggal_input, 'YYYY-MM') tgl_input"),
    ];

    $peserta_indikator = $ps_indikator->select(
      $ps_select
    )
    ->where('peserta_id', $request->peserta)
    ->where('jenis_indikator', $request->jenis)
    ->orderBy('created_at', 'desc')
    ->get();

    $peserta_indikator = $peserta_indikator->groupBy('tgl_input');

    return $peserta_indikator;
  }

  public function delete(Request $request)
  {
    $indikator = PesertaIndikator::find($request->id_);
    if ($indikator->delete()) {
      return $this->redirectResponse($request, 'Peserta Indikator berhasil di hapus.', 'success');
    } else {
      return $this->redirectResponse($request, 'Peserta Indikator gagal di hapus.', 'error');
    }
  }

  public function checkingIndikatorPeserta(Request $request)
  {
    $tanggal = Carbon::parse($request->date);
    setLocale(LC_TIME, 'id');
    $tgl = $tanggal->formatLocalized('%B');
    // dd($tanggal);

    $check = EventPesertaIndikator::where('tgl_trx_omset', $tanggal)
              ->where('peserta_event_id', $request->peserta_event_id)->first();
              // dd($check);

    if ($check == null) {
      return response()->json($check);
    }

    return response()->json(['status' => 'exists', 'data' => $check, ['Input Indikator Tanggal' => $request->date]]);

  }

  public function checkDataAktif(Request $request){
    $date = $request->date;
    $dates = explode('-', $date);

    $cekData = PesertaAktifHistory::select([
      \DB::raw("to_char(peserta_aktif_history.created_at, 'mm') as bulan_non_aktif"),
      \DB::raw("to_char(peserta_aktif_history.created_at, 'yyyy') as tahun_non_aktif"),
      'ref_general.nama as status_peserta'
    ])->join('ref_general','PESERTA_AKTIF_HISTORY.kategori_id','=','ref_general.id')->where('peserta_id', $request->peserta_id)->first();
    
    if(!empty($cekData)){

      if($cekData->tahun_non_aktif > $dates[0]){
        return response()->json(['status' => 'exists']);
      }else{
        if($cekData->bulan_non_aktif > $dates[1]){
          return response()->json(['status' => 'exists']);
        }else{
          return response()->json(['status' => 'not exists', 'data' => $cekData]);
        }
      }
    }else{
      return response()->json(['status' => 'exists']);
    }
  }
}
